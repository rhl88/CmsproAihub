<?php

namespace App\Apps\CmsproAihub\Tests\Feature;

use App\Apps\CmsproAihub\Controllers\Proxy\SimpleProxyController;
use App\Apps\CmsproAihub\ServiceProvider;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Tests\TestCase;

class ProxyForwardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // CmsproAihub 应用未在数据库启用，手动注册路由
        $this->app->register(ServiceProvider::class);
    }

    /**
     * 注入带 mock handler 的 Guzzle Client 到控制器实例，并绑定到容器
     * 使路由解析控制器时复用同一实例
     *
     * 使用测试子类 CapturingProxyController：其流式回调不关闭输出缓冲层，
     * 而是把流内容累积到 $streamedOutput，避免破坏 PHPUnit 的输出缓冲环境
     */
    protected function bindMockClient(array $mockResponses): CapturingProxyController
    {
        $mock = new MockHandler($mockResponses);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        $controller = new CapturingProxyController();
        $controller->client = $client;

        $this->app->instance(SimpleProxyController::class, $controller);

        return $controller;
    }

    /**
     * 执行流式响应的回调，累积输出内容（不经过 echo/ob）
     */
    protected function drainStream($response, CapturingProxyController $controller): string
    {
        $callback = $response->baseResponse->getCallback();
        $this->assertNotNull($callback, '流式响应应包含回调');
        $callback();

        return $controller->streamedOutput;
    }

    public function test_non_streaming_response_is_forwarded_as_is()
    {
        $mockBody = json_encode(['choices' => [['message' => ['content' => 'hi']]]]);
        $controller = $this->bindMockClient([
            new Response(200, ['Content-Type' => 'application/json'], $mockBody),
        ]);

        $response = $this->call(
            'POST',
            '/api/aiproxy/https://api.openai.com/v1/chat/completions',
            [],
            [],
            [],
            ['HTTP_AUTHORIZATION' => 'Bearer sk-xxx', 'HTTP_CONTENT_TYPE' => 'application/json'],
            '{"model":"gpt-4o","messages":[]}'
        );

        $this->assertEquals(200, $response->getStatusCode());
        $this->drainStream($response, $controller);
        $this->assertStringContainsString('hi', $controller->streamedOutput);
    }

    public function test_upstream_error_is_forwarded_as_is()
    {
        $errorBody = json_encode(['error' => ['message' => 'Invalid API key', 'type' => 'invalid_request_error']]);
        $controller = $this->bindMockClient([
            new Response(401, ['Content-Type' => 'application/json'], $errorBody),
        ]);

        $response = $this->call(
            'POST',
            '/api/aiproxy/https://api.openai.com/v1/chat/completions',
            [],
            [],
            [],
            ['HTTP_AUTHORIZATION' => 'Bearer wrong', 'HTTP_CONTENT_TYPE' => 'application/json'],
            '{"model":"gpt-4o"}'
        );

        $this->assertEquals(401, $response->getStatusCode());
        $this->drainStream($response, $controller);
        $this->assertStringContainsString('Invalid API key', $controller->streamedOutput);
    }

    public function test_invalid_url_returns_400()
    {
        $response = $this->call(
            'POST',
            '/api/aiproxy/not-a-valid-url',
            [],
            [],
            [],
            [],
            '{}'
        );

        $this->assertEquals(400, $response->getStatusCode());
        $this->assertStringContainsString('invalid_url', $response->getContent());
    }
}

/**
 * 测试专用代理控制器
 *
 * 重写 streamResponse：流式回调不做 ob_end_flush() 级联关闭（SSE 实时性
 * 仅在真实 SAPI 下有意义，在测试中反而会破坏 PHPUnit 的输出缓冲层），
 * 改为把上游 body 内容累积到 $streamedOutput 属性，便于直接断言。
 */
class CapturingProxyController extends SimpleProxyController
{
    public string $streamedOutput = '';

    protected function streamResponse(ResponseInterface $response)
    {
        $headers = $this->filterResponseHeaders($response->getHeaders());
        $headers['Cache-Control'] = 'no-cache, no-store, must-revalidate';
        $headers['X-Accel-Buffering'] = 'no';

        $body = $response->getBody();

        return response()->stream(function () use ($body): void {
            while (!$body->eof()) {
                try {
                    $this->streamedOutput .= $body->read(8192);
                } catch (\Throwable $e) {
                    break;
                }
            }
        }, $response->getStatusCode(), $headers);
    }
}


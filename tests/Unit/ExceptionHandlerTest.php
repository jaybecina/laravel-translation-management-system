<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Database\QueryException;
use App\Exceptions\Handler;

class ExceptionHandlerTest extends TestCase
{
    use RefreshDatabase;

    private $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = app(Handler::class);
    }

    public function test_render_handles_http_exception()
    {
        $request = new Request();
        $request->headers->set('Accept', 'application/json');

        $exception = new HttpException(403, 'Forbidden');

        $response = $this->handler->render($request, $exception);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(403, $response->getStatusCode());
        
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertEquals('Forbidden', $data['message']);
    }

    public function test_render_handles_generic_exception()
    {
        $request = new Request();
        $request->headers->set('Accept', 'application/json');

        $exception = new \Exception('Test error message');

        $response = $this->handler->render($request, $exception);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(500, $response->getStatusCode());
        
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertEquals('Test error message', $data['message']);
    }

    public function test_render_handles_non_json_request()
    {
        $request = new Request();
        $exception = new \Exception('Test error');

        $response = $this->handler->render($request, $exception);

        // For non-JSON requests, it should return the parent handler's response
        $this->assertNotInstanceOf(JsonResponse::class, $response);
    }
}

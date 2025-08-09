<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\JsonResponse;

class BaseControllerTest extends TestCase
{
    private $controller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new class extends BaseController {};
    }

    public function test_send_response()
    {
        $result = ['data' => 'test'];
        $message = 'Success message';

        $response = $this->controller->sendResponse($result, $message);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        
        $content = json_decode($response->getContent(), true);
        $this->assertTrue($content['success']);
        $this->assertEquals($result, $content['data']);
        $this->assertEquals($message, $content['message']);
    }

    public function test_send_error()
    {
        $message = 'Error message';
        $errorMessages = ['field' => ['Invalid field']];
        $code = 404;

        $response = $this->controller->sendError($message, $errorMessages, $code);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(404, $response->getStatusCode());
        
        $content = json_decode($response->getContent(), true);
        $this->assertFalse($content['success']);
        $this->assertEquals($message, $content['message']);
        $this->assertEquals($errorMessages, $content['data']);
    }

    public function test_send_error_without_data()
    {
        $message = 'Error message';
        $response = $this->controller->sendError($message);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(404, $response->getStatusCode());
        
        $content = json_decode($response->getContent(), true);
        $this->assertFalse($content['success']);
        $this->assertEquals($message, $content['message']);
        $this->assertArrayNotHasKey('data', $content);
    }
}

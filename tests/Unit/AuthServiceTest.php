<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AuthService;
use App\Repositories\AuthRepositoryInterface;
use App\Models\User;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;

class AuthServiceTest extends TestCase
{
    private AuthRepositoryInterface $mockRepo;
    private AuthService $service;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->mockRepo = $this->getMockBuilder(AuthRepositoryInterface::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['create', 'findByEmail'])
            ->getMock();
        $this->service = new AuthService($this->mockRepo);
    }

    public function test_register_calls_repository()
    {
        $user = $this->createPartialMock(User::class, ['createToken']);
        $user->id = 1;
        $user->name = 'Test';
        $user->email = 'test@test.com';
        $user->password = 'password';
        
        $token = new PersonalAccessToken();
        $accessToken = new NewAccessToken($token, 'token-value');
        $user->method('createToken')->willReturn($accessToken);
        
        $this->mockRepo->expects($this->once())
            ->method('create')
            ->willReturn($user);
            
        $data = ['name' => 'Test', 'email' => 'test@test.com', 'password' => 'password'];
        $result = $this->service->register($data);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
    }

    public function test_login_success()
    {
        $user = $this->createPartialMock(User::class, ['createToken']);
        $user->id = 1;
        $user->email = 'test@test.com';
        $user->password = password_hash('password', PASSWORD_DEFAULT);

        $token = new PersonalAccessToken();
        $accessToken = new NewAccessToken($token, 'token-value');
        $user->method('createToken')->willReturn($accessToken);

        $this->mockRepo->expects($this->once())
            ->method('findByEmail')
            ->with('test@test.com')
            ->willReturn($user);

        $result = $this->service->login([
            'email' => 'test@test.com',
            'password' => 'password'
        ]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
    }

    public function test_login_invalid_credentials()
    {
        $user = $this->createPartialMock(User::class, ['createToken']);
        $user->id = 1;
        $user->email = 'test@test.com';
        $user->password = password_hash('password', PASSWORD_DEFAULT);

        $this->mockRepo->expects($this->once())
            ->method('findByEmail')
            ->with('test@test.com')
            ->willReturn($user);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $this->service->login([
            'email' => 'test@test.com',
            'password' => 'wrong_password'
        ]);
    }

    public function test_login_user_not_found()
    {
        $this->mockRepo->expects($this->once())
            ->method('findByEmail')
            ->with('nonexistent@test.com')
            ->willReturn(null);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $this->service->login([
            'email' => 'nonexistent@test.com',
            'password' => 'password'
        ]);
    }

    public function test_logout_success()
    {
        $user = $this->createPartialMock(User::class, ['currentAccessToken']);
        $token = $this->createMock(PersonalAccessToken::class);
        $token->expects($this->once())->method('delete');
        
        $user->expects($this->once())
            ->method('currentAccessToken')
            ->willReturn($token);

        $this->service->logout($user);
    }
}

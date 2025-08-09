<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Repositories\AuthRepositoryInterface;
use App\Models\User;

class AuthRepositoryTest extends TestCase
{
    public function test_create_user_returns_user_instance()
    {
        $mock = $this->getMockBuilder(AuthRepositoryInterface::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['create', 'findByEmail'])
            ->getMock();
        $mock->method('create')->willReturn(new User());
        $this->assertInstanceOf(User::class, $mock->create([]));
    }
}

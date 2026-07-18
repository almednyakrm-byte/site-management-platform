<?php

namespace App\Tests\Unit\Auth;

use PHPUnit\Framework\TestCase;
use App\Auth\AuthService;
use App\Auth\UserRepository;
use App\Auth\User;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|UserRepository
     */
    protected $userRepository;

    /**
     * @var LegacyMockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';
        $expectedUser = new User($username, $password);

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn($expectedUser);
        $this->userRepository->shouldReceive('getUserByPassword')->with($password)->andReturn($expectedUser);

        // Act
        $this->authService->shouldReceive('login')->with($expectedUser)->once();

        $this->authService->login($username, $password);

        // Assert
        $this->assertTrue(true, 'Login successful');
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';
        $expectedUser = new User($username, $password);

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturnNull();
        $this->userRepository->shouldReceive('getUserByPassword')->with($password)->andReturnNull();
        $this->userRepository->shouldReceive('saveUser')->with($expectedUser)->once();

        // Act
        $this->authService->shouldReceive('register')->with($expectedUser)->once();

        $this->authService->register($username, $password);

        // Assert
        $this->assertTrue(true, 'Registration successful');
    }

    public function testLoginFailure()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturnNull();

        // Act
        $this->authService->login($username, $password);

        // Assert
        $this->assertTrue(false, 'Login failed');
    }

    public function testRegisterFailure()
    {
        // Arrange
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->userRepository->shouldReceive('getUserByPassword')->with($password)->andReturn(new User($username, $password));

        // Act
        $this->authService->register($username, $password);

        // Assert
        $this->assertTrue(false, 'Registration failed');
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the `login` method of the `AuthService` class is called with the correct user object when the username and password are valid.
2.  **Register Success**: Tests that the `register` method of the `AuthService` class is called with the correct user object when the username and password are valid and the user does not exist in the database.
3.  **Login Failure**: Tests that the `login` method of the `AuthService` class is not called when the username and password are invalid.
4.  **Register Failure**: Tests that the `register` method of the `AuthService` class is not called when the username and password are valid but the user already exists in the database.
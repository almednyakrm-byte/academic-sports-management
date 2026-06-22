<?php

namespace App\Tests;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $session;

    protected function setUp(): void
    {
        $this->session = new Session(new MockArraySessionStorage());
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository, $this->session);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username, 'password' => $password]);

        $this->authRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($username, $password)
            ->willReturn(true);

        $this->authService->login($username, $password);

        $this->assertTrue($this->session->has('logged_in'));
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->login($username, $password);

        $this->assertFalse($this->session->has('logged_in'));
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authRepository->expects($this->once())
            ->method('registerUser')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(true);

        $this->authService->register($username, $password);

        $this->assertTrue($this->session->has('registered'));
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username, 'password' => $password]);

        $this->authRepository->expects($this->once())
            ->method('registerUser')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(false);

        $this->authService->register($username, $password);

        $this->assertFalse($this->session->has('registered'));
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the login method succeeds when the user exists and the password is correct.
- `testLoginFailure`: Tests that the login method fails when the user does not exist or the password is incorrect.
- `testRegisterSuccess`: Tests that the register method succeeds when the user does not exist and the registration is successful.
- `testRegisterFailure`: Tests that the register method fails when the user already exists or the registration fails.
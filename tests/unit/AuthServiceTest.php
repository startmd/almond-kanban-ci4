<?php

namespace Tests\Unit;

use App\Services\AuthService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class AuthServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $refresh = true;
    protected $namespace = 'Tests\Support';
    protected $authService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authService = new AuthService();
    }

    public function testRegisterUser()
    {
        $data = [
            'email' => 'test@example.com',
            'password' => 'password123'
        ];

        $result = $this->authService->registerUser($data);

        $this->assertTrue($result['success'], 'Registration should be successful');
        $this->assertNotEmpty($result['verification_token']);

        $this->seeInDatabase('users', [
            'email' => 'test@example.com',
            'status' => 'pending'
        ]);
    }

    public function testVerifyEmail()
    {
        $data = [
            'email' => 'verify@example.com',
            'password' => 'password123'
        ];

        $result = $this->authService->registerUser($data);
        $token = $result['verification_token'];

        $verifyResult = $this->authService->verifyEmail($token);

        $this->assertTrue($verifyResult['success']);
        $this->seeInDatabase('users', [
            'email' => 'verify@example.com',
            'status' => 'active',
            'verification_token' => null
        ]);
    }

    public function testAttemptLoginUnverified()
    {
        $data = [
            'email' => 'unverified@example.com',
            'password' => 'password123'
        ];

        $this->authService->registerUser($data);

        $loginResult = $this->authService->attemptLogin('unverified@example.com', 'password123');

        $this->assertFalse($loginResult['success']);
        $this->assertEquals('Please verify your email address before logging in.', $loginResult['error']);
        $this->assertTrue($loginResult['needs_verification']);
    }

    public function testAttemptLoginVerified()
    {
        $data = [
            'email' => 'verified@example.com',
            'password' => 'password123'
        ];

        $regResult = $this->authService->registerUser($data);
        $this->authService->verifyEmail($regResult['verification_token']);

        $loginResult = $this->authService->attemptLogin('verified@example.com', 'password123');

        $this->assertTrue($loginResult['success']);
        $this->assertTrue(session()->get('isLoggedIn'));
    }

    public function testResendVerification()
    {
        $data = [
            'email' => 'resend@example.com',
            'password' => 'password123'
        ];

        $regResult = $this->authService->registerUser($data);
        $oldToken = $regResult['verification_token'];

        $resendResult = $this->authService->resendVerification('resend@example.com');

        $this->assertTrue($resendResult['success']);
        $this->assertNotEquals($oldToken, $resendResult['verification_token']);

        $this->seeInDatabase('users', [
            'email' => 'resend@example.com',
            'verification_token' => $resendResult['verification_token']
        ]);
    }
}

<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AuthService;
use App\Services\EmailService;
use App\Services\ActivityService;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $authService;
    protected $emailService;
    protected $userModel;
    protected $activityService;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->emailService = new EmailService();
        $this->userModel = new UserModel();
        $this->activityService = new ActivityService();
    }

    /**
     * Show login form
     */
    public function login()
    {
        if (is_logged_in()) {
            return redirect()->to('/');
        }
        
        return view('auth/login', ['title' => 'Login']);
    }

    /**
     * Attempt login
     */
    public function attemptLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please check your email and password');
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $result = $this->authService->attemptLogin($email, $password);

        if ($result['success']) {
            $this->activityService->logUserLogin(user_id(), $email);
            session()->setFlashdata('success', 'Welcome back!');
            return redirect()->to('/');
        }

        if (isset($result['needs_verification'])) {
            return redirect()->to('/login')->withInput()->with('error', $result['error'])->with('needs_resend', true)->with('resend_email', $email);
        }

        return redirect()->back()->withInput()->with('error', $result['error']);
    }

    /**
     * Show registration form
     */
    public function register()
    {
        if (is_logged_in()) {
            return redirect()->to('/');
        }
        
        return view('auth/register', ['title' => 'Create Account']);
    }

    /**
     * Attempt registration
     */
    public function attemptRegister()
    {
        $rules = [
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password')
        ];

        $result = $this->authService->registerUser($data);

        if ($result['success']) {
            try {
                $this->emailService->sendVerificationEmail($data['email'], $result['verification_token']);
            } catch (\Exception $e) {
                log_message('error', 'Failed to send verification email: ' . $e->getMessage());
            }

            return redirect()->to('/login')->with('success', 'Account created! Please check your email to verify your account.');
        }

        return redirect()->back()->withInput()->with('error', $result['error']);
    }

    /**
     * Verify email
     */
    public function verifyEmail()
    {
        $token = $this->request->getGet('token');

        if (!$token) {
            return redirect()->to('/login')->with('error', 'Invalid verification link');
        }

        $result = $this->authService->verifyEmail($token);

        if ($result['success']) {
            return redirect()->to('/login')->with('success', 'Email verified successfully! You can now log in.');
        }

        if (isset($result['email'])) {
            return redirect()->to('/login')->with('error', $result['error'])->with('needs_resend', true)->with('resend_email', $result['email']);
        }

        return redirect()->to('/login')->with('error', $result['error']);
    }

    /**
     * Resend verification email
     */
    public function resendVerification()
    {
        $email = $this->request->getPost('email');

        if (!$email) {
            return redirect()->back()->with('error', 'Email is required');
        }

        $result = $this->authService->resendVerification($email);

        if ($result['success']) {
            try {
                $this->emailService->sendVerificationEmail($email, $result['verification_token']);
            } catch (\Exception $e) {
                log_message('error', 'Failed to send verification email: ' . $e->getMessage());
            }

            return redirect()->to('/login')->with('success', 'A new verification link has been sent to your email.');
        }

        return redirect()->to('/login')->with('error', $result['error']);
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->authService->logout();
        return redirect()->to('/login');
    }

    /**
     * Show forgot password form
     */
    public function forgotPassword()
    {
        return view('auth/forgot-password', ['title' => 'Forgot Password']);
    }

    /**
     * Send reset password email
     */
    public function sendResetLink()
    {
        $email = $this->request->getPost('email');
        
        $user = $this->userModel->where('email', $email)->first();
        
        if ($user) {
            $token = $this->authService->generateResetToken();
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            $this->userModel->update($user['id'], [
                'reset_token' => $token,
                'reset_expires' => $expires
            ]);
            
            try {
                $this->emailService->sendForgotPassword($email, $token);
            } catch (\Exception $e) {
                log_message('error', 'Email send failed: ' . $e->getMessage());
            }
            
            return redirect()->to('/login')->with('success', 'Reset link sent to your email');
        }

        return redirect()->back()->with('error', 'Email not found');
    }

    /**
     * Show reset password form
     */
    public function resetPassword()
    {
        $token = $this->request->getGet('token');
        
        if (!$token) {
            return redirect()->to('/login')->with('error', 'Invalid reset link');
        }
        
        $user = $this->userModel->where('reset_token', $token)->first();
        
        if (!$user || strtotime($user['reset_expires']) < time()) {
            return redirect()->to('/login')->with('error', 'Reset link expired');
        }
        
        return view('auth/reset-password', ['title' => 'Reset Password', 'token' => $token]);
    }

    /**
     * Process password reset
     */
    public function processReset()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        
        $user = $this->userModel->where('reset_token', $token)->first();
        
        if (!$user || strtotime($user['reset_expires']) < time()) {
            return redirect()->to('/login')->with('error', 'Invalid or expired reset link');
        }
        
        $this->userModel->update($user['id'], [
            'password_hash' => $this->authService->hashPassword($password),
            'reset_token' => null,
            'reset_expires' => null
        ]);
        
        return redirect()->to('/login')->with('success', 'Password reset successfully');
    }
}

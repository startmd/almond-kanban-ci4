<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;

class EmailService
{
    protected $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    /**
     * Configure PHPMailer
     */
    protected function configure(): void
    {
        $this->mailer->isSMTP();
        $this->mailer->Host = env('email.SMTPHost', 'localhost');
        $this->mailer->Port = (int) env('email.SMTPPort', 1025);
        
        $user = env('email.SMTPUser', '');
        $pass = env('email.SMTPPass', '');
        
        if (!empty($user)) {
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $user;
            $this->mailer->Password = $pass;
        } else {
            $this->mailer->SMTPAuth = false;
        }

        $crypto = env('email.SMTPCrypto', '');
        if (!empty($crypto)) {
            $this->mailer->SMTPSecure = $crypto;
        } else {
            $this->mailer->SMTPSecure = '';
            $this->mailer->SMTPAutoTLS = false;
        }

        $this->mailer->setFrom(env('email.fromEmail', 'noreply@almond.com'), 'Almond');
    }

    /**
     * Send verification email
     */
    public function sendVerificationEmail(string $to, string $token): bool
    {
        $verifyLink = site_url('verify-email?token=' . $token);
        
        $this->mailer->clearAddresses();
        $this->mailer->addAddress($to);
        $this->mailer->Subject = 'Verify Your Email - Almond';
        $this->mailer->Body = $this->getVerificationTemplate($verifyLink);
        $this->mailer->isHTML(true);
        
        return $this->mailer->send();
    }

    /**
     * Send forgot password email
     */
    public function sendForgotPassword(string $to, string $token): bool
    {
        $resetLink = site_url('reset-password?token=' . $token);
        
        $this->mailer->clearAddresses();
        $this->mailer->addAddress($to);
        $this->mailer->Subject = 'Reset Your Password - Almond';
        $this->mailer->Body = $this->getForgotPasswordTemplate($resetLink);
        $this->mailer->isHTML(true);
        
        return $this->mailer->send();
    }

    /**
     * Send welcome email
     */
    public function sendWelcome(string $to, string $name): bool
    {
        $this->mailer->clearAddresses();
        $this->mailer->addAddress($to);
        $this->mailer->Subject = 'Welcome to Almond!';
        $this->mailer->Body = $this->getWelcomeTemplate($name);
        $this->mailer->isHTML(true);
        
        return $this->mailer->send();
    }

    /**
     * Email template for verification
     */
    protected function getVerificationTemplate(string $verifyLink): string
    {
        return <<<HTML
        <html>
        <body style="font-family: Arial, sans-serif;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
                <h2 style="color: #4A3728;">Verify Your Email Address</h2>
                <p>Thanks for signing up for Almond! Please click the button below to verify your email address and activate your account.</p>
                <div style="margin: 30px 0;">
                    <a href="$verifyLink" style="background: #D4A373; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">Verify Email</a>
                </div>
                <p>This link will expire in 24 hours.</p>
                <p>If you did not create an account, no further action is required.</p>
                <hr style="border: 0; border-top: 1px solid #E5E7EB; margin: 20px 0;">
                <p style="font-size: 12px; color: #6B7280;">Sent by Almond Kanban</p>
            </div>
        </body>
        </html>
        HTML;
    }

    /**
     * Email template for forgot password
     */
    protected function getForgotPasswordTemplate(string $resetLink): string
    {
        return <<<HTML
        <html>
        <body style="font-family: Arial, sans-serif;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
                <h2 style="color: #4A3728;">Reset Your Password</h2>
                <p>We received a request to reset your password. Click the button below to proceed:</p>
                <div style="margin: 30px 0;">
                    <a href="$resetLink" style="background: #D4A373; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">Reset Password</a>
                </div>
                <p>This link will expire in 1 hour.</p>
                <p>If you did not request a password reset, please ignore this email.</p>
                <hr style="border: 0; border-top: 1px solid #E5E7EB; margin: 20px 0;">
                <p style="font-size: 12px; color: #6B7280;">Sent by Almond Kanban</p>
            </div>
        </body>
        </html>
        HTML;
    }

    /**
     * Email template for welcome
     */
    protected function getWelcomeTemplate(string $name): string
    {
        return <<<HTML
        <html>
        <body style="font-family: Arial, sans-serif;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
                <h2 style="color: #4A3728;">Welcome to Almond, $name!</h2>
                <p>Your account is now active. Get started by creating your first project.</p>
                <div style="margin: 30px 0;">
                    <a href="/" style="background: #D4A373; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Dashboard</a>
                </div>
                <hr style="border: 0; border-top: 1px solid #E5E7EB; margin: 20px 0;">
                <p style="font-size: 12px; color: #6B7280;">Sent by Almond Kanban</p>
            </div>
        </body>
        </html>
        HTML;
    }
}

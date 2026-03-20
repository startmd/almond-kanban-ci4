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
        $this->mailer->Host = env('email.SMTPHost', 'smtp.gmail.com');
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = env('email.SMTPUser', '');
        $this->mailer->Password = env('email.SMTPPass', '');
        $this->mailer->SMTPSecure = env('email.SMTPCrypto', 'tls');
        $this->mailer->Port = env('email.SMTPPort', 587);
        $this->mailer->setFrom(env('email.fromEmail', 'noreply@almond.com'), 'Almond');
    }

    /**
     * Send forgot password email
     */
    public function sendForgotPassword(string $to, string $token): bool
    {
        $resetLink = site_url('reset-password?token=' . $token);
        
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
        $this->mailer->addAddress($to);
        $this->mailer->Subject = 'Welcome to Almond!';
        $this->mailer->Body = $this->getWelcomeTemplate($name);
        $this->mailer->isHTML(true);
        
        return $this->mailer->send();
    }

    /**
     * Email template for forgot password
     */
    protected function getForgotPasswordTemplate(string $resetLink): string
    {
        return <<<HTML
        <html>
        <body style="font-family: Arial, sans-serif;">
            <h2>Reset Your Password</h2>
            <p>Click the link below to reset your password:</p>
            <a href="$resetLink" style="background: #2F855A; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Reset Password</a>
            <p>This link expires in 1 hour.</p>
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
            <h2>Welcome to Almond, $name!</h2>
            <p>Get started by creating your first project.</p>
        </body>
        </html>
        HTML;
    }
}

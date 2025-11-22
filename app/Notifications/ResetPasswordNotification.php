<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    protected $token;
    protected $frontendUrl;

    public function __construct($token)
    {
        $this->token = $token;
        $this->frontendUrl = config('app.frontend_url', env('FRONTEND_URL'));
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $frontendUrl = rtrim(env('FRONTEND_URL', $this->frontendUrl), '/');
        $url = $frontendUrl . '/reset-password.html?token=' . $this->token . '&email=' . urlencode($notifiable->email);

        return (new MailMessage)
            ->subject('Reset your password — Aajkal Care')
            ->view('emails.reset-password', [
                'url'     => $url,
                'email'   => $notifiable->email,
                'name'    => $notifiable->name ?? null,
                'expire'  => config('auth.passwords.users.expire', 60),
                'appName' => config('app.name', 'Aajkal Care'),
                'logo'    => config('app.logo_url', 'https://skdpl.com/aajkal-images/logo-2.png'),
            ]);
    }
}

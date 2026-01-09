<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;

class CustomResetPasswordNotification extends ResetPasswordNotification
{
    use Queueable;

    public function toMail($notifiable)
    {
        $url = $this->resetUrl($notifiable);

        return (new MailMessage)
            ->subject('🔑 Réinitialisez votre mot de passe OkazDuCoin')
            ->greeting('Bonjour ' . ($notifiable->name ?? 'utilisateur') . ',')
            ->line('Vous avez demandé une réinitialisation de votre mot de passe.')
            ->line('Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :')
            ->action('Réinitialiser mon mot de passe', $url)
            ->line('Ce lien expire dans ' . config('auth.passwords.users.expire') . ' minutes.')
            ->line('Si vous n\'avez pas demandé cette réinitialisation, ignorez cet email.')
            ->salutation('© ' . date('Y') . ' OkazDuCoin • Tous droits réservés');
    }

    protected function resetUrl($notifiable)
    {
        return url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
    }
}
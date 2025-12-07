<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Envoyer une notification à un utilisateur
     */
    public function envoyerNotification(User $user, string $type, string $message, array $data = [], array $canaux = ['database'])
    {
        foreach ($canaux as $canal) {
            $notification = Notification::create([
                'user_id' => $user->id,
                'type' => $type,
                'message' => $message,
                'data' => $data,
                'canal' => $canal,
            ]);

            // Envoyer selon le canal
            match ($canal) {
                'email' => $this->envoyerEmail($user, $message, $data),
                'whatsapp' => $this->envoyerWhatsApp($user, $message),
                'sms' => $this->envoyerSMS($user, $message),
                default => null, // database seulement
            };

            $notification->update([
                'envoye' => true,
                'envoye_at' => now(),
            ]);
        }
    }

    /**
     * Envoyer à tous les membres
     */
    public function envoyerATous(string $type, string $message, array $data = [], array $canaux = ['database'])
    {
        $users = User::where('statut', 'actif')->get();

        foreach ($users as $user) {
            $this->envoyerNotification($user, $type, $message, $data, $canaux);
        }
    }

    /**
     * Envoyer un email
     */
    private function envoyerEmail(User $user, string $message, array $data)
    {
        try {
            Mail::raw($message, function ($mail) use ($user, $data) {
                $mail->to($user->email)
                    ->subject($data['sujet'] ?? 'Notification');
            });
        } catch (\Exception $e) {
            Log::error('Erreur envoi email: ' . $e->getMessage());
        }
    }

    /**
     * Envoyer WhatsApp (à configurer avec Twilio ou autre)
     */
    private function envoyerWhatsApp(User $user, string $message)
    {
        // TODO: Implémenter avec Twilio ou WhatsApp Business API
        Log::info("WhatsApp à {$user->whatsapp}: {$message}");
    }

    /**
     * Envoyer SMS
     */
    private function envoyerSMS(User $user, string $message)
    {
        // TODO: Implémenter avec un service SMS
        Log::info("SMS à {$user->telephone}: {$message}");
    }
}

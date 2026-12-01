<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgentProfileIncompleteReminder extends Notification
{
    use Queueable;

    /**
     * @param  list<array{label: string, action?: string, url?: string}|string>  $missingItems
     *         Éléments manquants (voir App\Support\AgentProfileChecklist)
     */
    public function __construct(
        public array $missingItems = [],
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject())
            ->view('emails.reminder-agent-profile', [
                'notifiable' => $notifiable,
                'missingItems' => $this->items(),
            ]);
    }

    /** Normalise les éléments (texte simple accepté pour compatibilité). */
    protected function items(): array
    {
        return array_values(array_map(
            fn ($item) => is_array($item)
                ? $item + ['action' => null, 'url' => url('/agent/documents')]
                : ['label' => (string) $item, 'action' => null, 'url' => url('/agent/documents')],
            $this->missingItems,
        ));
    }

    protected function subject(): string
    {
        $count = count($this->missingItems);

        return match (true) {
            $count === 1 => 'Profil intervenant : il vous reste 1 élément à compléter',
            $count > 1 => 'Profil intervenant : il vous reste '.$count.' éléments à compléter',
            default => 'Complétez votre profil intervenant',
        };
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'agent_profile_incomplete',
            'message' => 'Profil à compléter : '.implode(', ', array_column($this->items(), 'label')).'.',
            'url' => parse_url($this->items()[0]['url'] ?? '/agent/documents', PHP_URL_PATH) ?: '/agent/documents',
        ];
    }
}

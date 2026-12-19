<?php
// src/Service/NotificateurSms.php

namespace App\Service;

use App\Entity\Personne;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsAlias(Notificateur::class, when: 'prod')]
class NotificateurSms implements Notificateur
{
    public function __construct(private HttpClientInterface $client)
    {
    }

    public function prevenir(Personne $personne, string $message): void
    {
        $this->client->request('POST', 'https://sms.example.com/envoyer', [
            'json' => [
                'telephone' => $personne->getTelephone(),
                'message' => $message,
            ],
        ]);
    }
}
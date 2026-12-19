<?php

namespace App\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class JournalDesVisitesListener
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    // Avant le contrôleur : on écrit dans le journal
    #[AsEventListener(event: KernelEvents::REQUEST)]
    public function onRequestEvent(RequestEvent $event): void
    {
        if (!$event->isMainRequest() || !$this->estConcernee($event->getRequest())) {
            return;
        }

        $this->logger->info('Visite de ' . $event->getRequest()->getPathInfo());
    }

    // Après le contrôleur : on ajoute l'en-tête à la réponse
    #[AsEventListener(event: KernelEvents::RESPONSE)]
    public function onResponseEvent(ResponseEvent $event): void
    {
        if (!$event->isMainRequest() || !$this->estConcernee($event->getRequest())) {
            return;
        }

        $event->getResponse()->headers->set('X-Atelier', 'Solidaire');
    }

    // Seulement les pages des machines et des pièces
    private function estConcernee(Request $request): bool
    {
        $route = (string) $request->attributes->get('_route');

        return str_starts_with($route, 'machines_') || str_starts_with($route, 'pieces_');
    }
}
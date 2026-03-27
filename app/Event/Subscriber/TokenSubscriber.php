<?php

namespace App\Event\Subscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class TokenSubscriber implements EventSubscriberInterface
{
    /*public function onKernelController(ControllerEvent $event)
    {
        $authorization = $event->getRequest()->headers->get('Authorization');
        $authorization = explode(' ', $authorization);

        if (isset($authorization[0]) && isset($authorization[1]) && $authorization[0] === 'Bearer' && $authorization[1]) {
            $token = (array)JWT::decode($authorization[1], new Key('test', 'HS256'));
            $token['account'] = (array)$token['account'];

            $event->getRequest()->attributes->set('user', $token);
        }
    }*/

    public static function getSubscribedEvents(): array
    {
        return [
            //KernelEvents::CONTROLLER => 'onKernelController',
        ];
    }
}
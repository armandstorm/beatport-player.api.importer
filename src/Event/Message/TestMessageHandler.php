<?php

namespace Event\Message;

use Doctrine\ORM\EntityManagerInterface;
use Library\Storage\MemoryStorage;
use MathPHP\Statistics\Average;
use Model\Track;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class TestMessageHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    )
    {}

    public function __invoke(CreateTrackMessage $message): void
    {
    }
}

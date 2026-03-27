<?php

namespace Event\Message;

class CreateTrackMessage
{
    public function __construct(private array $track) {}

    public function getTrack(): array
    {
        return $this->track;
    }
}

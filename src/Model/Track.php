<?php

namespace Model;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Model\Repository\TrackRepository;


#[ORM\Entity(repositoryClass: TrackRepository::class)]
//#[ORM\Index(fields: ['referenceId'], name: 'reference_id_index')]
class Track
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', unique: true, length: 128 )]
    private string $name;

    #[ORM\Column(type: 'string', unique: true, length: 8 )]
    private string $type;

    #[ORM\OneToMany(mappedBy: 'track', targetEntity: TrackArtist::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $trackArtists;

    #[ORM\OneToMany(mappedBy: 'track', targetEntity: TrackLabel::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $trackLabels;

    public function __construct()
    {
    }

    public function __toString(): string
    {
        return $this->getId();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getTrackArtists(): Collection
    {
        return $this->trackArtists;
    }

    public function getTrackLabels(): Collection
    {
        return $this->trackArtists;
    }
}
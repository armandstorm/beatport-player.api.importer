<?php

namespace Model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'track_label')]
#[ORM\UniqueConstraint(name: 'track_label', columns: ['track_id', 'label_id'])]
class TrackLabel
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Track::class, inversedBy: 'tracks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Track $track = null;

    #[ORM\ManyToOne(targetEntity: Label::class, inversedBy: 'labels')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Label $label = null;

    public function __construct(Track $track, Label $label)
    {
        $this->track = $track;
        $this->label = $label;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTrack(): ?Track
    {
        return $this->track;
    }

    public function setTrack(?Track $track): void
    {
        $this->track = $track;
    }

    public function getLabel(): ?Label
    {
        return $this->label;
    }

    public function setLabel(?Label $label): void
    {
        $this->label = $label;
    }
}
<?php

namespace Model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'track_artist')]
#[ORM\UniqueConstraint(name: 'track_artist', columns: ['track_id', 'artist_id'])]
class TrackArtist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Track::class, inversedBy: 'tracks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Track $track = null;

    #[ORM\ManyToOne(targetEntity: Artist::class, inversedBy: 'artists')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Artist $artist = null;

    public function __construct(Track $track, Artist $artist)
    {
        $this->track = $track;
        $this->artist = $artist;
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

    public function getArtist(): ?Artist
    {
        return $this->artist;
    }
}
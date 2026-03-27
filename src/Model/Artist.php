<?php

namespace Model;

use Doctrine\ORM\Mapping as ORM;
use Model\Repository\ArtistRepository;

#[ORM\Entity(repositoryClass: ArtistRepository::class)]
//#[ORM\Index(fields: ['referenceId'], name: 'reference_id_index')]
class Artist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', unique: true, length: 128 )]
    private string $name;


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
}
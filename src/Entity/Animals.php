<?php

namespace App\Entity;

use App\Repository\AnimalsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnimalsRepository::class)]
class Animals
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Name = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    private ?Type $Type_id = null;

    #[ORM\Column(length: 1000)]
    private ?string $Comment = null;

    #[ORM\ManyToOne(inversedBy: 'comment_id')]
    private ?Comment $animalComment = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->Name;
    }

    public function setName(string $Name): static
    {
        $this->Name = $Name;

        return $this;
    }

    public function getTypeId(): ?Type
    {
        return $this->Type_id;
    }

    public function setTypeId(?Type $Type_id): static
    {
        $this->Type_id = $Type_id;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->Comment;
    }

    public function setComment(?string $Comment): static
    {
        $this->Comment = $Comment;

        return $this;
    }

    public function getAnimalComment(): ?Comment
    {
        return $this->animalComment;
    }

    public function setAnimalComment(?Comment $animalComment): static
    {
        $this->animalComment = $animalComment;

        return $this;
    }
}

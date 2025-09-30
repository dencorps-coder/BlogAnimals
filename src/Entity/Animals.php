<?php

namespace App\Entity;

use App\Repository\AnimalsRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Classe Animal - représente un animal dans notre blog
 * Chaque animal a un nom, un type, une description et une photo
 */
#[ORM\Entity(repositoryClass: AnimalsRepository::class)]
class Animals
{
    // ID unique de l'animal (généré automatiquement)
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Nom de l'animal (ex: "Bella", "Max")
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    // Type d'animal (ex: "Chien", "Chat")
    #[ORM\Column(length: 255)]
    private ?string $type = null;

    // Description de l'animal
    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    // Nom du fichier image (ex: "bella.jpg")
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageName = null;

    // Fichier image temporaire (pas sauvé en base)
    private $imageFile;

    // Date de création de l'animal
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getImageName(): ?string
    {
        return $this->imageName;
    }

    public function setImageName(?string $imageName): static
    {
        $this->imageName = $imageName;
        return $this;
    }

    public function getImageFile()
    {
        return $this->imageFile;
    }

    public function setImageFile($imageFile): static
    {
        $this->imageFile = $imageFile;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * Constructeur - appelé quand on crée un nouvel animal
     * On met la date actuelle automatiquement
     */
    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}

<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Livre
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type:"integer")]
    private $id;

    #[ORM\Column(type:"string", length:255)]
    private $titre;

    #[ORM\Column(type:"date")]
    private $datePublication;

    #[ORM\ManyToOne(targetEntity: Auteur::class, inversedBy:"livres")]
    #[ORM\JoinColumn(nullable:false)]
    private $auteur;

    public function getId(): ?int { return $this->id; }
    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): self { $this->titre = $titre; return $this; }
    public function getDatePublication(): ?\DateTimeInterface { return $this->datePublication; }
    public function setDatePublication(\DateTimeInterface $datePublication): self { $this->datePublication = $datePublication; return $this; }
    public function getAuteur(): ?Auteur { return $this->auteur; }
    public function setAuteur(?Auteur $auteur): self { $this->auteur = $auteur; return $this; }
}

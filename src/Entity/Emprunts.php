<?php

namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Adherent $adherent = null;

    #[ORM\Column]
    private ?\DateTimeInterface $dateEmprunt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeInterface $dateRetour = null;

    public function __construct()
    {
        $this->dateEmprunt = new \DateTime(); // date automatique
    }

    // + getters/setters
}

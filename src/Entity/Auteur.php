<?php
namespace App\Entity;

<<<<<<< HEAD
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
=======
use App\Repository\AuteurRepository;
>>>>>>> 99ef2fe749d735092a3c7757ff2dd5e79f2c2d15
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

<<<<<<< HEAD
#[ORM\Entity]
=======
#[ORM\Entity(repositoryClass: AuteurRepository::class)]
>>>>>>> 99ef2fe749d735092a3c7757ff2dd5e79f2c2d15
class Auteur
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type:"integer")]
    private $id;

<<<<<<< HEAD
    #[ORM\Column(type:"string", length:100)]
    private $nom;

    #[ORM\Column(type:"string", length:100)]
    private $prenom;

    #[ORM\OneToMany(mappedBy:"auteur", targetEntity: Livre::class, orphanRemoval:true)]
    private $livres;

    public function __construct() {
        $this->livres = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = $nom; return $this; }
    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): self { $this->prenom = $prenom; return $this; }
    public function getLivres(): Collection { return $this->livres; }
    public function __toString(): string { return $this->prenom . ' ' . $this->nom; }
=======
    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\OneToMany(mappedBy: 'auteur', targetEntity: Livre::class)]
    private Collection $livres;

    public function __construct()
    {
        $this->livres = new ArrayCollection();
    }
>>>>>>> 99ef2fe749d735092a3c7757ff2dd5e79f2c2d15
}


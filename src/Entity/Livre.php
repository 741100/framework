<?php
namespace App\Entity;

<<<<<<< HEAD
=======
use App\Repository\LivreRepository;
>>>>>>> 99ef2fe749d735092a3c7757ff2dd5e79f2c2d15
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

<<<<<<< HEAD
#[ORM\Entity]
=======
#[ORM\Entity(repositoryClass: LivreRepository::class)]
>>>>>>> 99ef2fe749d735092a3c7757ff2dd5e79f2c2d15
class Livre
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type:"integer")]
    private $id;

    #[ORM\Column(type:"string", length:255)]
    private $titre;

<<<<<<< HEAD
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
=======
    #[ORM\ManyToOne(inversedBy: 'livres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Auteur $auteur = null;

    #[ORM\ManyToOne(inversedBy: 'livres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Genre $genre = null;

    #[ORM\Column(nullable: true)]
    private ?int $anneePublication = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $isbn = null;

    #[ORM\OneToMany(mappedBy: 'livre', targetEntity: Emprunt::class)]
    private Collection $emprunts;

    public function __construct()
    {
        $this->emprunts = new ArrayCollection();
    }
>>>>>>> 99ef2fe749d735092a3c7757ff2dd5e79f2c2d15
}

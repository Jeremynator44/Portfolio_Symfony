<?php

namespace App\Entity;

use App\Repository\ProjetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(type: Types::BLOB, nullable: true)]
    private $image;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lien = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    private ?User $user_id = null;

    /**
     * @var Collection<int, ProjetCompetence>
     */
    #[ORM\OneToMany(targetEntity: ProjetCompetence::class, mappedBy: 'projet')]
    private Collection $projetCompetences;

    public function __construct()
    {
        $this->projetCompetences = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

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

    public function getImage()
    {
        return $this->image;
    }

    public function setImage($image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getImageBase64(): ?string
    {
        if ($this->image) {
            if (is_resource($this->image)) {
                rewind($this->image);
                return base64_encode(stream_get_contents($this->image));
            }

            return base64_encode($this->image);
        }

        return null;
    }

    public function getLien(): ?string
    {
        return $this->lien;
    }

    public function setLien(?string $lien): static
    {
        $this->lien = $lien;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getUserId(): ?User
    {
        return $this->user_id;
    }

    public function setUserId(?User $user_id): static
    {
        $this->user_id = $user_id;

        return $this;
    }

    /**
     * @return Collection<int, ProjetCompetence>
     */
    public function getProjetCompetences(): Collection
    {
        return $this->projetCompetences;
    }

    public function addProjetCompetence(ProjetCompetence $projetCompetence): static
    {
        if (!$this->projetCompetences->contains($projetCompetence)) {
            $this->projetCompetences->add($projetCompetence);
            $projetCompetence->setProjet($this);
        }

        return $this;
    }

    public function removeProjetCompetence(ProjetCompetence $projetCompetence): static
    {
        if ($this->projetCompetences->removeElement($projetCompetence)) {
            // set the owning side to null (unless already changed)
            if ($projetCompetence->getProjet() === $this) {
                $projetCompetence->setProjet(null);
            }
        }

        return $this;
    }
}

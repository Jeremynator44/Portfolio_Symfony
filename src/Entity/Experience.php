<?php

namespace App\Entity;

use App\Repository\ExperienceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExperienceRepository::class)]
class Experience
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $poste = null;

    #[ORM\Column(length: 255)]
    private ?string $entreprise = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateFin = null;

    #[ORM\ManyToOne(inversedBy: 'experiences')]
    private ?User $user_id = null;

    /**
     * @var Collection<int, ExperienceCompetence>
     */
    #[ORM\OneToMany(targetEntity: ExperienceCompetence::class, mappedBy: 'experience')]
    private Collection $experienceCompetences;

    public function __construct()
    {
        $this->experienceCompetences = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPoste(): ?string
    {
        return $this->poste;
    }

    public function setPoste(string $poste): static
    {
        $this->poste = $poste;

        return $this;
    }

    public function getEntreprise(): ?string
    {
        return $this->entreprise;
    }

    public function setEntreprise(string $entreprise): static
    {
        $this->entreprise = $entreprise;

        return $this;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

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
     * @return Collection<int, ExperienceCompetence>
     */
    public function getExperienceCompetences(): Collection
    {
        return $this->experienceCompetences;
    }

    public function addExperienceCompetence(ExperienceCompetence $experienceCompetence): static
    {
        if (!$this->experienceCompetences->contains($experienceCompetence)) {
            $this->experienceCompetences->add($experienceCompetence);
            $experienceCompetence->setExperience($this);
        }

        return $this;
    }

    public function removeExperienceCompetence(ExperienceCompetence $experienceCompetence): static
    {
        if ($this->experienceCompetences->removeElement($experienceCompetence)) {
            // set the owning side to null (unless already changed)
            if ($experienceCompetence->getExperience() === $this) {
                $experienceCompetence->setExperience(null);
            }
        }

        return $this;
    }
}

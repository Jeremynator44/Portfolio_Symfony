<?php

namespace App\Entity;

use App\Repository\FormationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FormationRepository::class)]
class Formation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $diplome = null;

    #[ORM\Column(length: 255)]
    private ?string $ecole = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateFin = null;

    #[ORM\ManyToOne(inversedBy: 'formations')]
    private ?User $user_id = null;

    /**
     * @var Collection<int, FormationCompetence>
     */
    #[ORM\OneToMany(targetEntity: FormationCompetence::class, mappedBy: 'formation')]
    private Collection $formationCompetences;

    public function __construct()
    {
        $this->formationCompetences = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDiplome(): ?string
    {
        return $this->diplome;
    }

    public function setDiplome(string $diplome): static
    {
        $this->diplome = $diplome;

        return $this;
    }

    public function getEcole(): ?string
    {
        return $this->ecole;
    }

    public function setEcole(string $ecole): static
    {
        $this->ecole = $ecole;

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
     * @return Collection<int, FormationCompetence>
     */
    public function getFormationCompetences(): Collection
    {
        return $this->formationCompetences;
    }

    public function addFormationCompetence(FormationCompetence $formationCompetence): static
    {
        if (!$this->formationCompetences->contains($formationCompetence)) {
            $this->formationCompetences->add($formationCompetence);
            $formationCompetence->setFormation($this);
        }

        return $this;
    }

    public function removeFormationCompetence(FormationCompetence $formationCompetence): static
    {
        if ($this->formationCompetences->removeElement($formationCompetence)) {
            // set the owning side to null (unless already changed)
            if ($formationCompetence->getFormation() === $this) {
                $formationCompetence->setFormation(null);
            }
        }

        return $this;
    }
}

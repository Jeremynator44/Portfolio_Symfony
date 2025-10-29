<?php

namespace App\Entity;

use App\Repository\CompetenceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CompetenceRepository::class)]
class Competence
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, ProjetCompetence>
     */
    #[ORM\OneToMany(targetEntity: ProjetCompetence::class, mappedBy: 'competence')]
    private Collection $projetCompetences;

    /**
     * @var Collection<int, ExperienceCompetence>
     */
    #[ORM\OneToMany(targetEntity: ExperienceCompetence::class, mappedBy: 'competence')]
    private Collection $experienceCompetences;

    /**
     * @var Collection<int, FormationCompetence>
     */
    #[ORM\OneToMany(targetEntity: FormationCompetence::class, mappedBy: 'competence')]
    private Collection $formationCompetences;

    public function __construct()
    {
        $this->projetCompetences = new ArrayCollection();
        $this->experienceCompetences = new ArrayCollection();
        $this->formationCompetences = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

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
            $projetCompetence->setCompetence($this);
        }

        return $this;
    }

    public function removeProjetCompetence(ProjetCompetence $projetCompetence): static
    {
        if ($this->projetCompetences->removeElement($projetCompetence)) {
            // set the owning side to null (unless already changed)
            if ($projetCompetence->getCompetence() === $this) {
                $projetCompetence->setCompetence(null);
            }
        }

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
            $experienceCompetence->setCompetence($this);
        }

        return $this;
    }

    public function removeExperienceCompetence(ExperienceCompetence $experienceCompetence): static
    {
        if ($this->experienceCompetences->removeElement($experienceCompetence)) {
            // set the owning side to null (unless already changed)
            if ($experienceCompetence->getCompetence() === $this) {
                $experienceCompetence->setCompetence(null);
            }
        }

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
            $formationCompetence->setCompetence($this);
        }

        return $this;
    }

    public function removeFormationCompetence(FormationCompetence $formationCompetence): static
    {
        if ($this->formationCompetences->removeElement($formationCompetence)) {
            // set the owning side to null (unless already changed)
            if ($formationCompetence->getCompetence() === $this) {
                $formationCompetence->setCompetence(null);
            }
        }

        return $this;
    }
}

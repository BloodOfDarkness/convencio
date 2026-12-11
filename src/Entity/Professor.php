<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Professor extends User
{
    /**
     * @var Collection<int, ProfessorLevel>
     */
    #[ORM\OneToMany(targetEntity: ProfessorLevel::class, mappedBy: 'professor', orphanRemoval: true, cascade: ['persist'])]
    private Collection $professorLevels;

    public function __construct()
    {
        $this->professorLevels = new ArrayCollection();
    }

    /**
     * @return Collection<int, ProfessorLevel>
     */
    public function getProfessorLevels(): Collection
    {
        return $this->professorLevels;
    }

    public function addProfessorLevel(ProfessorLevel $professorLevel): static
    {
        if (!$this->professorLevels->contains($professorLevel)) {
            $this->professorLevels->add($professorLevel);
            $professorLevel->setProfessor($this);
        }

        return $this;
    }

    public function removeProfessorLevel(ProfessorLevel $professorLevel): static
    {
        if ($this->professorLevels->removeElement($professorLevel) && $professorLevel->getProfessor() === $this) {
            $professorLevel->setProfessor(null);
        }

        return $this;
    }
}

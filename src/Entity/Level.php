<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Level
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $levelCode = null;

    #[ORM\Column(length: 255)]
    private ?string $levelName = null;

    /**
     * @var Collection<int, Student>
     */
    #[ORM\OneToMany(targetEntity: Student::class, mappedBy: 'level')]
    private Collection $students;

    /**
     * @var Collection<int, ProfessorLevel>
     */
    #[ORM\OneToMany(targetEntity: ProfessorLevel::class, mappedBy: 'level', orphanRemoval: true, cascade: ['persist'])]
    private Collection $professorLevels;

    /**
     * @var Collection<int, InternshipDate>
     */
    #[ORM\OneToMany(targetEntity: InternshipDate::class, mappedBy: 'level')]
    private Collection $internshipDates;

    public function __construct()
    {
        $this->students = new ArrayCollection();
        $this->professorLevels = new ArrayCollection();
        $this->internshipDates = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLevelCode(): ?string
    {
        return $this->levelCode;
    }

    public function setLevelCode(string $levelCode): static
    {
        $this->levelCode = $levelCode;

        return $this;
    }

    public function getLevelName(): ?string
    {
        return $this->levelName;
    }

    public function setLevelName(string $levelName): static
    {
        $this->levelName = $levelName;

        return $this;
    }

    /**
     * @return Collection<int, Student>
     */
    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function addStudent(Student $student): static
    {
        if (!$this->students->contains($student)) {
            $this->students->add($student);
            $student->setLevel($this);
        }

        return $this;
    }

    public function removeStudent(Student $student): static
    {
        if ($this->students->removeElement($student) && $student->getLevel() === $this) {
            $student->setLevel(null);
        }

        return $this;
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
            $professorLevel->setLevel($this);
        }

        return $this;
    }

    public function removeProfessorLevel(ProfessorLevel $professorLevel): static
    {
        if ($this->professorLevels->removeElement($professorLevel) && $professorLevel->getLevel() === $this) {
            $professorLevel->setLevel(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, InternshipDate>
     */
    public function getInternshipDates(): Collection
    {
        return $this->internshipDates;
    }

    public function addInternshipDate(InternshipDate $internshipDate): static
    {
        if (!$this->internshipDates->contains($internshipDate)) {
            $this->internshipDates->add($internshipDate);
            $internshipDate->setLevel($this);
        }

        return $this;
    }

    public function removeInternshipDate(InternshipDate $internshipDate): static
    {
        if ($this->internshipDates->removeElement($internshipDate) && $internshipDate->getLevel() === $this) {
            $internshipDate->setLevel(null);
        }

        return $this;
    }
}

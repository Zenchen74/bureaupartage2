<?php

namespace App\Entity;

use App\Repository\SalleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalleRepository::class)]
class Salle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $capacite = null;

    /** @var Collection<int, Bureau> */
    #[ORM\OneToMany(targetEntity: Bureau::class, mappedBy: 'salle', orphanRemoval: true)]
    private Collection $bureaux;

    #[ORM\Column]
    private ?bool $reservable = null;

    public function __construct()
    {
        $this->bureaux = new ArrayCollection();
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

    public function getCapacite(): ?int
    {
        return $this->capacite;
    }

    public function setCapacite(int $capacite): static
    {
        $this->capacite = $capacite;

        return $this;
    }

    /** @return Collection<int, Bureau> */
    public function getBureaux(): Collection
    {
        return $this->bureaux;
    }

    public function addBureau(Bureau $bureau): static
    {
        if (!$this->bureaux->contains($bureau)) {
            $this->bureaux->add($bureau);
            $bureau->setSalle($this);
        }

        return $this;
    }

    public function removeBureau(Bureau $bureau): static
    {
        if ($this->bureaux->removeElement($bureau)) {
            if ($bureau->getSalle() === $this) {
                $bureau->setSalle(null);
            }
        }

        return $this;
    }

    public function isReservable(): ?bool
    {
        return $this->reservable;
    }

    public function setReservable(bool $reservable): static
    {
        $this->reservable = $reservable;

        return $this;
    }
}

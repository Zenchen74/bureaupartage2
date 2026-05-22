<?php

namespace App\Entity;

use App\Repository\TypeVeloRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeVeloRepository::class)]
class TypeVelo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomType = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'velos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?self $typeVelo = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'typeVelo')]
    private Collection $velos;

    public function __construct()
    {
        $this->velos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomType(): ?string
    {
        return $this->nomType;
    }

    public function setNomType(string $nomType): static
    {
        $this->nomType = $nomType;

        return $this;
    }

    public function getTypeVelo(): ?self
    {
        return $this->typeVelo;
    }

    public function setTypeVelo(?self $typeVelo): static
    {
        $this->typeVelo = $typeVelo;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getVelos(): Collection
    {
        return $this->velos;
    }

    public function addVelo(self $velo): static
    {
        if (!$this->velos->contains($velo)) {
            $this->velos->add($velo);
            $velo->setTypeVelo($this);
        }

        return $this;
    }

    public function removeVelo(self $velo): static
    {
        if ($this->velos->removeElement($velo)) {
            // set the owning side to null (unless already changed)
            if ($velo->getTypeVelo() === $this) {
                $velo->setTypeVelo(null);
            }
        }

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\StocksRepository;
use Doctrine\ORM\Mapping as ORM;
use \DateTimeImmutable; 

#[ORM\Entity(repositoryClass: StocksRepository::class)]
class Stocks
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null; 

    #[ORM\Column(length: 150)]
    private ?string $size = null; 

    #[ORM\Column]
    private ?int $stocks = null;

    #[ORM\Column(type: 'integer')]
    private ?int $quantity = null;


    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'stocks')]
    #[ORM\JoinColumn(nullable: false)] 
     private ?Product $product = null;


    #[ORM\Column(type: 'datetime_immutable')]
private ?\DateTimeImmutable $date = null;

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; } 
    public function setName(string $name): static 
    {
        $this->name = $name; 
        return $this;
    }

    public function getSize(): ?string { return $this->size; } 
    public function setSize(string $size): static 
    {
        $this->size = $size; 
        return $this;
    }

    public function getStocks(): ?int { return $this->stocks; }
    public function setStocks(int $stocks): static { $this->stocks = $stocks; return $this; }

    public function getQuantity(): ?int { return $this->quantity; }
    public function setQuantity(int $quantity): static { $this->quantity = $quantity; return $this; }

    public function getProduct(): ?Product { return $this->product; } 
    public function setProduct(?Product $product): static 
    {
        $this->product = $product; 
        return $this;
    }

    public function getDate(): ?DateTimeImmutable 
    {
        return $this->date; 
    }


    public function setDate(\DateTimeImmutable $date): self
    {
        $this->date = $date; 
        return $this;
    }
}
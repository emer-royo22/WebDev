<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?User $User = null;

    #[ORM\ManyToOne(inversedBy: 'ProductOrder')]
    private ?Product $product = null;

    #[ORM\Column]
    private ?int $Quantity = null;

    #[ORM\Column]
    private ?float $TotalPrice = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $OrderDate = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $DeliveryDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->User;
    }

    public function setUser(?User $User): static
    {
        $this->User = $User;

        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->Quantity;
    }

    public function setQuantity(int $Quantity): static
    {
        $this->Quantity = $Quantity;

        return $this;
    }

    public function getTotalPrice(): ?float
    {
        return $this->TotalPrice;
    }

    public function setTotalPrice(float $TotalPrice): static
    {
        $this->TotalPrice = $TotalPrice;

        return $this;
    }

    public function getOrderDate(): ?\DateTimeImmutable
    {
        return $this->OrderDate;
    }

    public function setOrderDate(\DateTimeImmutable $OrderDate): static
    {
        $this->OrderDate = $OrderDate;

        return $this;
    }

    public function getDeliveryDate(): ?\DateTimeImmutable
    {
        return $this->DeliveryDate;
    }

    public function setDeliveryDate(\DateTimeImmutable $DeliveryDate): static
    {
        $this->DeliveryDate = $DeliveryDate;

        return $this;
    }
}

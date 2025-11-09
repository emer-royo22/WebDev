<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null; 

    #[ORM\Column(length: 50)]
    private ?string $size = null; 

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $price = null; 
    #[ORM\Column(length: 255)]
    private ?string $image = null;
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $totalStocks = 0; 
    /**
     * @var Collection<int, Stocks>
     */
    
    #[ORM\OneToMany(targetEntity: Stocks::class, mappedBy: 'product', cascade: ['persist', 'remove'])]
    private Collection $stocks; // FIXED: Stocks -> stocks (collection name)

    /**
     * @var Collection<int, Order>
     */
  
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'product', orphanRemoval: true)]
    private Collection $orders; // This was already lowercase

    /**
     * @var Collection<int, Order>
     */
   
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'product')]
    private Collection $productOrder; 
    public function __construct()
    {
        $this->stocks = new ArrayCollection(); 
        $this->orders = new ArrayCollection();
        $this->productOrder = new ArrayCollection();    
    }

    // --- Getters and Setters (Updated for lowercase properties) ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name; 
    }

    public function setName(string $name): static 
    {
        $this->name = $name; 
        return $this;
    }

    public function getSize(): ?string
    {
        return $this->size; 
    }

    public function setSize(string $size): static 
    {
        $this->size = $size; 
        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static 
    {
        $this->price = $price; 
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image; 
    }

    public function setImage(string $image): static 
    {
        $this->image = $image; 
        return $this;
    }

    public function getTotalStocks(): ?int
    {
        return $this->totalStocks; 
    }

    public function setTotalStocks(int $totalStocks): static 
    {
        $this->totalStocks = $totalStocks; 
        return $this;
    }

    // -------------------
    // Relation with Stocks Entity
    // -------------------

    /**
     * @return Collection<int, Stocks>
     */
    public function getStocks(): Collection
    {
        return $this->stocks; 
    }

    public function addStock(Stocks $stock): static
    {
        if (!$this->stocks->contains($stock)) { 
            $this->stocks->add($stock);
            $stock->setProduct($this);
        }
        return $this;
    }

    public function removeStock(Stocks $stock): static
    {
        if ($this->stocks->removeElement($stock)) { 
            if ($stock->getProduct() === $this) {
                $stock->setProduct(null);
            }
        }
        return $this;
    }

    // -------------------
    // Relation with Order Entity (orders)
    // -------------------

    /**
     * @return Collection<int, Order>
     */
    public function getOrders(): Collection
    {
        return $this->orders;
    }

    public function addOrder(Order $order): static
    {
        if (!$this->orders->contains($order)) {
            $this->orders->add($order);
            $order->setProduct($this);
        }

        return $this;
    }

    public function removeOrder(Order $order): static
    {
        if ($this->orders->removeElement($order)) {
           
            if ($order->getProduct() === $this) {
                $order->setProduct(null);
            }
        }

        return $this;
    }

    // -------------------
    // Relation with Order Entity (productOrder)
    // -------------------

    /**
     * @return Collection<int, Order>
     */
    public function getProductOrder(): Collection
    {
        return $this->productOrder;
    }

    public function addProductOrder(Order $productOrder): static
    {
        if (!$this->productOrder->contains($productOrder)) { 
            $this->productOrder->add($productOrder); 
            $productOrder->setProduct($this);
        }

        return $this;
    }
    
    public function removeProductOrder(Order $productOrder): static
    {
        if ($this->productOrder->removeElement($productOrder)) {
            if ($productOrder->getProduct() === $this) {
                $productOrder->setProduct(null);
            }
        }

        return $this;
    }
}
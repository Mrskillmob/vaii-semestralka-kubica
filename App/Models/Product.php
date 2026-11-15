<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Produkt v internetovom obchode ElectroShop.
 */
class Product extends Model
{
    protected ?int $id = null;
    protected string $name = '';
    protected string $description = '';
    protected float $price = 0.0;
    protected int $stock = 0;
    protected int $category_id = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }

    public function setCategoryId(int $categoryId): void
    {
        $this->category_id = $categoryId;
    }
}

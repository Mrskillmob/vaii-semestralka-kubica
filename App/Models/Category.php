<?php
namespace App\Models;

use Framework\Core\Model;

/** Jedna kategória produktov ElectroShopu. */
class Category extends Model
{
    protected ?int $id = null;
    protected string $name = '';
    protected string $description = '';
    protected string $slug = '';

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getSlug(): string { return $this->slug; }

    public function setName(string $name): void { $this->name = $name; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setSlug(string $slug): void { $this->slug = $slug; }
}

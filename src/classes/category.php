<?php 
declare(strict_types=1); 
class Category
{
    public int $id;
    public string $nom;
    public string $description;

    public function __construct(int $id, string $nom, string $description)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;

    }
}
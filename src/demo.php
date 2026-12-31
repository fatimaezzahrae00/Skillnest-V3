<?php 

declare(strict_types=1); 
require_once __DIR__ . '/classes/Category.php';


$roman = new Category(1, 'Roman', 'Categorie des romans');
$science = new Category(2, 'Science', 'hafsa');

echo $roman->nom . '<br>';
echo $science->nom;
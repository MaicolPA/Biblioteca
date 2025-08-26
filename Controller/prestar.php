<?php
require_once '../Class/Biblioteca.php';

$biblioteca = new Biblioteca('../Data/libros.json');
$biblioteca->prestarLibro($_POST['isbn']);
$biblioteca->guardar('../Data/libros.json');

header('Location: ../index.php');

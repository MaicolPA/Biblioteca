<?php
require_once '../Class/Biblioteca.php';

$biblioteca = new Biblioteca('../Data/libros.json');
$biblioteca->eliminarLibro($_POST['isbn']);
$biblioteca->guardar('../Data/libros.json');

header('Location: ../index.php');

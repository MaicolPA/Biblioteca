<?php
require_once '../Class/Libro.php';
require_once '../Class/Biblioteca.php';

$biblioteca = new Biblioteca('../Data/libros.json');

$libro = new Libro(
  $_POST['titulo'],
  $_POST['autor'],
  $_POST['isbn'],
  $_POST['genero'],
  $_POST['anio'],
  $_POST['estado'],
  $_POST['descripcion']
);

$biblioteca->agregarLibro($libro);
$biblioteca->guardar('../Data/libros.json');

header('Location: ../index.php');

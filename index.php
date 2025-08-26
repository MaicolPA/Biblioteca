<?php
require_once './Class/Libro.php';
require_once './Class/Biblioteca.php';

$miBiblioteca = new Biblioteca('./Data/libros.json');

// Determinar libros a mostrar según búsqueda
$coleccion = !empty($_GET['q']) ? $miBiblioteca->buscar($_GET['q']) : $miBiblioteca->getLibros();
$resumen = $miBiblioteca->getEstadisticas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Biblioteca en Línea</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
  <header class="mb-4 text-center">
    <h1 class="fw-bold">📖 Biblioteca en Línea</h1>
    <p class="text-muted">Administra fácilmente tu colección de libros</p>
  </header>

  <!-- Barra de búsqueda -->
  <form method="GET" class="input-group mb-4">
    <input type="text" name="q" class="form-control" placeholder="Buscar por título, autor o género...">
    <button class="btn btn-dark">Buscar</button>
  </form>

  <!-- Botón agregar -->
  <div class="d-flex justify-content-end mb-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">+ Agregar Libro</button>
  </div>

  <!-- Resumen estadístico -->
  <section class="row mb-5 text-center g-3">
    <div class="col-md">
      <div class="p-3 bg-white shadow-sm rounded">📚<br>Total: <strong><?= $resumen['total'] ?></strong></div>
    </div>
    <div class="col-md">
      <div class="p-3 bg-white shadow-sm rounded text-success">✔<br>Disponibles: <strong><?= $resumen['disponibles'] ?></strong></div>
    </div>
    <div class="col-md">
      <div class="p-3 bg-white shadow-sm rounded text-danger">🚫<br>Prestados: <strong><?= $resumen['prestados'] ?></strong></div>
    </div>
  </section>

  <!-- Lista de libros -->
  <div class="row">
    <?php foreach ($coleccion as $ejemplar): ?>
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($ejemplar->getTitulo()) ?></h5>
            <h6 class="card-subtitle mb-2 text-muted">por <?= htmlspecialchars($ejemplar->getAutor()) ?></h6>
            
            <div class="mb-2">
              <span class="badge bg-secondary"><?= $ejemplar->getGenero() ?></span>
              <span class="badge bg-<?= $ejemplar->getEstado() === 'Disponible' ? 'success' : 'danger' ?>">
                <?= $ejemplar->getEstado() ?>
              </span>
            </div>

            <ul class="list-unstyled small">
              <li><strong>ISBN:</strong> <?= $ejemplar->getISBN() ?></li>
              <li><strong>Año:</strong> <?= $ejemplar->getAnio() ?></li>
            </ul>
            <p class="text-muted"><?= htmlspecialchars($ejemplar->getDescripcion()) ?></p>

            <!-- Botones -->
            <div class="d-flex gap-2">
              <form method="POST" action="Controller/eliminar.php">
                <input type="hidden" name="isbn" value="<?= $ejemplar->getISBN() ?>">
                <button class="btn btn-sm btn-outline-danger" title="Eliminar">🗑️</button>
              </form>

              <?php if ($ejemplar->getEstado() === 'Disponible'): ?>
                <form method="POST" action="Controller/prestar.php">
                  <input type="hidden" name="isbn" value="<?= $ejemplar->getISBN() ?>">
                  <button class="btn btn-sm btn-outline-primary" title="Prestar">📖</button>
                </form>
              <?php endif; ?>

              <button class="btn btn-sm btn-outline-secondary" title="Editar" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $ejemplar->getISBN() ?>">✏️</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Editar -->
      <div class="modal fade" id="modalEditar<?= $ejemplar->getISBN() ?>" tabindex="-1">
        <div class="modal-dialog">
          <form method="POST" action="Controller/editar.php" class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Editar Libro</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="isbn" value="<?= $ejemplar->getISBN() ?>">
              <input name="titulo" class="form-control mb-2" value="<?= htmlspecialchars($ejemplar->getTitulo()) ?>" required>
              <input name="autor" class="form-control mb-2" value="<?= htmlspecialchars($ejemplar->getAutor()) ?>" required>
              <input name="genero" class="form-control mb-2" value="<?= htmlspecialchars($ejemplar->getGenero()) ?>" required>
              <input name="anio" type="number" class="form-control mb-2" value="<?= $ejemplar->getAnio() ?>" required>
              <select name="estado" class="form-select mb-2">
                <option value="Disponible" <?= $ejemplar->getEstado() === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="Prestado" <?= $ejemplar->getEstado() === 'Prestado' ? 'selected' : '' ?>>Prestado</option>
              </select>
              <textarea name="descripcion" class="form-control"><?= htmlspecialchars($ejemplar->getDescripcion()) ?></textarea>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button class="btn btn-dark">Guardar cambios</button>
            </div>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="Controller/agregar.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Libro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input name="titulo" class="form-control mb-2" placeholder="Título" required>
        <input name="autor" class="form-control mb-2" placeholder="Autor" required>
        <input name="isbn" class="form-control mb-2" placeholder="ISBN" required>
        <input name="genero" class="form-control mb-2" placeholder="Género" required>
        <input name="anio" type="number" class="form-control mb-2" placeholder="Año" required>
        <select name="estado" class="form-select mb-2">
          <option value="Disponible">Disponible</option>
          <option value="Prestado">Prestado</option>
        </select>
        <textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-dark">Agregar libro</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

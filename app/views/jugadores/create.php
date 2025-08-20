<?php
// app/views/jugadores/create.php
$title = 'Nuevo Jugador';
include __DIR__ . '/../layouts/header.php';
?>

<main>
  <h1>Nuevo Jugador</h1>

  <form method="POST" action="create.php" class="mt-4">
    <div class="mb-3">
      <label for="dni" class="form-label">DNI</label>
      <input type="text" class="form-control" id="dni" name="dni" required>
    </div>

    <div class="mb-3">
      <label for="apellido_nombre" class="form-label">Apellido y Nombre</label>
      <input type="text" class="form-control" id="apellido_nombre" name="apellido_nombre" required>
    </div>

    <div class="mb-3">
      <label for="id_club" class="form-label">Club</label>
      <select class="form-select" id="id_club" name="id_club" required>
        <option value="">Seleccione un club</option>
        <?php foreach ($clubes as $club): ?>
          <option value="<?= $club->id_club ?>"><?= htmlspecialchars($club->nombre) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="imagen" class="form-label">Imagen (URL)</label>
      <input type="text" class="form-control" id="imagen" name="imagen">
    </div>

    <div class="mb-3">
      <label for="id_categoria_afiliacion" class="form-label">Categoría Afiliación</label>
      <select class="form-select" id="id_categoria_afiliacion" name="id_categoria_afiliacion" required>
        <option value="">Seleccione una categoría</option>
        <?php foreach ($categorias as $categoria): ?>
          <option value="<?= $categoria->id_categoria ?>"><?= htmlspecialchars($categoria->nombre) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="id_categoria_temporal" class="form-label">Categoría Temporal</label>
      <select class="form-select" id="id_categoria_temporal" name="id_categoria_temporal" required>
        <option value="">Seleccione una categoría</option>
        <?php foreach ($categorias as $categoria): ?>
          <option value="<?= $categoria->id_categoria ?>"><?= htmlspecialchars($categoria->nombre) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email">
    </div>

    <div class="mb-3">
      <label for="telefono" class="form-label">Teléfono</label>
      <input type="text" class="form-control" id="telefono" name="telefono">
    </div>

    <div class="mb-3">
      <label for="ranking_anterior" class="form-label">Ranking Anterior</label>
      <input type="number" class="form-control" id="ranking_anterior" name="ranking_anterior" min="0" value="0">
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </form>
</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
<?php
// app/views/jugadores/index.php
$title = 'Gestión de Jugadores';
include __DIR__ . '/../layouts/header.php';
?>

<main>
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestión de Jugadores</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
      <a href="create.php" class="btn btn-sm btn-success">
        <i class="bi bi-plus-circle"></i> Nuevo Jugador
      </a>
    </div>
  </div>

  <form class="row g-3 mb-4" method="GET" action="">
    <div class="col-md-4">
      <label for="nombre" class="form-label">Nombre/Apellido</label>
      <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($_GET['nombre'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label for="id_categoria" class="form-label">Categoría</label>
      <select class="form-select" id="id_categoria" name="id_categoria">
        <option value="">Todas</option>
        <?php foreach ($categorias as $categoria): ?>
          <option value="<?= $categoria->id_categoria ?>" <?= (isset($_GET['id_categoria']) && $_GET['id_categoria'] == $categoria->id_categoria) ? 'selected' : '' ?>>
            <?= htmlspecialchars($categoria->nombre) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label for="id_club" class="form-label">Club</label>
      <select class="form-select" id="id_club" name="id_club">
        <option value="">Todos</option>
        <?php foreach ($clubes as $club): ?>
          <option value="<?= $club->id_club ?>" <?= (isset($_GET['id_club']) && $_GET['id_club'] == $club->id_club) ? 'selected' : '' ?>>
            <?= htmlspecialchars($club->nombre) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-primary">Buscar</button>
      <a href="index.php" class="btn btn-secondary">Limpiar Filtros</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>DNI</th>
          <th>Apellido y Nombre</th>
          <th>Club</th>
          <th>Categoría Afiliación</th>
          <th>Email</th>
          <th>Teléfono</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($jugadores)): ?>
          <?php foreach ($jugadores as $jugador): ?>
          <tr>
            <td><?= htmlspecialchars($jugador->dni) ?></td>
            <td><?= htmlspecialchars($jugador->apellido_nombre) ?></td>
            <td><?= htmlspecialchars($jugador->club_nombre) ?></td>
            <td><?= htmlspecialchars($jugador->categoria_nombre) ?></td>
            <td><?= htmlspecialchars($jugador->email) ?></td>
            <td><?= htmlspecialchars($jugador->telefono) ?></td>
            <td>
              <a href="edit.php?id=<?= $jugador->id_jugador ?>" class="btn btn-info btn-sm">
                <i class="bi bi-pencil"></i> Editar
              </a>
              <a href="delete.php?id=<?= $jugador->id_jugador ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este jugador?');">
                <i class="bi bi-trash"></i> Eliminar
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7">No se encontraron jugadores.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
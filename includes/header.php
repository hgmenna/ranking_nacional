<?php
// includes/header.php
?>
<header class="navbar navbar-dark bg-dark sticky-top flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Ranking Nacional</a>
  <div class="navbar-nav">
    <div class="nav-item text-nowrap">
      <span class="navbar-text text-white px-3">
        Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
      </span>
      <a class="nav-link px-3" href="/admin/logout.php">Cerrar sesión</a>
    </div>
  </div>
</header>
?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Panel de Administración</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-size: .875rem;
    }
    .sidebar {
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 56px; /* altura header */
      overflow-x: hidden;
      overflow-y: auto;
    }
    main {
      margin-left: 250px;
      padding: 20px;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>

  <main>
    <h1>Panel de Administración</h1>
    <p>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>!</p>
    <!-- Aquí va el contenido del panel -->
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
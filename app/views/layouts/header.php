<?php
// app/views/layouts/header.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $title ?? 'Panel de Administración' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="/assets/css/admin.css" rel="stylesheet" />
</head>
<body>
  <?php include __DIR__ . '/../../includes/header.php'; ?>
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
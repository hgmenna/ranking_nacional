<?php
// ranking_nacional/app/views/home/index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking General</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Ranking General de 5 Quillas</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Nombre</th>
                    <th>Club</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ranking as $jugador): ?>
                <tr>
                    <td><?= htmlspecialchars($jugador['posicion']) ?></td>
                    <td><?= htmlspecialchars($jugador['nombre']) ?></td>
                    <td><?= htmlspecialchars($jugador['club']) ?></td>
                    <td><?= htmlspecialchars($jugador['puntos']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
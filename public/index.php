<?php
// ranking_nacional/public/index.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/autoload.php';

// Instanciar el controlador y mostrar la vista
require_once __DIR__ . '/../app/controllers/HomeController.php';
$controller = new HomeController($pdo);
$controller->index();
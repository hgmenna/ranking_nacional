<?php
// app/controllers/JugadorController.php

require_once __DIR__ . '/../models/Jugador.php';

class JugadorController {
    private $pdo;
    private $jugadorModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->jugadorModel = new Jugador($pdo);
    }

    public function index() {
        $filtros = [];
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $filtros['nombre'] = $_GET['nombre'] ?? '';
            $filtros['id_categoria'] = $_GET['id_categoria'] ?? '';
            $filtros['id_club'] = $_GET['id_club'] ?? '';
        }
        $jugadores = $this->jugadorModel->getAll($filtros);
        require __DIR__ . '/../views/jugadores/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'dni' => $_POST['dni'],
                'apellido_nombre' => $_POST['apellido_nombre'],
                'id_club' => $_POST['id_club'],
                'imagen' => $_POST['imagen'] ?? null,
                'id_categoria_afiliacion' => $_POST['id_categoria_afiliacion'],
                'id_categoria_temporal' => $_POST['id_categoria_temporal'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'ranking_anterior' => $_POST['ranking_anterior'],
            ];
            $this->jugadorModel->create($data);
            header('Location: index.php');
            exit;
        }
        $categorias = $this->jugadorModel->getCategorias();
        $clubes = $this->jugadorModel->getClubes();
        require __DIR__ . '/../views/jugadores/create.php';
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'dni' => $_POST['dni'],
                'apellido_nombre' => $_POST['apellido_nombre'],
                'id_club' => $_POST['id_club'],
                'imagen' => $_POST['imagen'] ?? null,
                'id_categoria_afiliacion' => $_POST['id_categoria_afiliacion'],
                'id_categoria_temporal' => $_POST['id_categoria_temporal'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'ranking_anterior' => $_POST['ranking_anterior'],
            ];
            $this->jugadorModel->update($id, $data);
            header('Location: index.php');
            exit;
        }
        $jugador = $this->jugadorModel->getById($id);
        $categorias = $this->jugadorModel->getCategorias();
        $clubes = $this->jugadorModel->getClubes();
        require __DIR__ . '/../views/jugadores/edit.php';
    }

    public function delete($id) {
        $this->jugadorModel->delete($id);
        header('Location: index.php');
        exit;
    }
}
?>
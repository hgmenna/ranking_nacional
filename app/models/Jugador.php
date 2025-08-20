<?php
// app/models/Jugador.php

class Jugador {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Obtener todos los jugadores con filtros opcionales
    public function getAll($filtros = []) {
        $sql = "SELECT j.*, c.nombre as club_nombre, cat.nombre as categoria_nombre 
                FROM jugadores j 
                LEFT JOIN clubes c ON j.id_club = c.id_club 
                LEFT JOIN categorias cat ON j.id_categoria_afiliacion = cat.id_categoria";

        $params = [];
        $where = [];

        if (!empty($filtros['nombre'])) {
            $where[] = "(j.apellido_nombre LIKE ?)";
            $params[] = '%' . $filtros['nombre'] . '%';
        }

        if (!empty($filtros['id_categoria'])) {
            $where[] = "j.id_categoria_afiliacion = ?";
            $params[] = $filtros['id_categoria'];
        }

        if (!empty($filtros['id_club'])) {
            $where[] = "j.id_club = ?";
            $params[] = $filtros['id_club'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY j.apellido_nombre";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Obtener un jugador por ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM jugadores WHERE id_jugador = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Crear un nuevo jugador
    public function create($data) {
        $sql = "INSERT INTO jugadores (dni, apellido_nombre, id_club, imagen, id_categoria_afiliacion, 
                id_categoria_temporal, email, telefono, ranking_anterior) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['dni'], $data['apellido_nombre'], $data['id_club'], $data['imagen'],
            $data['id_categoria_afiliacion'], $data['id_categoria_temporal'],
            $data['email'], $data['telefono'], $data['ranking_anterior']
        ]);
    }

    // Actualizar un jugador
    public function update($id, $data) {
        $sql = "UPDATE jugadores SET dni = ?, apellido_nombre = ?, id_club = ?, imagen = ?, 
                id_categoria_afiliacion = ?, id_categoria_temporal = ?, email = ?, 
                telefono = ?, ranking_anterior = ? WHERE id_jugador = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['dni'], $data['apellido_nombre'], $data['id_club'], $data['imagen'],
            $data['id_categoria_afiliacion'], $data['id_categoria_temporal'],
            $data['email'], $data['telefono'], $data['ranking_anterior'], $id
        ]);
    }

    // Eliminar un jugador
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM jugadores WHERE id_jugador = ?");
        return $stmt->execute([$id]);
    }

    // Obtener todas las categorías para selects
    public function getCategorias() {
        $stmt = $this->pdo->query("SELECT * FROM categorias ORDER BY nombre");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Obtener todos los clubes para selects
    public function getClubes() {
        $stmt = $this->pdo->query("SELECT * FROM clubes ORDER BY nombre");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
?>
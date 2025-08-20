<?php
// ranking_nacional/app/controllers/HomeController.php

class HomeController {
    private $pdo;
    private $rankingModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        require_once __DIR__ . '/../models/RankingModel.php';
        $this->rankingModel = new RankingModel($pdo);
    }

    public function index() {
        $ranking = $this->rankingModel->getRankingGeneral();
        require_once __DIR__ . '/../views/home/index.php';
    }
}

?>
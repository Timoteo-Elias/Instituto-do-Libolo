<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../Controller/PagamentoController.php';
    require_once __DIR__ . '/../Model/DAO/PagamentoDao.php';
    require_once __DIR__ . '/../Model/Pagamento.php';

    require_once __DIR__ . '/../../Config/config.php';

    $pagamentoDao = new PagamentoDao();
    $pagamentoController = new PagamentoController($pagamentoDao);


    if (isset($_GET['pesquisa']) && trim($_GET['pesquisa']) !== '') {
        $pagamentoController->getEstudante(trim($_GET['pesquisa']));
        header("Location: ../Views/contabilidade/novo_pagamento.php");
        exit;
    }
  


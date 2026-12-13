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


    if (isset($_POST['pagar'])) {
        $salvou = $pagamentocontroller->insert(
            trim($_POST['estudante'] ?? ''),
            trim($_POST['matricula'] ?? ''),
            trim($_POST['recibo'] ?? ''),
            trim($_POST['tipo_pagamento'] ?? ''),
            trim($_POST['referencia'] ?? ''),
            trim($_POST['metodo'] ?? ''),
            trim($_POST['valor'] ?? ''),
            trim($_POST['descricao'] ?? ''),
            trim($_POST['usuario'] ?? '')
        );

        if ($salvou) {
            $_SESSION['sucesso'] = "Pagamento processado com sucesso!";
        } else {
            if(empty($_SESSION['erro'])) {
                $_SESSION['erro'] = "Não foi possível realizar o pagamento. Verifique os dados digitados.";
            }
        }
        header("Location: ../Views/contabilidade/pagamentos.php");
        exit();
    }

  


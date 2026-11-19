<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../Controller/EstudanteController.php';
    require_once __DIR__ . '/../Model/DAO/EstudanteDAO.php';
    require_once __DIR__ . '/../Model/Estudante.php';

    require_once __DIR__ . '/../../Config/config.php';

    $estudanteDao = new EstudanteDao();
    $estudantecontroller= new EstudanteController($estudanteDao);

    if (isset($_POST['add-estudante'])) {

        $salvou = $estudantecontroller->insert(
            trim($_POST['processo'] ?? ''),
            trim($_POST['nome'] ?? ''),
            trim($_POST['bi'] ?? ''),
            trim($_POST['sexo'] ?? ''),
            trim($_POST['data_nascimento'] ?? ''),
            trim($_POST['nome_pai'] ?? ''),
            trim($_POST['nome_mae'] ?? ''),
            trim($_POST['email'] ?? ''),
            trim($_POST['telefone'] ?? '')
            
        );
        if ($salvou) {
            $_SESSION['sucesso'] = "Estudante cadastrado com sucesso!";
        } else {
            if(empty($_SESSION['erro'])) {
                $_SESSION['erro'] = "Não foi possível Cadastrar o Estudante. Verifique os dados digitados.";
            }
        }
        header("Location: ../Views/secretaria/estudantes.php");
        exit();
    }

    // if(isset($_GET['id']) && $_GET['id'] !== ''){
    //     $usuariocontroller->Delete($_GET['id']);

    //    $_SESSION['delete'] = "O registo do Usuario foi Eliminado com sucesso.";
    //     header("location:../Views/adm/user.php");
    //     exit;
    // }
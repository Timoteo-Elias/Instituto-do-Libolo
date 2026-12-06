<?php
    use Model\Matricula;

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ .'/../Controller/MatriculaController.php';
    require_once __DIR__ .'/../Model/DAO/MatriculaDao.php';
    require_once __DIR__ .'/../Model/Matricula.php';
    require_once __DIR__ .'/../../Config/config.php';


    $matriculaDao = new MatriculaDao();
    $matriculaController = new MatriculaController($matriculaDao);

    if (isset($_POST['add-matricula'])) {
        $salvou = $matriculaController->insert(
            trim($_POST['estudante'] ?? ''),
            trim($_POST['curso'] ?? ''),
            trim($_POST['turma'] ?? ''),
            trim($_POST['tipo'] ?? ''),
            trim($_POST['nivel'] ?? ''),
            trim($_POST['lectivo'] ?? '')
        );

        if ($salvou) {
            $_SESSION['sucesso'] = "Estudante matriculado com sucesso, dirija-se à contabilidade para efetuar o pagamento!";
        } else {
            if(empty($_SESSION['erro'])) {
                $_SESSION['erro'] = "Não foi possível salvar a Matricula. Verifique os dados digitados.";
            }
        }
        header("Location: ../Views/secretaria/matricula.php");
        exit();
    }

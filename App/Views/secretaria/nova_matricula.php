<?php 
    require_once __DIR__ . '/../../Model/DAO/MatriculaDao.php';
    require_once __DIR__ . '/../../Model/Matricula.php';
    require_once __DIR__ . '/../../Controller/MatriculaController.php';

    $matriculaDao = new MatriculaDao();
    $matriculaController = new MatriculaController($matriculaDao);
    $estudantes = $matriculaController->getEstudante();
    $cursos = $matriculaController->getCurso();
    $turmas = $matriculaController->getTurma();
    $lectivos = $matriculaController->getLectivo();
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../Public/CSS/bootstrap.min.css">
    <link rel="stylesheet" href="../../../Public/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../../Public/CSS/style.css">
    <link rel="stylesheet" href="../../../Public/JS/action.js">
    <title>Cadastro de Funcionário</title>
</head>
<body>
    <section class="wrapper">
        <?php include_once '../resource/sidebar.php' ?>

        <div class="section" style="">
            <?php include_once '../resource/header.php'?>
            <div class="container p-2 body">
                <div class="mt-2" style="overflow-y: auto; max-height: 500px;">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">
                            <h4 class="mb-0">Matricula </h4>
                        </div>
                        <div class="card-body">
                            <form action="../../CPU/CPU_Matricula.php" method="POST" enctype="multipart/form-data" >
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label fw-bold">Estudante *</label>
                                        <select name="estudante" class="form-select" required>
                                            <option value="">Selecione Estudante</option>
                                            <?php foreach ($estudantes as $estudante): ?>
                                                <option value="<?= $estudante['id_estudante'] ?>"><?= $estudante['nome'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                   <div class="col-md-6 mb-2">
                                        <label class="form-label fw-bold">Curso *</label>
                                        <select name="curso" class="form-select" required>
                                            <option value="">Selecione o curso</option>
                                            <?php foreach ($cursos as $curso): ?>
                                                <option value="<?= $curso['id_curso'] ?>"><?= $curso['nome'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label fw-bold"> Turma*</label>
                                        <select name="turma" class="form-select" required>
                                            <option value="">Selecione a turma</option>
                                            <?php foreach ($turmas as $turma): ?>
                                                <option value="<?= $turma['id_turma'] ?>"><?= $turma['nome'] ?> <?= $turma['periodo'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label fw-bold">Tipo*</label>
                                        <select name="tipo" class="form-select" required>
                                            <option value="">Selecione o tipo</option>
                                            <option value="Nova">Nova</option>
                                            <option value="Confirmacao">Confirmação</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label fw-bold">Nivel*</label>
                                        <select name="nivel" class="form-select" required>
                                            <option value="">Selecione o nível</option>
                                            <option value="1 ano">1º Ano</option>
                                            <option value="2 ano">2º Ano</option>

                                            <option value="3 ano">3º Ano</option>
                                            <option value="4 ano">4º Ano</option>
                                            <option value="5 ano">5º Ano</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="form-label fw-bold">Ano Lectivo*</label>
                                        <select name="lectivo" class="form-select" required>
                                            <option value=""></option>
                                            <?php foreach ($lectivos as $lectivo): ?>
                                                <option value="<?= $lectivo['id_lectivo'] ?>"><?= $lectivo['ano'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" name="add-matricula" class="btn btn-sm btn-success"> Matricular</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once '../resource/mobile.php' ?>
    </section>
</body>
</html>
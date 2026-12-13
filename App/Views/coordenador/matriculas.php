<?php
    include_once(__DIR__ . '/../resource/auth.php');
    require_once __DIR__ . '/../../Controller/MatriculaController.php';
    require_once __DIR__ . '/../../Model/DAO/MatriculaDao.php';
    require_once __DIR__ . '/../../Model/Matricula.php';


    $matriculaDao = new MatriculaDao(); 
    $matriculaController = new MatriculaController($matriculaDao);
    $matricula = $matriculaController->index();
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../Public/CSS/bootstrap.min.css">
    <link rel="stylesheet" href="../../../Public/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../../Public/CSS/style.css">
    <link rel="stylesheet" href="../../../Public/JS/action.js">
    <title>Estudantes</title>
</head>
<body>
    <section class="wrapper">
        <?php include_once '../resource/sidebar.php' ?>

        <div class="section" style="">
            <?php include_once '../resource/header.php'?>
            <div class="container p-4 body">
                <div class="rounded shadow p-2 card-adm" style="background:azure;">
                    <div class="d-flex">
                        <div>
                            <h1 class="text-danger  me-3"><i class="bi bi-mortarboard-fill"></i></h1>
                        </div>
                        <div>
                            <h5 class="text-primary fw-bolder mt-2">Coordenação de Cursos</h5>
                            <small class="mt-0 pt-0 text-secondary" style="font-size:12px"><?php echo isset($_SESSION['usuario_logged']['nome']) ? htmlspecialchars($_SESSION['usuario_logged']['nome']) : 'Not Found'; ?></small>
                        </div>
                    </div>
                    
                </div>
                <div class="mt-4">
                    <div class="row">
                        <div class="col-sm-12 col-md-4 col-lg-4 mb-3">
                            <h4 class="text-primary" >Matriculas: 26/27</h4>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                            <form action="" method="POST" class="w-100">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Buscar Funcionário pelo Nome, Nif ou Codigo" aria-label="Username" aria-describedby="basic-addon1">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                                </div>
                            </form>
                        </div>
                        <div class="col-sm-12 col-md-2 col-lg-2 text-end mb-3">
                            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="bi bi-printer-fill"></i> Imprimir</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table align-middle table-sm table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Estudante</th>
                                <th scope="col">Curso</th>
                                <th scope="col">Turma</th>
                                <th scope="col">Tipo de Matricula</th>
                                <th scope="col">Nivel</th>
                                <th scope="col">Ano Lectivo</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($matricula as $trim){ ?>
                            <tr class="fs-6">
                                <td><?= htmlspecialchars($trim['estudante'])?></td>
                                <td><?= htmlspecialchars($trim['curso'])?></td>
                                <td><?= htmlspecialchars($trim['turma'])?></td>
                                <td><?= htmlspecialchars($trim['tipo'])?></td>
                                <td><?= htmlspecialchars($trim['nivel'])?></td>
                                <td><?= htmlspecialchars($trim['ano_lectivo'])?></td>
                                <td><?php if ($trim['estado_matricula'] === 'Ativo') { ?>
                                        <span class="badge bg-success"><?= htmlspecialchars($trim['estado_matricula']) ?></span>
                                    <?php } else if ($trim['estado_matricula'] === 'Pendente') { ?>
                                        <span class="badge bg-warning"><?= htmlspecialchars($trim['estado_matricula']) ?></span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger"><?= htmlspecialchars($trim['estado_matricula']) ?></span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    <button class="btn btn-sm btn-outline-success"><i class="bi bi-eye"></i></button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php include_once '../resource/mobile.php' ?>
    </section>
</body>
</html>
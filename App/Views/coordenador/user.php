<?php
    include_once(__DIR__ . '/../resource/auth.php');
    require_once __DIR__ . '/../../Controller/EstudanteController.php';
    require_once __DIR__ . '/../../Model/DAO/EstudanteDao.php';
    require_once __DIR__ . '/../../Model/Estudante.php';


    $estudanteDao = new EstudanteDao(); 
    $estudanteController = new EstudanteController($estudanteDao);
    $estudantes = $estudanteController->getUser();
    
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
                        <div class="col-sm-12 col-md-8 col-lg-8 mb-3">
                            <form action="" method="POST" class="w-100">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Buscar Funcionário pelo Nome, Nif ou Codigo" aria-label="Username" aria-describedby="basic-addon1">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                                </div>
                            </form>
                        </div>
                        <div class="col-sm-12 col-md-4 col-lg-4 text-end mb-3">
                            <a href="add_user.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Adicionar Usuário</a>
                            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="bi bi-printer-fill"></i> Imprimir</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table align-middle table-sm table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Processo</th>
                                <th scope="col">Nome Completo</th>
                                <th scope="col">Email</th>
                                <th scope="col">Imagem de Perfil</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($estudantes as $trim){ ?>
                            <tr class="fs-6">
                                <td><?= htmlspecialchars($trim['processo'])?></td>
                                <td><?= htmlspecialchars($trim['nome'])?></td>
                                <td><?= htmlspecialchars($trim['email'])?></td>
                                <td>
                                    <?php if (!empty($trim['foto'])): ?>
                                        <img src="../../../Public/IMG/<?= htmlspecialchars($trim['foto']) ?>" alt="Imagem de Perfil" class="img-thumbnail" style="width: 50px; height: 50px;">
                                    <?php else: ?>
                                        <i class="bi bi-person-fill fs-5"></i>
                                    <?php endif; ?>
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
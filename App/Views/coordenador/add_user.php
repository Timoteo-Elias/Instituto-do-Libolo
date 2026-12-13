
<?php
    include_once(__DIR__ . '/../resource/auth.php');
    require_once __DIR__ . '/../../Controller/EstudanteController.php';
    require_once __DIR__ . '/../../Model/DAO/EstudanteDao.php';
    require_once __DIR__ . '/../../Model/Estudante.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $estudanteDao = new EstudanteDao();
    $estudanteController = new EstudanteController($estudanteDao);

    $pesquisa = trim($_GET['pesquisa'] ?? '');

    $estudantes = [];
    if (!empty($pesquisa)) {
        $estudantes = $estudanteController->getAluno($pesquisa);
    }

    $idUsuario   = $_SESSION['usuario_logged']['id'] ?? null;
    $nomeUsuario = $_SESSION['usuario_logged']['nome'] ?? 'Operador Indefinido';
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
    <title>Document</title>
</head>
<body>
    <section class="wrapper">
        <?php include_once '../resource/sidebar.php' ?>

        <div class="section" style="">
            <?php include_once '../resource/header.php'?>
            <div class="container p-4 body">
                <div class=" mt-4">
                    <div class="rounded shadow p-2 card-adm" style="background:white;">
                        <form method="GET" >
                            <div class="row mb-3">
                                <div class="col-md-10">
                                    <input type="text" name="pesquisa" class="form-control" placeholder="Digite o nome ou número de processo" value="<?= htmlspecialchars($pesquisa) ?>"required>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Pesquisar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="mt-3 ">
                        <div class="card bg-white p-3">
                            <?php if (!empty($pesquisa) && !empty($estudantes)): ?>
                            <form action="../../CPU/CPU_Estudante.php" method="POST" enctype="multipart/form-data">
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Estudante*</label>
                                        <select name="estudante" class="form-select" required>
                                            <?php foreach ($estudantes as $estudante): ?>
                                                <option value="<?= htmlspecialchars($estudante['id_estudante']) ?>">
                                                    <?= htmlspecialchars($estudante['nome']) ?> - <?= htmlspecialchars($estudante['processo']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Email</label>
                                        <select name="email" class="form-select" required>
                                            <?php foreach ($estudantes as $estudante): ?>
                                                <option value="<?= htmlspecialchars($estudante['email']) ?>">
                                                    <?= htmlspecialchars($estudante['email']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label fw-bold">Perfil</label>
                                        <input type="text" name="perfil" class="form-control " value="aluno" readonly>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Senha</label>
                                        <input type="password" name="senha" class="form-control " value="">
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label fw-bold">Carregar foto de perfil</label>
                                        <input type="file" name="foto_perfil" class="form-control">
                                    </div>                                    
                                </div>
                                <button type="submit" name="salvar" class="btn  btn-primary mt-2 w-25"> 
                                    Salvar
                                </button>
                            </form>
                            <?php else: ?>
                                <p class="text-center">Nenhum estudante encontrado.</p> 
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once '../resource/mobile.php' ?>
    </section>
</body>
</html>
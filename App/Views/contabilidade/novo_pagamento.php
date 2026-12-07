
<?php
    include_once(__DIR__ . '/../resource/auth.php');
    require_once __DIR__ . '/../../Controller/PagamentoController.php';
    require_once __DIR__ . '/../../Model/DAO/PagamentoDao.php';
    require_once __DIR__ . '/../../Model/Pagamento.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $pagamentoDao = new PagamentoDao();
    $pagamentoController = new PagamentoController($pagamentoDao);

    $pesquisa = trim($_GET['pesquisa'] ?? '');

    $estudantes = [];
    if (!empty($pesquisa)) {
        $estudantes = $pagamentoController->getEstudante($pesquisa);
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
                            <form action="" method="Post">
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Estudante*</label>
                                        <select name="estudante" class="form-select" required>
                                            <?php foreach ($estudantes as $estudante): ?>
                                                <option value="<?= htmlspecialchars($estudante['id_estudante']) ?>">
                                                    <?= htmlspecialchars($estudante['estudante']) ?> - <?= htmlspecialchars($estudante['cod']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Matricula</label>
                                        <select name="curso" class="form-select" required>
                                            <option value="">Não</option>
                                            <?php foreach ($estudantes as $estudante): ?>
                                                <option value="<?= htmlspecialchars($estudante['id_matricula']) ?>">
                                                    <?= htmlspecialchars($estudante['estudante']) ?> - <?= htmlspecialchars($estudante['id_matricula']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label fw-bold">Nº de Recibo</label>
                                        <input type="text" name="processo" class="form-control " value="" readonly>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Tipo de Pagamento</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="Todos">Todos</option>
                                            <option value="Pago">Pago</option>
                                            <option value="Pendente">Pendente</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Referência de Pagamento</label>
                                        <input type="text" name="processo" class="form-control " value="">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Método de Pagamento</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="Todos">Todos</option>
                                            <option value="Pago">Pago</option>
                                            <option value="Pendente">Pendente</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Valor a Pagar</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="Todos">Todos</option>
                                            <option value="Pago">Pago</option>
                                            <option value="Pendente">Pendente</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Descrição</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="Todos">Todos</option>
                                            <option value="Pago">Pago</option>
                                            <option value="Pendente">Pendente</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Responsável</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="Todos">Todos</option>
                                            <option value="Pago">Pago</option>
                                            <option value="Pendente">Pendente</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Estado</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="Todos">Todos</option>
                                            <option value="Pago">Pago</option>
                                            <option value="Pendente">Pendente</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2 d-flex align-items-end">
                                        <button type="submit" name="pagar" class="btn  btn-primary mt-4"> 
                                            Processar Pagamento
                                        </button>
                                    </div>
                                </div>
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
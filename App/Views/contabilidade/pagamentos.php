<?php
    include_once(__DIR__ . '/../resource/auth.php');
    require_once __DIR__ . '/../../Controller/PagamentoController.php';
    require_once __DIR__ . '/../../Model/DAO/PagamentoDao.php';
    require_once __DIR__ . '/../../Model/Pagamento.php';


    $pagamentoDao = new PagamentoDao(); 
    $pagamentoController = new PagamentoController($pagamentoDao);
    $pagamento = $pagamentoController->index();

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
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
                <div class="rounded shadow p-2 text-white card-adm" style="background:darkblue;">
                    <div class="d-flex justify-content-between">
                        <div class="d-flex">
                            <h2 class="me-3"><i class="bi bi-credit-card-2-back-fill"></i></h2>
                            <h5 style="font-size:20px" class="text-white fw-bolder mt-2 mb-0 pb-0">Pagamentos</h5>
                        </div>
                        <div class="">
                            <a class="btn btn-primary" href="novo_pagamento.php"><i class="bi bi-plus">Novo Pagamento</i></a>
                        </div>
                    </div>
                </div>
                <div class=" mt-4">
                    <div class="rounded shadow p-2 card-adm" style="background:white;">
                        <form action="" method="POST" enctype="multipart/form-data" >
                            <div class="row mb-3">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-bold">Estudante *</label>
                                    <input type="search" name="estudante" id="input" class="form-control" placeholder="Nome ou Nº de Processo" required="required" title="">        
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label fw-bold">Tipo de Pagamento*</label>
                                    <select name="curso" class="form-select" required>
                                        <option value="Todos">Todos</option>
                                        <option value="Matricula">Matrícula</option>
                                        <option value="Propina">Propína</option>
                                        <option value="Outro">Outro</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label fw-bold">Referência*</label>
                                    <select name="referencia" class="form-select" required>
                                        <option value="Todos">Mês</option>
                                        <option value="Matricula">Matrícula</option>
                                        <option value="Propina">Propína</option>
                                        <option value="Outro">Outro</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2 mt-1 text-end">
                                    <button type="submit" name="buscar" class="btn  btn-primary mt-4"> 
                                        <i class="bi bi-search me-1"></i>Pesquisar
                                    </button>
                                    <button type="submit" name="buscar" class="btn  btn-secondary mt-4"> 
                                        <i class="bi bi-arrow-repeat me-1"></i>Limpar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="mt-3 ">
                        <div class="card bg-white p-1">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="bg-primary text-white text-center p-2 rounded-top">
                                        <h4 class="fw-bold">
                                        <i class="bi bi-list"></i>
                                        Histórico de Pagamentos</h4>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <div class="mt-2">
                                        <table class="table ">
                                            <thead class="p-2 fs-6 text-white rounded" style="background:#0c142ce5;">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Tipo de Pagamento</th>
                                                    <th>Referência</th>
                                                    <th>Valor</th>
                                                    <th>Data de Pagamento</th>
                                                    <th>Método</th>
                                                    <th>Recibo</th>
                                                    <th>Estado</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($pagamento as $trim): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($trim['id_pagamento'])?></td>
                                                    <td><?= htmlspecialchars($trim['tipo'])?></td>
                                                    <td><?= htmlspecialchars($trim['referencia'])?></td>
                                                    <td><?= htmlspecialchars($trim['valor'])?></td> 
                                                    <td><?= htmlspecialchars($trim['data_pagamento'])?></td> 
                                                    <td><?= htmlspecialchars($trim['metodo'])?></td> 
                                                    <td><?= htmlspecialchars($trim['recibo'])?></td> 
                                                    <td><?= htmlspecialchars($trim['estado'])?></td> 
                                                    <td>
                                                        <a href="" class="btn btn-sm btn-primary"><i class="bi bi-eyes-fill"></i></a>
                                                        <a href="" class="btn btn-sm btn-dark"><i class="bi bi-print-fill"></i></a>
                                                    </td> 
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-between mt-3">
                                            <div>
                                                <p class="fw-bolder">Mostrando <small>5</small> de <small>10</small></p>
                                            </div>
                                            <div>
                                                <a class="btn btn-sm btn-secondary" href="#" role="button"><</a>
                                                <a class="btn btn-sm btn-primary" href="#" role="button">1</a>
                                                <a class="btn btn-sm btn-secondary" href="#" role="button">></a>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once '../resource/mobile.php' ?>
    </section>
</body>
</html>
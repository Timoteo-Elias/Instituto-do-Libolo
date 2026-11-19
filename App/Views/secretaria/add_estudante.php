<?php 
    require_once __DIR__ . '/../../Model/DAO/EstudanteDao.php';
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
                            <h4 class="mb-0">Cadastramento do Estudante </h4>
                        </div>
                        <div class="card-body">
                            <form action="../../CPU/CPU_Estudante.php" method="POST" enctype="multipart/form-data" >
                                <h6 class="bg-secondary form-label fw-bold p-1 text-white text-center">Dados pessoais</h6>
                                <div class="row mb-3">
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label fw-bold">Nº Processo</label>
                                        <input type="text" name="processo" class="form-control " value="<?=EstudanteDao::getCod()?>" readonly>
                                    </div>
                                    <div class="col-md-10 mb-2">
                                        <label class="form-label fw-bold">Nome Completo *</label>
                                        <input type="text" name="nome" class="form-control" placeholder="Ex: Jose Augusto" required>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold">BI *</label>
                                        <input type="text" name="bi" class="form-control" placeholder="joseaugusto@gmail.com" required>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold">Gênero *</label>
                                        <select name="sexo" class="form-select" required>
                                            <option value="">Selecione o gênero</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Feminino</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold">Data de Nascimento *</label>
                                        <input type="date" name="data_nascimento" class="form-control" placeholder="joseaugusto@gmail.com" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label fw-bold">Nome do Pai*</label>
                                        <input type="text" name="nome_pai" class="form-control" placeholder="Patricio Domingos Guedes" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label fw-bold">Nome da Mãe:*</label>
                                        <input type="text" name="nome_mae" class="form-control" placeholder="Marcelina Americo" required>
                                    </div>
                                </div>
                                <h6 class="bg-secondary form-label fw-bold p-1 text-white text-center">Contactos</h6>
                                <div class="row mb-3">  
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label fw-bold">Correio Electrónico*</label>
                                        <input type="email" name="email" class="form-control" placeholder="joseaugusto@gmail.com" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label fw-bold">Número de Telefone*</label>
                                        <input type="text" name="telefone" class="form-control" placeholder="Função do funcionário" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" name="add-estudante" class="btn btn-sm btn-success"> Cadastrar</button>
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
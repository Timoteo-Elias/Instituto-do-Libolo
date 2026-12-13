<?php   
    require_once __DIR__ . '/../../../Config/config.php';
    use Model\Pagamento;

    class PagamentoDao{
        public static function getCod() : string
        {
            try {

                $sql = "SELECT MAX(id_pagamento) as max_id FROM pagamento";
                $stmt = Connect::getConn()->query($sql);
                $stmt->execute();
                $res = $stmt->fetch(PDO::FETCH_ASSOC);

                $next = ($res['max_id'] ?? 0) + 1;
                return 'Rec-N-' . str_pad($next, 4, '0', STR_PAD_LEFT);
            } catch (PDOException $e){
                return 'Rec-N-' . '0001';
            }
        }

        public function read(){
            $sql = "SELECT * FROM pagamento";
            $res = Connect::getConn()->query($sql);
            $pagamento = $res->rowCount() > 0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $pagamento; 
        }


        public function getEstudante($pesquisa = ''){
            $conn = Connect::getConn();
            $sql = "SELECT e.id_estudante, e.nome AS estudante, e.processo as cod, m.id_matricula, m.estado, l.ano, l.estado AS ano_ativo
                    FROM estudante e INNER JOIN matricula m ON e.id_estudante = m.id_estudante
                    INNER JOIN lectivo l ON m.id_lectivo = l.id_lectivo WHERE l.estado = 'Ativo'
                    AND (e.nome LIKE :nome OR e.processo = :processo)";

            $stmt = $conn->prepare($sql);
            $pesquisa = trim($pesquisa);
            $stmt->execute([
                ':nome' => '%' . $pesquisa . '%',
                ':processo' => $pesquisa
            ]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

    }
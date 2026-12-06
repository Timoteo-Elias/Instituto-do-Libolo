<?php
    require_once __DIR__ . '/../../../Config/config.php';
    use Model\Matricula;

    class MatriculaDao{

        public function create(Matricula $matricula){
            try {
                $sql = "INSERT INTO matricula (id_estudante, id_curso, id_turma, tipo, nivel, id_lectivo, estado) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $res = Connect::getConn()->prepare($sql);
                return $res->execute([
                    $matricula->getEstudante(),
                    $matricula->getCurso(),
                    $matricula->getTurma(),
                    $matricula->getTipo(),
                    $matricula->getNivel(),
                    $matricula->getLectivo(),
                    $matricula->getEstado()
                ]);
            } catch (PDOException $e) {
                // PARAR A EXECUÇÃO E MOSTRAR O ERRO REAL NA TELA
                echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; font-family: monospace;'>";
                echo "<h3>Erro ao Inserir no MySQL:</h3>";
                echo "<p>" . $e->getMessage() . "</p>";
                echo "</div>";
                exit();
            }

        }

        public function read(){
            $sql = "SELECT e.nome as estudante, c.nome as curso, t.nome as turma, m.tipo, m.nivel, m.estado AS estado_matricula, l.ano as ano_lectivo, l.estado AS estado_lectivo
            FROM matricula m INNER JOIN estudante e ON m.id_estudante = e.id_estudante
            INNER JOIN curso c ON m.id_curso = c.id_curso
            INNER JOIN turma t ON m.id_turma = t.id_turma
            INNER JOIN lectivo l ON m.id_lectivo = l.id_lectivo WHERE l.estado = 'Ativo' ORDER BY e.nome";

            $res = Connect::getConn()->query($sql);
            $matricula = $res->rowCount()>0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $matricula;
        }

        public function getEstudante(){
            $sql = "SELECT * FROM estudante";
            $res = Connect::getConn()->query($sql);
            $estudantes = $res->rowCount() > 0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $estudantes;
        }
        public function getCurso(){
            $sql = "SELECT * FROM curso";
            $res = Connect::getConn()->query($sql);
            $cursos = $res->rowCount() > 0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $cursos;
        }
        public function getTurma(){
            $sql = "SELECT * FROM turma ORDER BY id_turma ASC";
            $res = Connect::getConn()->query($sql);
            $turmas = $res->rowCount() > 0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $turmas;
        }
        public function getLectivo(){
            $sql = "SELECT * FROM lectivo ";
            $res = Connect::getConn()->query($sql);
            $lectivos = $res->rowCount() > 0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $lectivos;
        }
    }
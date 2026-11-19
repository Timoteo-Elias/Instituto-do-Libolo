<?php
    require_once __DIR__ . '/../../../Config/config.php';
    use Model\Matricula;

    class MatriculaDao{

        public function read(){
            $sql = "SELECT e.nome as estudante, c.nome as curso, t.nome as turma, m.tipo, m.nivel, m.estado, l.ano as ano_lectivo, l.estado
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
            $sql = "SELECT * FROM turma";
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
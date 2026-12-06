<?php
    namespace Model;

    class Matricula{
        private int $id_matricula;
        private int $id_estudante;
        private int $id_curso;
        private int $id_turma;
        private string $tipo;
        private string $nivel;
        private int $id_lectivo;
        private string $estado;

        public function getMatricula():int
        {
            return $this->id_matricula;
        }

        public function setMatricula(int $id_matricula):void
        {
            $this->id_matricula = $id_matricula;
        }
        public function getEstudante():int
        {
            return $this->id_estudante;
        }

        public function setEstudante(int $id_estudante):void
        {
            $this->id_estudante = $id_estudante;
        }
        public function getCurso():int
        {
            return $this->id_curso;
        }

        public function setCurso(int $id_curso):void
        {
            $this->id_curso = $id_curso;
        }
        public function getTurma():int
        {
            return $this->id_turma;
        }

        public function setTurma(int $id_turma):void
        {
            $this->id_turma = $id_turma;
        }
        public function getTipo(): string
        {
            return $this->tipo;
        }

        public function setTipo(string $tipo):void
        {
            $this->tipo = $tipo;
        }
        public function getNivel():string
        {
            return $this->nivel;
        }

        public function setNivel(string $nivel):void
        {
            $this->nivel = $nivel;
        }
        public function getLectivo():int
        {
            return $this->id_lectivo;
        }

        public function setLectivo(int $id_lectivo):void
        {
            $this->id_lectivo = $id_lectivo;
        }
        public function getEstado():string
        {
            return $this->estado;
        }

        public function setEstado(string $estado):void
        {
            $this->estado = $estado;
        }
    }
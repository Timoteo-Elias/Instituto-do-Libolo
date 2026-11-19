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

        public function getId_matricula():int
        {
            return $this->id_matricula;
        }

        public function setId_matricula(int $id_matricula):void
        {
            $this->id_matricula = $id_matricula;
        }
        public function getId_estudante():int
        {
            return $this->id_estudante;
        }

        public function setId_estudante(int $id_estudante):void
        {
            $this->id_estudante = $id_estudante;
        }
        public function getId_curso():int
        {
            return $this->id_curso;
        }

        public function setId_curso(int $id_curso):void
        {
            $this->id_curso = $id_curso;
        }
        public function getId_turma():int
        {
            return $this->id_turma;
        }

        public function setId_turma(int $id_turma):void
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
        public function getId_lectivo():int
        {
            return $this->id_lectivo;
        }

        public function setId_lectivo(int $id_lectivo):void
        {
            $this->id_lectivo = $id_lectivo;
        }
        public function getEstado():int
        {
            return $this->estado;
        }

        public function setEstado(string $estado):void
        {
            $this->estado = $estado;
        }
    }
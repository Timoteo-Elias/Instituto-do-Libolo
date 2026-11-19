<?php
    namespace Model;

    class Estudante
    {
        private int $id;
        private string $processo;
        private string $nome;
        private string $bi;
        private string $genero;
        private string $data_nascimento;
        private string $nome_pai;
        private string $nome_mae;
        private string $email;
        private string $telefone;

        public function getId(): int{
            return $this->id;
        }

        public function getProcesso(): string
        {
            return $this->processo;
        }

        public function getNome(): string
        {
            return $this->nome;
        }

        public function getBi(): string{
            return $this->bi;
        }

        public function getGenero(): string{
            return $this->genero;
        }

        public function getData_nascimento(): string{
            return $this->data_nascimento;
        }

        public function getNome_pai(): string{
            return $this->nome_pai;
        }
        public function getNome_mae(): string{
            return $this->nome_mae;
        }

        public function getEmail(): string{
            return $this->email;
        }

        public function getTelefone(): string{
            return $this->telefone;
        }
       
        public function setProcesso(string $processo): void{
            $this->processo = $processo;
        }
        public function setNome(string $nome): void{
            $this->nome = $nome;
        }
        public function setBi(string $bi): void{
            $this->bi = $bi;
        }
        public function setGenero(string $genero): void{
            $this->genero = $genero;
        }
        public function setData_nascimento(string $data_nascimento): void{
            $this->data_nascimento = $data_nascimento;
        }
        public function setNome_pai(string $nome_pai): void{
            $this->nome_pai = $nome_pai;
        }
        public function setNome_mae(string $nome_mae): void{
            $this->nome_mae = $nome_mae;
        }
        public function setEmail(string $email): void{
            $this->email = $email;
        }
        public function setTelefone(string $telefone): void{
            $this->telefone = $telefone;
        }
    }
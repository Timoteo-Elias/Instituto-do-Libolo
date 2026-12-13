<?php
    //use Model\DAO;
    require_once __DIR__.'/../Model/DAO/EstudanteDAO.php';

    use Model\Estudante;

    class EstudanteController {
        private EstudanteDao $estudanteDao;

        // O construtor agora RECEBE a dependência do UsuarioDao
        public function __construct(EstudanteDao $estudanteDao) {
            $this->estudanteDao = $estudanteDao;
        }

        public function index() {
            return $this->estudanteDao->read();
        }

        public function insert(string $processo, string $nome, string $bi, string $genero, string $data_nascimento, string $nome_pai, string $nome_mae, string $email, string $telefone){
            try{
                $estudante = new Estudante();
                $estudante->setProcesso($processo);
                $estudante->setNome($nome);
                $estudante->setBi($bi);
                $estudante->setGenero($genero);
                $estudante->setData_nascimento($data_nascimento);
                $estudante->setNome_pai($nome_pai);
                $estudante->setNome_mae($nome_mae);
                $estudante->setEmail($email);
                $estudante->setTelefone($telefone);

                return $this->estudanteDao->create($estudante);
            }
            catch (\Exception $e){

            }
        }

        public function getUser() {
            return $this->estudanteDao->getuser();
        }

        public function getAluno($pesquisar = '') {
            return $this->estudanteDao->getaluno($pesquisar);
        }

    }
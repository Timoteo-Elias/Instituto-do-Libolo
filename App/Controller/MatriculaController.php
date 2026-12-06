<?php
    //use Model\DAO;
    require_once __DIR__.'/../Model/DAO/MatriculaDAO.php';

    use Model\Matricula;

    class MatriculaController {
        private MatriculaDao $matriculaDao;

        // O construtor agora RECEBE a dependência do UsuarioDao
        public function __construct(MatriculaDao $matriculaDao) {
            $this->matriculaDao = $matriculaDao;
        }

        public function insert(int $estudante, int $curso, string $turma, string $tipo, string $nivel, int $lectivo, string $estado = 'Pendente') {

            try {
                $matricula = new Matricula();
                $matricula->setEstudante($estudante);
                $matricula->setCurso($curso);
                $matricula->setTurma($turma);
                $matricula->setTipo($tipo);
                $matricula->setNivel($nivel);
                $matricula->setLectivo($lectivo);
                $matricula->setEstado($estado);

            } catch (Exception $e) {
                $_SESSION['erro'] = "Erro ao cadastrar matricula: " . htmlspecialchars($e->getMessage());
                return false;
            }
            return $this->matriculaDao->create($matricula);
        }

        public function index() {
            return $this->matriculaDao->read();
        }
        public function getEstudante() {
            return $this->matriculaDao->getEstudante();
        }
        public function getCurso() {
            return $this->matriculaDao->getCurso();
        }
        public function getTurma() {
            return $this->matriculaDao->getTurma();
        }
        public function getLectivo() {
            return $this->matriculaDao->getLectivo();
        }
        
    }
    
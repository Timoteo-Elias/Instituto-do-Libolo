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
    
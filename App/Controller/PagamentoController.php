<?php
    require_once __DIR__.'/../Model/DAO/PagamentoDao.php';
    use Model\Pagamento;

    class PagamentoController{
        private PagamentoDao $pagamentoDao;
        
        public function __construct(PagamentoDao $pagamentoDao){
            $this->pagamentoDao = $pagamentoDao;
        }

        public function index(){
            return $this->pagamentoDao->read();
        }
        public function getEstudante($pesquisa = ''){
            return $this->pagamentoDao->getEstudante($pesquisa);
        }

    }
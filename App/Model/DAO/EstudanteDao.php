<?php
    require_once __DIR__ . '/../../../Config/config.php';
    use Model\Estudante;

    class EstudanteDao{

        public function create(Estudante $es){
            try{
                    $sql= "INSERT INTO estudante(processo, nome, bi, genero, data_nascimento, nome_pai, nome_mae, email, telefone) 
                    VALUES(?,?,?,?,?,?,?,?,?)";
                    $res = Connect::getConn()->prepare($sql);

                    return $res->execute([
                        $es->getProcesso(),
                        $es->getNome(),
                        $es->getBi(),
                        $es->getGenero(),
                        $es->getData_nascimento(),
                        $es->getNome_pai(),
                        $es->getNome_mae(),
                        $es->getEmail(),
                        $es->getTelefone()
                    ]);
            }
            catch(PDOException $e){

            }
        }

        public function read(){
            $sql = "SELECT *, TIMESTAMPDIFF(YEAR, data_nascimento, NOW()) AS idade FROM estudante";
            $res = Connect::getConn()->query($sql);
            $estudantes = $res->rowCount()>0 ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
            return $estudantes;
        }
        public static function getCod() : string
        {
            try {

                $sql = "SELECT MAX(id_curso) as max_id FROM estudante";
                $stmt = Connect::getConn()->query($sql);
                $stmt->execute();
                $res = $stmt->fetch(PDO::FETCH_ASSOC);

                $next = ($res['max_id'] ?? 0) + 1;
                return str_pad($next, 5, '0', STR_PAD_LEFT);
            } catch (PDOException $e){
                return '00001';
            }
        }

        
    }
<?php
class Database {
    private $host = "localhost";
    private $usuario = 'root';
    private $senha = '';
    private $banco = 'plataforma';
    private $porta = 3306;
    private $dbh;
    private $stmt;
    public function __construct() {
        //fonte de dadors ou dns contem as informações necessarias para 
        //conectar ao banco de dados.
        $dns = 'mysql:host='.$this->host.';port='.$this->porta.';dbname='.$this->banco;
        $opcoes = [
        //armazena em cache a conexão para ser reutilizada, evita sobrecarga de uma nova conexao, resultando em um 
        //aplicativo mais rapido.
        PDO::ATTR_PERSISTENT => true,
        //lança um PDOException se ocorrer um erro
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ];
        try {
            $this->dbh = new PDO($dns, $this->usuario, $this->senha, $opcoes);
            //echo "Conexão bem-sucedida!";
        } catch (PDOException $e) {
            echo "Erro na conexão: " . $e->getMessage() . "<br/>";
            die();
        }

        //prepara o statement com a query
       

        
    }//fim do construtor
public function query($sql) {
       $this->stmt = $this->dbh->prepare($sql);
       }

       public function bind($parametro, $valor, $tipo = null) {
        if(is_null($tipo)):
            switch (true):
                case is_int($valor):
                    $tipo = PDO::PARAM_INT;
                    break;
                case is_bool($valor):
                    $tipo = PDO::PARAM_BOOL;
                    break;
                case is_null($valor):
                    $tipo = PDO::PARAM_NULL;
                    break;
                default:
                    $tipo = PDO::PARAM_STR;
                    break;
                    endswitch;
                endif; 
                $this->stmt->bindValue($parametro, $valor, $tipo);

            }
            public function execute() {
                return $this->stmt->execute();
            }
            public function resultado() {
                $this->execute();
                return $this->stmt->fetch(PDO::FETCH_OBJ);
            }
            public function resultados() {
                $this->execute();
                return $this->stmt->fetchAll(PDO::FETCH_OBJ);
        }
    }
    
    
//fim da classe Database 
<?php
define('HOST', '127.0.0.1');
define('DATABASENAME', 'greenmatch');
define('USER', 'root');
define('PASSWORD', '');

class Connect{
    protected $connection;

    function __construct()
    {
        $this->connectDataBase();
    }

    function connectDataBase()
    {
        try{
            $this->connection = new PDO(
                'mysql:host=' . HOST . ';dbname=' . DATABASENAME . ';charset=utf8mb4',
                USER,
                PASSWORD
            );
        }
        catch(PDOException $e){
            echo "Erro de conexao com o banco de dados: " . $e->getMessage();
            die();
        }
    }
}
?>
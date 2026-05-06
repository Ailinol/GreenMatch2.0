<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    require_once __DIR__ . '/../model/clientModel.php';

    class clientController
    {
        private $model; 

        function __construct()
        {
            $this->model = new ClientModel();
        }

        public function salvar()
        {
            $dados = json_decode(file_get_contents("php://input"), true);

            if(!$dados){
                echo json_encode([
                    "status" => false,
                    "mensagem" => "Nenhum dado recebido."
                ]);

                return;
            }

            $resultado = $this->model->registarCliente($dados);

            if ($resultado) {
                echo json_encode([
                    "status" => true,
                    "mensagem" => "CLiente registado com sucesso!"
                ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "mensagem" => "Erro ao registar Cliente."
                ]);
            }
        }
    }

    $controller = new clientController();

    if(isset($_GET['action'])) {
        if($_GET['action'] == 'salvar') {
            $controller->salvar();
        }
    } else {
        echo json_encode([
            "status" => false,
            "mensagem" => "Action nao enviada"
        ]);
    }
?>
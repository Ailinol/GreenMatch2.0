<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

require_once __DIR__ . '/../model/farmerModel.php';

class FarmerController
{
    private $model;

    function __construct()
    {
        $this->model = new FarmerModel();
    }

    public function salvar()
    {
        $dados = json_decode(file_get_contents("php://input"), true);

        if (!$dados) {
            echo json_encode([
                "status" => false,
                "mensagem" => "Nenhum dado recebido."
            ]);
            return;
        }

        $resultado = $this->model->registarAgricultor($dados);

        if ($resultado) {
            echo json_encode([
                "status" => true,
                "mensagem" => "Agricultor registado com sucesso!"
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "mensagem" => "Erro ao registar agricultor."
            ]);
        }
    }
}

$controller = new FarmerController();

if (isset($_GET['action'])) {

    if ($_GET['action'] == 'salvar') {
        $controller->salvar();
    }

} else {
    echo json_encode([
        "status" => false,
        "mensagem" => "Action não enviada"
    ]);
}
?>
<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

require_once __DIR__ . '/../model/productModel.php';

class ProductController
{
    private ProductModel $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function criarProduto(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responder(405, [
                'sucesso' => false,
                'mensagem' => 'Método não permitido.'
            ]);
            return;
        }

        $body = json_decode(file_get_contents('php://input'), true);

        if (!$body) {
            $this->responder(400, [
                'sucesso' => false,
                'mensagem' => 'JSON inválido ou vazio.'
            ]);
            return;
        }

        $erros = [];

        if (empty($body['agricultor_id']))
            $erros[] = 'agricultor_id é obrigatório.';

        if (empty($body['categoria_id']))
            $erros[] = 'categoria_id é obrigatório.';

        if (empty($body['nome']))
            $erros[] = 'nome é obrigatório.';

        if (!isset($body['preco']) || $body['preco'] < 0)
            $erros[] = 'preço inválido.';

        if (!isset($body['quantidade_disponivel']) || $body['quantidade_disponivel'] < 0)
            $erros[] = 'quantidade inválida.';

        if (!empty($erros)) {
            $this->responder(422, [
                'sucesso' => false,
                'erros' => $erros
            ]);
            return;
        }

        $resultado = $this->model->criarProduto($body);

        if ($resultado['sucesso']) {
            $this->responder(201, $resultado);
        } else {
            $this->responder(500, $resultado);
        }
    }

    private function responder(int $status, array $dados): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function listar(): void
    {
        $resultado = $this->model->listarProdutos();

        if(isset($resultado['sucesso']) && !$resultado['sucesso']) {
            $this->responder(500, $resultado);
            return;
        }

        $this->responder(200, $resultado);
    }

    public function buscarPorId(int $id): void
    {
        $resultado = $this->model->listarPorId($id);

        if(!$resultado){
            $this->responder(404, [
                'sucesso' => false,
                'mensagem' => 'Produto nao encontrado.'
            ]);
            return;
        }

        $this->responder(200, $resultado);
    }

    public function atualizar(int $id): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->responder(405, ['sucesso' => false, 'mensagem' => 'Metodo nao permitido.']);
            return;
        }

        $body = json_decode(file_get_contents('php://input'), true);

        if(!$body){
            $this->responder(400, ['sucesso' =>false, 'mensagem' => 'JSON invalido.']);
            return;
        }

        $erros = [];

        if (empty($body['agricultor_id']))
            $erros[] = 'agricultor_id é obrigatório.';

        if (empty($body['categoria_id']))
            $erros[] = 'categoria_id é obrigatório.';

        if (empty($body['nome']))
            $erros[] = 'nome é obrigatório.';

        if (!isset($body['preco']) || $body['preco'] < 0)
            $erros[] = 'preço inválido.';

        if (!isset($body['quantidade_disponivel']) || $body['quantidade_disponivel'] < 0)
            $erros[] = 'quantidade inválida.';

        if (!empty($erros)) {
            $this->responder(422, [
                'sucesso' => false,
                'erros' => $erros
            ]);
            return;
        }


        $resultado = $this->model->actualizarProduto($id, $body);
        if($resultado['sucesso']){
            $this->responder(200, $resultado);
        } else {
            $this->responder(500, $resultado);
        }
    }

    public function deletar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->responder(405, ['sucesso' => false, 'mensagem' => 'Método não permitido.']);
            return;
        }

        $resultado = $this->model->deletarProduto($id);

        if ($resultado['sucesso']) {
            $this->responder(200, $resultado);
        } else {
            $this->responder(500, $resultado);
        }
    }
}

/* ===========================
   ROTAS (fora da classe)
=========================== */

$controller = new ProductController();

if (isset($_GET['action'])) {

    switch ($_GET['action']) {

        case 'criar':
            $controller->criarProduto();
            break;

        case 'listar':
            $controller->listar();
            break;

        case 'buscar':
            if (!isset($_GET['id'])) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'ID obrigatório']);
                break;
            }
            $controller->buscarPorId((int)$_GET['id']);
            break;

        case 'atualizar':
            if (!isset($_GET['id'])) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'ID obrigatório']);
                break;
            }
            $controller->atualizar((int)$_GET['id']);
            break;

        case 'deletar':
            if (!isset($_GET['id'])) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'ID obrigatório']);
                break;
            }
            $controller->deletar((int)$_GET['id']);
            break;

        default:
            http_response_code(404);
            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Action inválida."
            ]);
    }

} else {
    http_response_code(400);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Action não enviada."
    ]);
}
?>
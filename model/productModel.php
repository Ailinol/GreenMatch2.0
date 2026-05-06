<?php

require_once __DIR__ . '/../configuration/connect.php'; // __DIR__ em maiúsculas

class ProductModel extends Connect
{
    public function __construct()
    {
        parent::__construct();
    }

    public function criarProduto(array $dados): array
    {
        try {
            $this->connection->beginTransaction();

            // 1. Verificar se o agricultor existe e está activo
            $stmtCheck = $this->connection->prepare(
                "SELECT ag.id 
                 FROM   agricultores ag
                 JOIN   utilizadores u ON u.id = ag.utilizador_id
                 WHERE  ag.id = :agricultor_id
                   AND  u.ativo = 1"
            );
            $stmtCheck->execute([':agricultor_id' => $dados['agricultor_id']]);

            if (!$stmtCheck->fetch()) {
                return ['sucesso' => false, 'mensagem' => 'Agricultor não encontrado.'];
            }

            // 2. Inserir o produto
            $sql = "INSERT INTO produtos
                        (agricultor_id, categoria_id, nome, descricao,
                         preco, quantidade_disponivel, unidade, organico)
                    VALUES
                        (:agricultor_id, :categoria_id, :nome, :descricao,
                         :preco, :quantidade, :unidade, :organico)";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                ':agricultor_id' => (int)    $dados['agricultor_id'],
                ':categoria_id'  => (int)    $dados['categoria_id'],
                ':nome'          =>  trim(   $dados['nome']),
                ':descricao'     => !empty(  $dados['descricao'])  ? trim($dados['descricao']) : null,
                ':preco'         => (float)  $dados['preco'],
                ':quantidade'    => (float)  $dados['quantidade_disponivel'],
                ':unidade'       =>  trim(   $dados['unidade'] ?? 'kg'),
                ':organico'      => !empty(  $dados['organico']) ? 1 : 0,
            ]);

            $produto_id = (int) $this->connection->lastInsertId();

            // 3. Inserir imagem (se enviada)
            if (!empty($dados['imagem_url'])) {
                $sqlImg = "INSERT INTO produto_imagens
                               (produto_id, url, principal)
                           VALUES
                               (:produto_id, :url, 1)";

                $stmtImg = $this->connection->prepare($sqlImg);
                $stmtImg->execute([
                    ':produto_id' => $produto_id,
                    ':url'        => trim($dados['imagem_url']),
                ]);
            }

            $this->connection->commit();
            return ['sucesso' => true, 'produto_id' => $produto_id];

        } catch (PDOException $e) {
            $this->connection->rollBack();
            return ['sucesso' => false, 'mensagem' => $e->getMessage()];
        }
    }

    public function listarProdutos() : array
    {
       try{
            $sql = "SELECT * FROM produtos";
            $stmt = $this->connection->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
       }catch(PDOException $e)
       {
            return[
                'sucesso' => false,
                'mensagem' => $e->getMessage()
            ];
       } 
    }

    public function listarPorId(int $id): array 
    {
        try{
            $sql = "SELECT * FROM produtos WHERE id = :id";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([':id'=>$id]);

            $produto = $stmt->fetch(PDO::FETCH_ASSOC);
            return $produto ?: null;
        }catch(PDOException $e) 
        {
            return[
                'sucesso' => false,
                'mensagem'=> $e->getMessage()
            ];
        }
    }


    public function listarPorNome(string $nome) : array
    {
        try{
            $sql = "SELECT * FROM produtos WHERE nome LIKE :nome";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([':nome'=>"%$nome%"]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }catch(PDOException $e){
            return[];
        }
    }

    public function filtrarPorCategoria(int $categoria_id): array
    {
        try {
            $sql = "SELECT * FROM produtos WHERE categoria_id = :categoria_id";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([':categoria_id' => $categoria_id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return [];
        }
    }

    public function filtrarPorPreco(float $min, float $max): array
    {
        try {
            $sql = "SELECT * FROM produtos 
                    WHERE preco BETWEEN :min AND :max";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                ':min' => $min,
                ':max' => $max
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return [];
        }
    }

    public function filtrarPorLocalizacao(string $local): array
    {
        try {
            $sql = "SELECT p.*
                    FROM produtos p
                    JOIN agricultores a ON p.agricultor_id = a.id
                    WHERE a.localizacao LIKE :local";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute([':local' => "%$local%"]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return [];
        }
    }

    public function filtrarDisponiveis(): array
    {
        try {
            $sql = "SELECT * FROM produtos 
                    WHERE quantidade_disponivel > 0";

            $stmt = $this->connection->query($sql);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return [];
        }
    }

    public function actualizarProduto(int $id, array $dados): array
    {
        try{
            $sql = "UPDATE produtos SET
                        categoria_id = :categoria_id,
                        nome = :nome,
                        descricao = :descricao,
                        preco = :preco,
                        quantidade_disponivel = :quantidade,
                        unidade = :unidade,
                        organico = :organico
                    WHERE id = :id";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':categoria_id' => (int)$dados['categoria_id'],
                ':nome' => trim($dados['nome']),
                ':descricao' => $dados['descricao'] ?? null,
                ':preco' => (float)$dados['preco'],
                ':quantidade' => (float)$dados['quantidade_disponivel'],
                ':unidade' => $dados['unidade'],
                ':organico' => !empty($dados['organico']) ? 1 : 0,
            ]);

            return ['sucesso' => true];
        } catch(PDOException $e) {
            return['sucesso' => false, 'mensagem' => $e->getMessage()];
        }
    }

    public function deletarProduto(int $id): array
    {
        try{
            $sql = "DELETE FROM produtos WHERE id = :id";
            $stmt = $this->connection->prepare($sql);
            $stmt->execte([':id' => $id]);

            return['sucesso'=> true];

        }catch(PDOException $e)
        {
            return['sucesso' => false, 'mensagem' => $e->getMessage()];
        }
    }
}
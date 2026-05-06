<?php
    require_once __DIR__ . '/../configuration/connect.php';

    class ClientModel extends Connect
    {
        public function __construct()
        {
            parent::__construct();
        }

        public function registarCliente(array $dados) : array
        {
            try{
                $this->connection->beginTransaction();

                $sqlUser = "INSERT INTO utilizadores
                                (nome, email, senha_hash, contacto, tipo_perfil)
                            VALUES
                                (:nome, :email, :senha_hash, :contacto, 'cliente')";
                $stmtUser = $this->connection->prepare($sqlUser);
                $stmtUser->execute([
                    ':nome' => trim($dados['nome']),
                    ':email' => strtolower(trim($dados['email'])),
                    ':senha_hash' => password_hash($dados['senha'], PASSWORD_BCRYPT),
                    ':contacto' => trim($dados['contacto']),
                ]);

                $utilizador_id = (int) $this->connection->lastInsertId();

                $sqlCli = "INSERT INTO clientes
                                (utilizador_id, distrito_id, bairro_id)
                           VALUES(:utilizador_id, :distrito_id, :bairro_id)";
                $stmtCli = $this->connection->prepare($sqlCli);
                $stmtCli->execute([
                    ':utilizador_id' => $utilizador_id,
                    ':distrito_id'   => (int) $dados['distrito_id'],
                    ':bairro_id'     => !empty($dados['bairro_id']) ? (int) $dados['bairro_id'] : null,
                ]);

                if (!empty($dados['latitude']) && !empty($dados['longitude'])) {
                    $sqlLoc = "INSERT INTO localizacoes
                                (utilizador_id, label, latitude, longitude, principal, fonte)
                            VALUES
                                (:utilizador_id, 'Machamba', :latitude, :longitude, 1, 'manual')";

                    $stmtLoc = $this->connection->prepare($sqlLoc);
                    $stmtLoc->execute([
                        ':utilizador_id' => $utilizador_id,
                        ':latitude'      => $dados['latitude'],
                        ':longitude'     => $dados['longitude'],
                    ]);
                }

                $this->connection->commit();
                return['sucesso' => true, 'utilizador_id' => $utilizador_id];

            }catch(PDOException $e) {
                $this->connection->rollBack();
                return ['sucesso' => false, 'mensagem' => $e->getMessage()]; 
            }
        }
    }
?>
<?php

require_once "config/Database.php";

class PedidoDAO {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    
public function buscarPorId($id) {

    $sql = "SELECT * FROM pedidos WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$id]);

    $dados = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($dados) {

        return new Pedido($dados['id']);
    }

    return null;
}

public function buscarProdutosPorPedido($pedidoId) {

    $sql = "SELECT produto_id FROM pedido_produtos WHERE pedido_id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$pedidoId]);

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

public function atualizarProdutos($pedidoId, $produtos) {

    // Remove os antigos
    $sql = "DELETE FROM pedido_produtos WHERE pedido_id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$pedidoId]);

    // Insere os novos
    foreach ($produtos as $produtoId) {

        $sql = "INSERT INTO pedido_produtos (pedido_id, produto_id)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$pedidoId, $produtoId]);
    }
}

public function excluir($id) {

    // 1. Remove os produtos do pedido
    $sql = "DELETE FROM pedido_produtos WHERE pedido_id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$id]);

    // 2. Remove o pedido
    $sql = "DELETE FROM pedidos WHERE id = ?";
    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([$id]);
}
    


    public function listarComProdutos() {

        $sql = "SELECT 
            p.id as pedido_id,
            pr.nome as produto_nome,
            pr.preco,
            SUM(pr.preco) OVER (PARTITION BY p.id) as total
        FROM pedidos p
        JOIN pedido_produtos pp ON pp.pedido_id = p.id
        JOIN produtos pr ON pr.id = pp.produto_id
        ORDER BY p.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    public function inserir(Pedido $pedido) {

    try {
        $this->conn->beginTransaction();

        // cria pedido
        $sql = "INSERT INTO pedidos () VALUES ()";
        $this->conn->prepare($sql)->execute();

        $pedidoId = $this->conn->lastInsertId();

        // produtos
        foreach ($pedido->getProdutos() as $produto) {

            $sql = "INSERT INTO pedido_produtos (pedido_id, produto_id)
                    VALUES (?, ?)";

            $this->conn->prepare($sql)
                       ->execute([$pedidoId, $produto->getId()]);
        }

        $this->conn->commit();
        return true;

    } catch (Exception $e) {
        $this->conn->rollBack();
        return false;
    }
}

}
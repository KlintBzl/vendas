<?php 

class Pedido {
    private $id;
    private $produtos = [];

    public function __construct($id) {
        $this->id = $id;
    }

    public function adicionarProduto(Produto $produto) {
        $this->produtos[] = $produto;
    }

    public function calcularTotal() {
        $total = 0;
        foreach ($this->produtos as $produto) {
            $total += $produto->getPreco();
        }
        return $total;
    }

    public function exibirResumo() {
        echo "Produtos:<br>";
        foreach ($this->produtos as $produto) {
            echo "- " . $produto->getNome() . " | R$ " . $produto->getPreco() . "<br>";
        }

        echo "<br>Total: R$ " . $this->calcularTotal();
    }

    // GETTERS E SETTERS

    public function getId() {
        return $this->id;
    }


    public function getProdutos() {
        return $this->produtos;
    }

    public function setProdutos($produtos) {
        $this->produtos = $produtos;
    }
}

?>
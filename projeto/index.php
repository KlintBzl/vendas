<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Seu Sistema</title>

    <link rel="stylesheet" href="./style.css">
    <link rel="icon" href="./assets/fotinha.png">
</head>
<body>
<?php 

require_once "dao/pedidoDAO.php";
require_once "dao/produtoDAO.php";
require_once "classes/pedido.php";
require_once "classes/produto.php";
 ?>





<div class="container">
<div class="card">
    <?php

// Cria objeto DAO
$produtoDAO = new ProdutoDAO();

if(isset($_POST['salvarPro'])) {

    $nome = $_POST['nomePro'];
    $preco = $_POST['precoPro'];

    $produto = new Produto(null, $nome, $preco);

    if($produtoDAO->inserir($produto)) {
        echo "Produto cadastrado com sucesso!<br>";
    } else {
        echo "Erro ao cadastrar!<br>";
    }
}
?>

<h2>Cadastro de Produtos</h2>

<form method="POST">

    Nome: <br>
    <input type="text" name="nomePro" required><br><br>

    Preço: <br>
    <input 
    type="text" 
    name="precoPro" 
    inputmode="decimal" 
    pattern="^\d+([.,]\d{1,2})?$"
    placeholder="Ex: 10,50"
    required><br><br>

    <button type="submit" name="salvarPro">Salvar</button>

</form>

<?php 
$produtosp = $produtoDAO->listar();
?>

<h2>Produtos Cadastrados</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Ações</th>
    </tr>
    
    <?php foreach ($produtosp as $produto): ?>
        <tr>
            <td><?= $produto['id']; ?></td>
            <td><?= $produto['nome']; ?></td>
            <td><?= $produto['preco']; ?></td>
            <td>
                <a class="editar" href="editar_produto.php?id=<?= $produto['id']; ?>">Editar</a> <br> | <br>
                <a class="excluir" href="excluir_produto.php?id=<?= $produto['id']; ?>">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>










<div class="card">
    <?php 

$pedidoDAO = new PedidoDAO();
$produtos = $produtoDAO->listarN();

if(isset($_POST['salvarPed'])) {

    $produtosSelecionados = $_POST['produtos'] ?? [];


    $pedido = new Pedido(null);


    foreach($produtosSelecionados as $idProduto) {
        $produto = $produtoDAO->buscarPorId($idProduto);

        if($produto) {
            $pedido->adicionarProduto($produto);
        }
    }

    // valida se escolheu produto
    if(empty($pedido->getProdutos())) {
        echo "Selecione pelo menos um produto!<br>";
        exit;
    }

    // salva
    if($pedidoDAO->inserir($pedido)) {
        echo "Pedido cadastrado com sucesso!<br>";
    } else {
        echo "Erro ao cadastrar!<br>";
    }
}
?>

<h2>Cadastro de Pedidos</h2>

<form method="POST">

    Produtos: <br>

    <?php foreach($produtos as $p): ?>
    <label class="item-produto">
        <span>
            <?= $p->getNome() ?> 
            (R$ <?= number_format($p->getPreco(), 2, ',', '.') ?>)
        </span>
        <input type="checkbox" name="produtos[]" value="<?= $p->getId() ?>">
    </label>
    <?php endforeach; ?>

    <br>

    <button type="submit" name="salvarPed">Salvar</button>

</form>

<?php 
$pedidos = $pedidoDAO->listarComProdutos();
$produtoDAO = new ProdutoDAO();
$listaProdutos = $produtoDAO->listar();
?>

<h2>Pedidos Cadastrados</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID Pedido</th>
        <th>Produto</th>
        <th>Preço</th>
        <th>Total do Pedido</th>
        <th>Total Geral</th>
        <th>Ações</th>
    </tr>

    <?php 
    $totalGeral = 0;

    // calcula total geral
    foreach ($pedidos as $p) {
        $totalGeral += $p['preco'];
    }

    $classeAtual = 'pedido-a';
    $ultimoPedidoId = null;

    for ($i = 0; $i < count($pedidos); $i++): 
        $atual = $pedidos[$i];
        $proximo = $pedidos[$i + 1]['pedido_id'] ?? null;

        $ehUltimaLinha = $atual['pedido_id'] != $proximo;

        // troca cor quando muda o pedido
        if ($ultimoPedidoId !== $atual['pedido_id']) {
            $classeAtual = ($classeAtual === 'pedido-a') ? 'pedido-b' : 'pedido-a';
        }
    ?>
        <tr class="<?= $classeAtual ?>">
            <td><?= $atual['pedido_id']; ?></td>
            <td><?= $atual['produto_nome']; ?></td>
            <td>R$ <?= number_format($atual['preco'], 2, ',', '.'); ?></td>

            <td>
                <?php if ($ehUltimaLinha): ?>
                    <strong>R$ <?= number_format($atual['total'], 2, ',', '.'); ?></strong>
                <?php endif; ?>
            </td>

            <!-- TOTAL GERAL -->
            <?php if ($i == 0): ?>
                <td rowspan="<?= count($pedidos); ?>">
                    <strong>R$ <?= number_format($totalGeral, 2, ',', '.'); ?></strong>
                </td>
            <?php endif; ?>

            <td>
                <a class="editar" href="editar_pedido.php?id=<?= $atual['pedido_id']; ?>">Editar</a> |
                <a class="excluir" href="excluir_pedido.php?id=<?= $atual['pedido_id']; ?>">Excluir</a>
            </td>
        </tr>

    <?php 
        $ultimoPedidoId = $atual['pedido_id'];
    endfor; 
    ?>
</table>
</div>

</div>

</body>
</html>
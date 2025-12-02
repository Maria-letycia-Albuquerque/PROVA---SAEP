<?php
include "conexao.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = "SELECT * FROM produto WHERE id = $id";
    $result = $conn->query($select);
    $produto = $result->fetch_object();
}
?>

<div class="container d-flex justify-content-center mt-4">
    <div class="col-12 col-md-6 bg-white p-4 shadow rounded">
        <h2 class="text-primary fw-bold text-center mb-4">Atualizar Produtos</h2>

        <form action="aluno/atualizar.php" method="get">
            <input type="hidden" name="id" value="<?= $produto->id ?>">

            <input class="form-control mb-3" type="text" required placeholder="Nome do produto"
                value="<?= $produto->nome ?>" name="nome">

            <input class="form-control mb-3" type="number" required placeholder="Insira a quantidade do produto"
                value="<?= $produto->quantidade ?>" name="quantidade">

                <input class="form-control mb-3" type="float" required placeholder="Insira o valor do produto"
                value="<?= $produto->valor ?>" name="valor">

            <button class="btn btn-primary w-100" type="submit">Atualizar</button>
        </form>
    </div>
</div>
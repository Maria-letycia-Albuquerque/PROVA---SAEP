<h1 class="text-center mb-4 fw-bold">Bem-vindo!</h1>

<form action="venda/inserir.php">
  <label for="data">Informe o dia</label>
  <input type="date" name="data" id="">
  <label for="produto_vendido">Qual o produto?</label>
  <select name="produto_vendido" id="">
    <?php

    include('conexao.php');

    $select = "SELECT * FROM produto ORDER BY nome ASC";
    $result = $conn->query($select);

    while ($produto = $result->fetch_object()) {

                echo "<option value = '$produto->nome'>$produto->nome</option>";
  }
    ?>

  </select>
  <label for="operacao">Qual a operacão?</label>
  <select name="operacao" id="">
    <option value="entrada">Entrada</option>
    <option value="saida">Saída</option>
  </select>

  <button type="submit">Cadastrar</button>
</form>

<form class="input-group mb-4 shadow-sm">
  <button class="btn btn-primary" type="submit" id="button-addon1">🔎</button>
  <input name="busca" type="text" required class="form-control"
    placeholder="Buscar"
    value="<?= isset($_GET['busca']) ? $_GET['busca'] : '' ?>">
</form>

<?php if (isset($_GET['busca'])): ?>
  <div class="mb-3 text-end">
    <a href="?pagina=home" class="btn btn-secondary btn-sm">🔄 Limpar busca</a>
  </div>
<?php endif; ?>

<table class="table table-hover table-striped table-bordered shadow-sm rounded">
  <thead class="table-primary">
    <th>Nome</th>
    <th>Valor</th>
    <th>Quantidade</th>
    <th>Situação</th>
  </thead>
  <tbody>
    <?php
    if (isset($_GET['busca'])) {
      $busca = $_GET['busca'];
      include('conexao.php');

      $select = "SELECT * FROM produto WHERE nome LIKE '%$busca%'";
      $result = $conn->query($select);

      if ($result->num_rows > 0) {
        while ($produto = $result->fetch_object()) {
          echo "<tr>
                  <td>$produto->nome</td>
                  <td>$produto->valor</td>
                  <td>$produto->quantidade</td>";

          echo ($produto->quantidade >= 4)
            ? "<td class='text-success fw-bold'>Estoque Alto</td>"
            : "<td class='text-danger fw-bold'>Estoque Baixo</td>";

          echo "</tr>";
        }
      } else {
        echo "
        <tr> 
            <td colspan='3' class='text-center text-secondary'>Nenhum produto encontrado</td>
        </tr>";
      }
    }
    ?>
  </tbody>
</table>
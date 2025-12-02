<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<div class="container d-flex justify-content-center mt-4">
    <div class="col-12 col-md-6 bg-white p-4 shadow rounded">
        <h2 class="text-primary fw-bold text-center mb-4" style="margin-top:20px;">Cadastrar Produto</h2>

        <form action="inserir.php" method="get">
            <h3>Pastel:</h3>
            <select class="form-select" aria-label="Default select example" name="pastel">
                <option value="frango">Frango</option>
                <option value="carne">Carne</option>
                <option value="misto">Misto</option>
                <option value="camarão">Camarão</option>
                <option value="4 queijos">4 Queijos</option>
            </select>

            <br><br>

            <h3>Bedida:</h3>
            <select class="form-select" aria-label="Default select example" name="bebida">
                <option value="coca-cola">Coca-Cola</option>
                <option value="fanta">Fanta</option>
                <option value="pepsi">Pepsi</option>
                <option value="água">Água</option>
            </select>

            <br><br>

            <button class="btn btn-primary w-100" type="submit">Cadastrar</button>
        </form>
    </div>
</div>

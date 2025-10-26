<?php 
    $nome = "WinVolt Tech | Cadastro";
    include_once "container/header.php";
?>

<main class="cont mt-5">
    <h1 class="text-center mb-4">Cadastro de Clientes</h1>

    <form class="p-4 border rounded shadow" method="POST"    action="enviar.php">

    <div class="col-md-5">
        <label for="nome" class="form-label">Nome:</label>
        <input type="nome" class="form-control" id="nome" required>
    </div>
    <div class="col-md-5">
        <label for="cpf" class="form-label">CPF:</label>
        <input type="number" class="form-control" id="cpf" required>
    </div>
    <div class="col-5">
        <label for="fone" class="form-label">Telefone:</label>
        <input type="tel" class="form-control" id="fone" placeholder="Ex: (44) 99999-2222" required>
    </div>
    <div class="col-5">
        <label for="email" class="form-label">Email::</label>
        <input type="email" class="form-control" id="email">
    </div>
    <div class="col-5">
        <label for="cidade" class="form-label">Cidade - UF:</label>
        <input type="text" class="form-control" id="cidade" required>
    </div>
    <div class="col-md-5">
        <label for="endereco" class="form-label">Endereço:</label>
        <input type="text" class="form-control" id="endereco" required>
    </div>
    <div class="col-md-1">
        <label for="numero" class="form-label">Nº:</label>
        <input type="number" class="form-control" id="numero" placeholder="S/N" required>
    </div>
    <div class="col-md-5">
        <label for="obs" class="form-label">Obseração:</label>
        <textarea name="mensagem" class="form-control" rows="5"></textarea>
    </div>
    
    <div class="col-md-1">
    <button type="submit" class="btn btn-primary">Cadastrar</button>
    </div>
        </form>
</main>


<?php
    include_once "container/footer.php";
?>
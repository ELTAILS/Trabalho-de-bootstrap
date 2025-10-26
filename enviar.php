<?php 
    $nome = "WinVolt Tech";
    include_once "container/header.php";
?>

<style>
    h2{
        color: green;
        text-align: center;
        margin-top: 5%;
        padding-bottom: 8%;
    }
</style>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = isset($_POST['nome']) ? $_POST['nome'] : '';
    $cpf = isset($_POST['cpf']) ? $_POST['cpf'] : '';
    $fone = isset($_POST['fone']) ? $_POST['fone'] : '';
    $cidade = isset($_POST['cidade']) ? $_POST['cidade'] : '';
    $endereco = isset($_POST['endereco']) ? $_POST['endereco'] : '';
    $numero = isset($_POST['numero']) ? $_POST['numero'] : '';

    echo "<h2>Cadastro realizado com sucesso!</h2>";
    
} 
?>


<?php
    include_once "container/footer.php";
?>
<?php 

include_once "dados.php";

$busca = $_POST['resultado'];
$erroBusca = false;

foreach($notebooks as $n) {
    if($busca == $n['marca'] || $busca == $n['modelo'] || $busca == $n['nome']) {
        $id = $n['id'];
        header("location: produto.php?id=$id");
        exit;
    }
}

?>

<?php if(!$erroBusca) {?>
    <script>
        function erro() {
            alert("Produto não encontrado!");
            window.location.href = "index.php";
        }
        erro();
    </script>
<?php } ?>
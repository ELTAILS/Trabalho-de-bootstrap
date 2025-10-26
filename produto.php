<?php 
    include_once "dados.php";
    $id = (int)$_GET['id'];
    if(isset($_GET['id']) && isset($notebooks[$_GET['id']])){
        $nome = $notebooks[$id]["marca"] . " " . $notebooks[$id]["modelo"];
    } else {
        $nome = "Erro 404";
    }
    include_once "container/header.php";
?>

<main>
    <?php if(isset($_GET['id']) && isset($notebooks[$_GET['id']])) {?>
        
        <div class="card mb-3 cardProduto" style="margin-top: 4rem;">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/produtos/<?=$notebooks[$id]["imagem"]?>" class="img-fluid rounded-start" alt="<?=$notebooks[$id]["modelo"]?>">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?=$notebooks[$id]["marca"]?> <?=$notebooks[$id]["modelo"]?></h5>
                        <p class="card-text">
                            <strong>Descrição:</strong> <?=$notebooks[$id]['descricao_curta']?>
                        </p>
                        <p class="card-text">
                            <strong>Informações do produto:</strong><br>
                            <strong>Processador:</strong> <?=$notebooks[$id]["processador"]?><br>
                            <strong>Ram:</strong> <?=$notebooks[$id]["memoria_ram"]?><br>
                            <strong>Armazenamento:</strong> <?=$notebooks[$id]["armazenamento"]?><br>
                            <strong>Tela:</strong> <?=$notebooks[$id]["tela"]?><br>
                        </p>
                        <div class="d-grid gap-2 col-6 mx-auto">
                            <button class="btn btn-primary" type="button" id="btnProduto">R$ <?=$notebooks[$id]["preco"]?>.99</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php
    
        } else {
            echo "<h1>Para de mexer onde não deve!</h1>";
        }
    
    ?>
</main>

<script src="js/obrigado.js"></script>

<?php 
    include_once "container/footer.php"
?>
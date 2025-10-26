<?php
    $nome = "WinVolt Tech | Nossos produtos";
    include "container/header.php"; 
    include "dados.php"; 
?>

<main class="container py-4">
    <h1 class="text-center mb-3">Notebooks em Destaque</h1>
    <p class="text-center text-muted mb-5">
        Escolha o notebook ideal para seus estudos, trabalho ou lazer.
    </p>

    <div class="row g-4">
        <?php 
            shuffle($notebooks);
            foreach ($notebooks as $n) { 
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 shadow-sm border-0">
                <img src="img/produtos/<?= $n['imagem'] ?>" 
                     class="card-img-top" 
                     alt="<?= $n['modelo'] ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-1"><?= $n['marca'] ?> <?= $n['modelo'] ?></h5>
                    <p class="text-muted small mb-2"><?= $n['processador'] ?></p>
                    <p class="card-text text-secondary small flex-grow-1">
                        <?= $n['descricao_curta'] ?>
                    </p>
                    <p class="price fw-bold text-success fs-5 mt-2 mb-3">
                        R$ <?= number_format($n['preco'], 2, ',', '.') ?>
                    </p>
                    <a href="produto.php?id=<?= $n['id'] ?>" class="btn btn-primary w-100">
                        Ver Detalhes
                    </a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</main>

<?php include "container/footer.php"; ?>

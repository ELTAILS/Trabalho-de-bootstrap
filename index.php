<?php 
    $nome = "WinVolt Tech | Home";
    include_once "container/header.php";
    include_once "dados.php";
?>

<main>
    <!--Carrossel-->
    <div id="carouselExampleIndicators" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/carrossel/img1.png" class="d-block w-100" alt="painel de nootbook">
            </div>
            <div class="carousel-item">
                <img src="img/carrossel/img2.png" class="d-block w-100" alt="painel de nootbook ">
            </div>
            <div class="carousel-item">
                <img src="img/carrossel/img3.png" class="d-block w-100" alt="painel de nootbook">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!--Mensaagen-->

    <div class="conteudoHome">

        <div class="container text-center">
            <div class="row">
                <div class="col cardHome">
                    <p><i class="fa-solid fa-credit-card"></i>Pague em até <strong>12x</strong> no cartão de crédito</p>
                </div>
                <div class="col cardHome">
                    <p><i class="fa-solid fa-van-shuttle"></i>Entregamos em <strong>todo Brasil!</strong></p>
                </div>
                <div class="col cardHome">
                    <p><i class="fa-solid fa-shield"></i>Compra <strong>100%</strong> segura!</p>
                </div>
            </div>
        </div>

        <!--Card Home-->

        <div class="cardMain">
            <h1>Novidades que chegaram somente para você!</h1>
            <div class="row g-4">
                <?php 
                    $i = 0;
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
                <?php
                    $i++; 

                    if($i == 4) {
                        break;
                    } 
                }              
                ?>
            </div>
        </div>

    </div>

</main>

<?php
    include_once "container/footer.php";
?>
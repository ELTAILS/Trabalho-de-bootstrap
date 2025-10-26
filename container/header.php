<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Trabalho de bootstrap">
    <!--Font awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--Link css-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/media.css">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title><?=$nome?></title>
</head>
<body>
    <header>
        <div class="header">
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <!--Logo-->
                    <a class="navbar-brand" href="index.php"><img src="img/logoDaEmpresa.png" alt="Logo WinVolt Tech"></a>
                    <!--Celular botão-->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>
                    <!--Navegação de links-->
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php"><i class="fa-solid fa-house"></i>Home</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-mobile-screen-button"></i>Contato
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="dropdown-item"><i class="fa-brands fa-whatsapp"></i>WhatsApp: 44 9999.9999</li>
                                    <li class="dropdown-item"><i class="fa-solid fa-envelope"></i>Gmail: WinVoltTech@gmail.com</li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="produtos.php"><i class="fa-solid fa-box"></i>Produtos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="sobre.php"><i class="fa-solid fa-briefcase"></i>Sobre nós</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="cadastro.php"><i class="fa-solid fa-user"></i>Cadastro</a>
                            </li>
                        </ul>
                        <!--Navegação-->
                        <form action="buscador.php" method="post" class="d-flex" role="search">
                            <input class="form-control me-2" type="search" name="resultado" placeholder="Pesquisar" aria-label="Search">
                            <button class="btn btn-outline-success" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </form>
                    </div>

                </div>
            </nav>
        </div>
    </header>
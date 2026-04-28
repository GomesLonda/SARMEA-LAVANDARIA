<!doctype html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="Gomes Londa">

        <title>SARMEA</title>

        <!-- CSS FILES -->                
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200;0,400;0,600;0,700;1,200;1,700&display=swap" rel="stylesheet">
            
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet" href="css/campos.css">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/vegas.min.css" rel="stylesheet">

        <link href="css/tooplate-barista.css" rel="stylesheet">
        <link rel="shortcut icon" href="../assets/images/favicon.png" />
        
    </head>
    
    <body>
        <?php session_start(); extract($this->dados); ?>
            <main>
                <nav class="navbar navbar-expand-lg">                
                    <div class="container">
                        <a class="navbar-brand d-flex align-items-center" href="./">
                            <img src="./assets/images/logo/logo_.png" class="navbar-brand-image img-fluid" alt="Barista Cafe Template">
                            SARMEA
                        </a>
        
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
        
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-lg-auto">
                                <li class="nav-item">
                                    <a class="nav-link click-scroll" href="./#section_1">Página Inicial</a>
                                </li>
        
                                <li class="nav-item">
                                    <a class="nav-link click-scroll" href="#section_2">Sobre Nós</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link click-scroll" href="#section_3">Preço</a>
                                </li>

<!--                                 <li class="nav-item">
                                    <a class="nav-link click-scroll" href="#section_4">Reviews</a>
                                </li> -->

                                <li class="nav-item">
                                    <a class="nav-link click-scroll" href="#section_5">Contactos</a>
                                </li>
                            </ul>

                            <div class="ms-lg-3">
                                <a class="btn custom-btn custom-border-btn" href="HomeController/login">
                                    Login
                                    <i class="bi-arrow-up-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </nav>


            <section class="booking-section section-padding">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-6 col-12 mx-auto">
                            <div class="booking-form-wrap">
                                <div class="row">
                                    <div class="col-lg-12 col-12 p-0">
                                        <div class="menu-block-wrap">
                                    <div class="text-center mb-4 pb-lg-2">
                                            <!-- <em class="text-white">SARMEA</em> -->
                                        <h4 class="text-white">Ag. Nº <?php echo $cod_agend; ?></h4>
                                    </div>


                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                           <em class="text-white">Nome Cliente</em>
                                        
                                            <span class="underline"></span>
                                           <!--  <strong class="text-white ms-auto"><del>$4.500,00 Kz</del></strong>  -->
                                            <strong class="ms-auto text-white"><?php echo $nome_c; ?></strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2"></div>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <em class="text-white">Tipo Artigo
                                            <!-- <span class="badge ms-3">Recommend</span> --></em>
                                            <span class="underline"></span>
                                            <em class="ms-auto text-white"><?php echo $tipo_artigo; ?></em>
                                        </div>
                                        <div class="border-top mt-2 pt-2"></div>
                                    </div>

                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                            <em class="text-white">Qtd. Artigo</em>
                                            <span class="underline"></span>
                                            <em class="ms-auto text-white"><?php echo $qtd_artigo; ?></em>
                                        </div>
                                        <div class="border-top mt-2 pt-2"></div>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <em class="text-white">Desc. Artigo</em>
                                            <span class="underline"></span>
                                            <em class="ms-auto text-white"><?php echo $descricao_artigo; ?></em>
                                        </div>
                                        <div class="border-top mt-2 pt-2"></div>
                                    </div>

                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                            <em class="text-white">Pela Lavandaria</em>
                                            <span class="underline"></span>
                                            <strong class="ms-auto badge ms-3 text-white"><?php echo $situacao_artigo; ?></strong>
                                        </div>
                                        <div class="border-top mt-2 pt-2"></div>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <em class="text-white">Status do Artigo</em>
                                            <span class="underline"></span>
                                            <em class="ms-auto badge ms-3 text-white"><?php echo $status_artigo; ?></em>
                                        </div>
                                        <div class="text-center mb-4 pb-lg-2 border-top mt-2 pt-2">
                                                <!-- <small>Solicitação Entrega ao domicílio</small> -->

                                                <a class="btn btn-warning btn-sm" href="./Relatorio/relatorio_agendamento_cliente.php?codigo=<?php echo $cod_agend; ?>">Comprovativo</a>
                                                
                                            <?php if($situacao_artigo=="Recebido" and $status_artigo=="Disponível"): ?>
                                                <form method="Post">
                                                    <input type="hidden" name="id_ar" value="<?php echo $id_ar; ?>">
                                                    <input type="hidden" name="tipo_e" value="Ao domicílio">
                                                    <!-- <button type="submit" class="btn btn-primary" name="botao">Solicitação de entrega ao domicílio</button> -->
                                                    <input type="submit" class="btn btn-primary" name="botao" value="Solicitar de entrega ao domicílio">
                                                </form>
                                            <?php else: ?> <h6>SARMEA</h6> <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                                    </div>

                                <!--  <div class="col-lg-5 col-12 p-0">
                                        <div class="booking-form-image-wrap">
                                            
                                            <img src="../images/lavandarias-tomar.jpg" class="booking-form-image img-fluid" alt="">
                                        </div>

                                    </div> -->
                                </div>
                            </div>

                        </div>
                    </div>
                </section>



                <footer class="site-footer">
                    <div class="container">
                        <div class="row">

                            <div class="col-lg-4 col-12 me-auto">
                                <em class="text-white d-block mb-4">Localização</em>

                                <strong class="text-white">
                                    <i class="bi-geo-alt me-2"></i>
                                    Bairro TGFA, Rua principal do Aeroporto Comandante Ndozi
                                </strong>

                                <ul class="social-icon mt-4">
                                    <li class="social-icon-item">
                                        <a href="#" class="social-icon-link bi-facebook">
                                        </a>
                                    </li>
        
                                    <li class="social-icon-item">
                                        <a href="https://x.com/minthu" target="_new" class="social-icon-link bi-twitter">
                                        </a>
                                    </li>

                                    <li class="social-icon-item">
                                        <a href="#" class="social-icon-link bi-whatsapp">
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="col-lg-3 col-12 mt-4 mb-3 mt-lg-0 mb-lg-0">
                                <em class="text-white d-block mb-4">Contactos</em>

                                <p class="d-flex mb-1">
                                    <strong class="me-2">Telefone:</strong>
                                    <a href="tel: 305-240-9671" class="site-footer-link">
                                        (+244) 
                                        923-456-789
                                    </a>
                                </p>

                                <p class="d-flex">
                                    <strong class="me-2">Email:</strong>

                                    <a href="#" class="site-footer-link">
                                        lavandaria@gmail.com
                                    </a>
                                </p>
                            </div>


                            <div class="col-lg-5 col-12">
                                <em class="text-white d-block mb-4">Horários de abertura.</em>

                                <ul class="opening-hours-list">
                                    <li class="d-flex">
                                        Segunda à Sexta-feira
                                        <span class="underline"></span>

                                        <strong>8:00 - 19:30</strong>
                                    </li>

                                    <li class="d-flex">
                                        Sábado
                                        <span class="underline"></span>

                                        <strong>9:00 - 17:00</strong>
                                    </li>

                                    <li class="d-flex">
                                        Domingo
                                        <span class="underline"></span>

                                        <strong>Fechado</strong>
                                    </li>
                                </ul>
                            </div>

                            <div class="col-lg-8 col-12 mt-4">
                                <p class="copyright-text mb-0">Copyright © SARMEA 2025 
                                    - Desenvolvido por: <a rel="sponsored" href="#" target="_blank">INOVASOFT-SOLUTIONS</a></p>
                            </div>
                    </div>
                </footer>
            </main>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/vegas.min.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/campos.js"></script>

    </body>
</html>
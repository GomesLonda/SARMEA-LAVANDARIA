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
                                    <a class="nav-link click-scroll" href="#section_1">Página Inicial</a>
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


                <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">

                    <div class="container">
                        <div class="row align-items-center">

                            <div class="col-lg-6 col-12 mx-auto">
                              <div id="camposNormais">
                                    <em class="small-text">Bem-Vindos ao</em>
                                
                                <h1>SARMEA</h1>

                                <p class="text-white mb-4 pb-lg-2">
                                    Lavandaria dos Mestres
                                </p>

                                <button type="button" class="btn custom-btn custom-border-btn smoothscroll me-3" onclick="mostrarPesquisa()">
                                Consultar Agendamento
                                </button>


                               <!--  <a class="btn custom-btn custom-border-btn smoothscroll me-3" onclick="mostrarPesquisa()">
                                  Consultar Agendamento
                                </a> -->

                                <a class="btn custom-btn smoothscroll me-2 mb-2" href="HomeController/agendamento"><strong>Efectuar Agendamento</strong></a>
                              </div>
                                    <!-- Início -->
                                        <!-- Formulário de pesquisa -->
                                    <div id="formPesquisa" class="hidden">
                                        <p class="text-white mb-5 pb-lg-2">Pesquisa de Artigos </p>

                                            <form method="Get">

                                                <div class="row align-items-center">
                                                    <div class="col-lg-12 col-12">
                                            
                                                        <input type="text" name="consulta"  class="form-control" placeholder="Digite o código de agendamento..." required>
                                                        <input type="submit" class="btn custom-btn custom-border-btn smoothscroll me-3" name="pesquisar" value="🔍Pesquisar"> <br>
                                                        <button type="button" class="btn custom-btn smoothscroll me-2 mb-2" onclick="voltar()">Voltar</button>
                                                    </div>
                                                </div>  
                                                       
                                        
                                            </form>
                                    </div>
                                <!-- Fim -->    
                            </div>


                        </div>
                    </div>

                    <div class="hero-slides"></div>
                </section>


                <section class="about-section section-padding" id="section_2">
                    <div class="section-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center">

                            <div class="col-lg-6 col-12">
                                <div class="ratio ratio-1x1">
                                    <img src="images/lavandaria.jpg" alt="">
                                   <!--  <video autoplay="" loop="" muted="" class="custom-video" poster="">
                                        <source src="videos/pexels-mike-jones-9046237.mp4" type="video/mp4">

                                        Your browser does not support the video tag.
                                    </video> -->

                                    <div class="about-video-info d-flex flex-column">
<!--                                         <h4 class="mt-auto">We Started Since 2009.</h4>

                                        <h4>Best Cafe in Klang.</h4> -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5 col-12 mt-4 mt-lg-0 mx-auto">
                                <em class="text-white"></em>

                                <h4 class="text-white mb-3">LAVANDARIA DOS MESTRES</h4>

                                <p class="text-white">Procura soluções inovadoras para os seus serviços? A Lavandaria INOVASOFT é a sua melhor opção. 
                                    Lavamos e damos os melhores tratamentos as suas roupas com os melhores detergentes e produtos de lavagem de alta qualidade.</p>

                                <p class="text-white">Faça a marcação <a href="./HomeController/agendamento" data-page-no="6" class="tm-intro-btn tm-page-link"> Aqui>> </a> para a recolha dos seus artigos em sua residência ou visite as nossas instalações trazendo os seus artigos, onde garantimos conforto e um atendimento adequado.</p>
                            </div>

                        </div>
                    </div>
                </section>

                <section class="menu-section section-padding" id="section_3">
                    <div class="container">
                        <div class="row">

                            <div class="col-lg-6 col-12 mb-4 mb-lg-0">
                                <div class="menu-block-wrap">
                                    <div class="text-center mb-4 pb-lg-2">
                                        <em class="text-white">Lavandaria dos Mestres</em>
                                        <h4 class="text-white">Tabela de Preços</h4>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <h6>Roupa com (2) peças</h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="ms-auto">3.000,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 2.000,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                            <h6>
                                                Roupa com máximo de (4) peças
                                            </h6>
                                        
                                            <span class="underline"></span>

<!--                                             <strong class="text-white ms-auto"><del>$4.500,00 Kz</del></strong> -->

                                            <strong class="ms-auto">4.500,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 1.500,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <h6>Coberta ou Lençol
<!--                                                 <span class="badge ms-3">Recommend</span> -->
                                            </h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="ms-auto">2.500,00 Kz (Por Peça)</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 1.500,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                            <h6>Fato social completo</h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="ms-auto">6.000,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 1.500,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="menu-block-wrap">
                                    <div class="text-center mb-4 pb-lg-2">
                                        <em class="text-white">Lavandaria dos Mestres</em>
                                        <h4 class="text-white">Tabela de Preços</h4>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <h6>Latte</h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="text-white ms-auto"><del>Mala</del></strong>

                                            <strong class="ms-2">4.000,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 2.000,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                            <h6>
                                                Mochilas
                                                
                                            </h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="ms-auto">3.500,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 1.500,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    <div class="menu-block">
                                        <div class="d-flex">
                                            <h6>Tenis</h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="ms-auto">3.000,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 1.500,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    <div class="menu-block my-4">
                                        <div class="d-flex">
                                            <h6>Fato macacão profissional</h6>
                                        
                                            <span class="underline"></span>

                                            <strong class="ms-auto">2.500,00 Kz</strong>
                                        </div>

                                        <div class="border-top mt-2 pt-2">
                                            <small>+ 1.500,00 Kz para recolha ou entrega ao domicílio</small>
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>

                        </div>
                    </div>
                </section>


                <section class="reviews-section section-padding section-bg" id="#">
                    <div class="container">
                        <div class="row justify-content-center">

                            <div class="col-lg-12 col-12 text-center mb-4 pb-lg-2">
                                <h4 class="text-white">Objectivos organizacionais</h4>
                            </div>

                            <div class="timeline">
                                <div class="timeline-container timeline-container-left">
                                    <div class="timeline-content">
                                        <div class="reviews-block">
                                            <div class="reviews-block-image-wrap d-flex align-items-center">
                                                <!-- <img src="images/reviews/young-woman-with-round-glasses-yellow-sweater.jpg" class="reviews-block-image img-fluid" alt="">
 -->
                                                <div class="">
                                                    <h6 class="text-white mb-0">Missão</h6>
                                                </div>
                                            </div>

                                            <div class="reviews-block-info">
                                                <p>Oferecer serviços de lavagem e cuidado com roupas com qualidade, agilidade e responsabilidade, promovendo praticidade e bem-estar no dia a dia dos nossos clientes.</p>

                                                <div class="d-flex border-top pt-3 mt-4">
                                                    <strong class="text-white">4.5 <small class="ms-2">Rating</small></strong>

                                                    <div class="reviews-group ms-auto">
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-container timeline-container-right">
                                    <div class="timeline-content">
                                        <div class="reviews-block">
                                            <div class="reviews-block-image-wrap d-flex align-items-center">
                                                <!--  <img src="images/reviews/senior-man-white-sweater-eyeglasses.jpg" class="reviews-block-image img-fluid" alt="">
 -->
                                                <div class="">
                                                    <h6 class="text-white mb-0">Visão</h6>
                                                </div>
                                            </div>

                                            <div class="reviews-block-info">
                                                <p>Ser reconhecida como a lavandaria mais confiável, eficiente e sustentável da região, destacando-se pelo atendimento humanizado e soluções inovadoras.</p>

                                                <div class="d-flex border-top pt-3 mt-4">
                                                    <strong class="text-white">4.5 <small class="ms-2">Rating</small></strong>

                                                    <div class="reviews-group ms-auto">
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-container timeline-container-left">
                                    <div class="timeline-content">
                                        <div class="reviews-block">
                                            <div class="reviews-block-image-wrap d-flex align-items-center">
                                                <!-- <img src="images/reviews/young-beautiful-woman-pink-warm-sweater-natural-look-smiling-portrait-isolated-long-hair.jpg" class="reviews-block-image img-fluid" alt="">

       -->                                          <div class="">
                                                    <h6 class="text-white mb-0">Estratégia</h6>
                                                </div>
                                            </div>

                                            <div class="reviews-block-info">
                                                <p> ** Atendimento rápido, cordial e personalizado. <br><br> 
                                                    ** Utilizar produtos de alta performance e tecnologia de ponta para garantir limpeza eficaz sem danificar os tecidos. <br><br> 
                                                    ** Sistema online para agendamento e acompanhamento de pedidos. <br><br> 
                                                    ** Produtos biodegradáveis e processos que reduzem o impacto ambiental.</p>

                                                <div class="d-flex border-top pt-3 mt-4">
                                                    <strong class="text-white">4.5 <small class="ms-2">Rating</small></strong>

                                                    <div class="reviews-group ms-auto">
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star-fill"></i>
                                                        <i class="bi-star"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>


                <section class="contact-section section-padding" id="section_5">
                    <div class="container">
                        <div class="row">   

                            <div class="col-lg-12 col-12">

                                <h2 class="text-white mb-4 pb-lg-2">Fale Connosco</h2>
                            </div>

                            <div class="col-lg-12 col-12">
                                <form action="#" method="post" class="custom-form contact-form" role="form">

                                <div class="row">
                                    
                                    <div class="col-lg-6 col-12">
                                        <label for="name" class="form-label">Name Completo <sup class="text-danger">*</sup></label>

                                        <input type="text" name="nome" id="name" class="form-control" placeholder="Digite seu nome...." required="">
                                    </div>

                                    <div class="col-lg-6 col-12">
                                        <label for="email" class="form-label">Email</label>

                                        <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Digite seu email...." required="">
                                    </div>

                                    <div class="col-12">
                                        <label for="message" class="form-label">Críticas e Sujestões</label>

                                        <textarea name="message" rows="4" class="form-control" id="message" placeholder="Digite a mensagem...." required=""></textarea>
                                        
                                    </div>
                                </div>

                                <div class="col-lg-5 col-12 mx-auto mt-3">
                                    <button type="submit" class="form-control">Enviar</button>
                                </div>
                            </form>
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
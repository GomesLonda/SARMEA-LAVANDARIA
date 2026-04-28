<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>SARMEA</title>

        <!-- CSS FILES -->                
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200;0,400;0,600;0,700;1,200;1,700&display=swap" rel="stylesheet">
            
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <link href="../css/bootstrap-icons.css" rel="stylesheet">

        <link href="../css/vegas.min.css" rel="stylesheet">

        <link href="../css/tooplate-barista.css" rel="stylesheet">
        <link rel="shortcut icon" href="../assets/images/favicon.png" />
        
    </head>
    
    <body class="reservation-page">
                
            <main>
                <nav class="navbar navbar-expand-lg">                
                    <div class="container">
                        <a class="navbar-brand d-flex align-items-center" href="../">
                            <img src="../images/coffee-beans.png" class="navbar-brand-image img-fluid" alt="Barista Cafe Template">
                            SARMEA
                        </a>
        
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
        
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-lg-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="../#section_1">Página Inicial</a>
                                </li>
        
                                <li class="nav-item">
                                    <a class="nav-link" href="../#section_2">Sobre Nós</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="../#section_3">Preço</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="../#section_5">Contactos</a>
                                </li>
                            </ul>

                            <div class="ms-lg-3">
                                <a class="btn custom-btn custom-border-btn" href="../HomeController/login">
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

                        <div class="col-lg-10 col-12 mx-auto">
                            <div class="booking-form-wrap">
                                <div class="row">
                                    <div class="col-lg-12 col-12 p-0">
                                        <form class="custom-form booking-form" method="post" role="form">
                                            <div class="text-center mb-4 pb-lg-2">

                                                <h5 class="text-white">Agendamento de Recolha</h5>
                                            </div>

                                            <h6 class="text-white">Dados do Cliente</h6>
                                            <hr>

                                            <div class="booking-form-body">
                                                <div class="row">
                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Nome Completo</label>
                                                        <input type="text" name="nome" id="booking-form-name" class="form-control" placeholder="Digite nome completo..." required>
                                                    </div>

                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Telefone</label>
                                                        <input type="text" class="form-control" name="telefone" placeholder="Digite nº de telefone..." required>
                                                    </div>

                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Morada</label>
                                                        <input type="text" class="form-control" name="morada" placeholder="Digite Morada..." required>
                                                    </div>

                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Email</label>
                                                        <input type="email" name="email" id="booking-form-date" class="form-control" placeholder="Digite email..." required>
                                                    </div>
                                            <h6 class="text-white">Dados do Artigo</h6>
                                            <hr>
                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Tipo de Artigo</label>
                                                        <input type="text" class="form-control" name="tipo" placeholder="Digite o tipo de artigo..." required>
                                                    </div>

                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Qtd. Artigo</label>
                                                        <input type="number" name="qtd_a" id="booking-form-date" class="form-control" placeholder="Digite a quantidade de artigo..." min="1" required>
                                                    </div>

                                                    <div class="col-lg-12 col-12">
                                                        <label class="text-white">Descrição do Artigo</label>
                                                        <textarea name="descricao_a" class="form-control" id="booking-form-message" placeholder="Faça a descrição dos seus artigos..."></textarea>
                                                    </div>

                                                    <h6 class="text-white">Dados do Pagamento</h6>
                                                    <hr>

                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Valor a Pagar</label>
                                                        <input type="text" name="pagamento" id="booking-form-date" class="form-control" placeholder="Digite o valor pago..." required>
                                                    </div>

                                                    <div class="col-lg-6 col-12">
                                                        <label class="text-white">Forma de Pagamento</label>
                                                        <select class="form-control" id="exampleSelectGender" name="forma">
                                                            <option selected disabled>-------- Forma de Pagamento --------</option>
                                                            <option value="Dinheiro Vivo">Dinheiro Vivo</option>
                                                            <option value="Cartão">Cartão</option>
                                                            <option value="Tranferência">Tranferência</option>
                                                        </select>
                                                    </div>


                                                    <div class="col-lg-4 col-md-10 col-8 mx-auto mt-2">
                                                        <input type="submit" class="form-control" name="cadastrar" value="Cadastrar" />
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                 <!--    <div class="col-lg-5 col-12 p-0">
                                        <div class="booking-form-image-wrap">
                                            
                                            <img src="images/image1.jpeg" class="booking-form-image img-fluid" alt="">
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
                                        <a href="#" target="_new" class="social-icon-link bi-twitter">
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
        <script src="../js/jquery.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/jquery.sticky.js"></script>
        <script src="../js/vegas.min.js"></script>
        <script src="../js/custom.js"></script>

    </body>
</html>

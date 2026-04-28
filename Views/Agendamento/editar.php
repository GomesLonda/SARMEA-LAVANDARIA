<!DOCTYPE html>
<html lang="pt-br">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>SARMEA</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
       <meta name="author" content="Gomes Londa">
      <!-- site icon -->
      <link rel="icon" href="../../assets/images/fevicon.png" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="../../assets/style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="../../assets/css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="../../assets/css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="../../assets/css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="../../assets/css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="../../assets/css/custom.css" />
      <!-- calendar file css -->
      <link rel="stylesheet" href="../../assets/js/semantic.min.css" />
      <!-- fancy box js -->
      <link rel="stylesheet" href="../../assets/css/jquery.fancybox.css" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="inner_page tables_page">
          <?php session_start(); if(!isset($_SESSION['id_f'])){ header("Location: ../"); }  extract($this->dados); //var_dump($this->dados); ?>
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <nav id="sidebar">
               <div class="sidebar_blog_1">
                  <div class="sidebar-header">
                     <div class="logo_section">
                        <a href="../HomeController/home"><img class="logo_icon img-responsive" src="../../assets/images/logo/logo_.png" alt="#" /></a>
                     </div>
                  </div>
                  <div class="sidebar_user_info">
                     <div class="icon_setting"></div>
                     <div class="user_profle_side">
                       <!--  <div class="user_img"><img class="img-responsive" src="../assets/images/layout_img/user_img.jpg" alt="#" /></div> -->
                        <div class="user_info">

                              <img class="user_img rounded-circle" src="../../assets/images/layout_img/undraw_profile.svg" alt="#" />
                              <h6 class="nome_"><?php echo $_SESSION['nome']; ?> <span class="online_animation"></span></h6>
                              <a class="" href="../../FuncionarioController/logout"><span>Sair</span> <i class="fa fa-sign-out blue2_color"></i></a>
                        
                        </div>
                     </div>
                  </div>
               </div>
               <div class="sidebar_blog_2">
                   <a href="../../HomeController/home"> <h4 align="center">PÁGINA INICIAL</h4></a>
                  <ul class="list-unstyled components">
                     <li class="active">
                        <a href="#dashboard" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-pencil-square-o orange_color"></i> <span>Agendamentos</span></a>
                        <ul class="collapse list-unstyled" id="dashboard">
                           <li>
                              <a href="../../AgendamentoController/listar">> <span>Agendamentos Confirmados</span></a>
                              <a href="../../AgendamentoController/listar">> <span>Agendamentos Pendentes</span></a>
                           </li>
                        </ul>
                     </li>
                     <li>
                        <a href="#element" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-tag purple_color"></i> <span>Artigos</span></a>
                        <ul class="collapse list-unstyled" id="element">
                           <li><a href="../../ArtigoController/listar">> <span>Artigos Pendentes</span></a></li>
                           <li><a href="../../ArtigoController/listar">> <span>Artigos Disponíveis</span></a></li>
                           <li><a href="../../ArtigoController/listar">> <span>Artigos Recebidos</span></a></li>
                        </ul>
                     </li>
                     <!-- <li><a href="tables.html"><i class="fa fa-table purple_color2"></i> <span>Tables</span></a></li> -->
                     <li>
                        <a href="#apps" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-truck blue2_color"></i> <span>Entregas</span></a>
                        <ul class="collapse list-unstyled" id="apps">
                           <li><a href="../../EntregaController/listar">> <span>Entregas Pendentes</span></a></li>
                           <li><a href="../../EntregaController/listar">> <span>Entregas Concluídas</span></a></li>
                        </ul>
                     </li>

                     <li>
                        <a href="#users" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-users red_color"></i> <span>Clientes</span></a>
                        <ul class="collapse list-unstyled" id="users">
                           <li><a href="../../AgendamentoController/index">> <span>Cadastrar Cliente</span></a></li>
                           <li><a href="../../ClienteController/listar">> <span>Listar Clientes</span></a></li>
                        </ul>
                     </li>

                      <li>
                        <a href="#pagamento" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-money yellow_color"></i> <span>Pagamentos</span></a>
                        <ul class="collapse list-unstyled" id="pagamento">
                           <li><a href="../../PagamentoController/listar">> <span>Pagamentos Pendentes</span></a></li>
                           <li><a href="../../PagamentoController/listar">> <span>Pagamentos Confirmados</span></a></li>
                        </ul>
                     </li>

                     <li>
                        <a href="#func" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-user green_color"></i> <span>Funcionários</span></a>
                        <ul class="collapse list-unstyled" id="func">
                           <li><a href="../../FuncionarioController/index">> <span>Cadastrar Funcionário</span></a></li>
                           <li><a href="../../FuncionarioController/listar">> <span>Listar Funcionários</span></a></li>
                        </ul>
                     </li>

                  </ul>
               </div>
            </nav>
            <!-- end sidebar -->
            <!-- right content -->
            <div id="content">
               <!-- topbar -->
               <div class="topbar">
                  <nav class="navbar navbar-expand-lg navbar-light">
                     <div class="full">
                        <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                        <div class="logo_section">
                           <a href="../../HomeController/home"><img class="img-responsive" src="../../assets/images/logo/logo_.png" alt="#" /></a>
                        </div>
                        <div class="right_topbar">
                           <div class="icon_info">
                              <ul>
                                 <li><a href="#"><i class="fa fa-bell-o"></i><span class="badge">2</span></a></li>
                                 <li><a href="#"><i class="fa fa-question-circle"></i></a></li>
                                 <li><a href="#"><i class="fa fa-envelope-o"></i><span class="badge">3</span></a></li>
                              </ul>
                              <!-- <ul class="user_profile_dd">
                                 <li>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><img class="img-responsive rounded-circle" src="../assets/images/layout_img/user_img.jpg" alt="#" /><span class="name_user">John David</span></a>
                                    <div class="dropdown-menu">
                                       <a class="dropdown-item" href="profile.html">My Profile</a>
                                       <a class="dropdown-item" href="settings.html">Settings</a>
                                       <a class="dropdown-item" href="help.html">Help</a>
                                       <a class="dropdown-item" href="../FuncionarioController/logout"><span>Sair</span> <i class="fa fa-sign-out"></i></a>
                                    </div>
                                 </li>
                              </ul> -->
                           </div>
                        </div>
                     </div>
                  </nav>
               </div>
               <!-- end topbar -->
               <!-- dashboard inner -->
               <div class="midde_cont">
                  <div class="container-fluid">
                     <div class="row column_title">
                        <div class="col-md-12">
                           <div class="page_title">
                              <h4 class="card-title" align="center">Editar Agendamento</h4>
                           </div>
                        </div>
                     </div>
                     <!-- row -->
                     <div class="row">
                        
                     <div class="col-12 grid-margin stretch-card">

                        <form class="forms-sample" method="post">
                           <input type="hidden" class="form-control" value="<?php echo $id_a; ?>"  name="id_a" required />

                    <h6>Dados do Cliente</h6>
                    <hr>
                    
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <input type="hidden" class="form-control" value="<?php echo $id_c; ?>"  name="id_c" required />
                        <label class="exampleInputName1">Nome do Cliente</label>
                      <input type="text" class="form-control" id="exampleInputName1" value="<?php echo $nome_c; ?>"  name="nome" required>
                      </div>
                    </div>

                    <div class="col-md-6">
                       <div class="form-group">
                        <label class="exampleInputTelefone">Telefone</label>
                      <input type="text" class="form-control" id="exampleInputTelefone" value="<?php echo $telefone_c; ?>"  name="telefone" required>
                      </div>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="exampleInputMorada">Morada</label>
                      <input type="text" class="form-control" id="exampleInputMorada" value="<?php echo $morada_c; ?>" name="morada" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                       <div class="form-group">
                        <label class="form-label">Email</label>
                      <input type="text" class="form-control" value="<?php echo $email_c; ?>" name="email" required>
                      </div>
                    </div>
                  </div>

                    <h6>Dados do Artigo</h6>
                    <hr>
                      
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="exampleInputMorada">Tipo de Artigo</label>
                        <input type="hidden" class="form-control" value="<?php echo $id_ar; ?>"  name="id_ar" required />
                      <input type="text" class="form-control" id="exampleInputMorada" name="tipo" value="<?php echo $tipo_artigo; ?>" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                       <div class="form-group">
                        <label class="form-label">Qtd. Artigo</label>
                      <input type="text" class="form-control" name="qtd_a" value="<?php echo $qtd_artigo; ?>" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="exampleSelectGender">Descrição do Artigo</label>
                        <textarea class="form-control" name="descricao_a" ><?php echo $descricao_artigo; ?></textarea>
                  </div>

                  <h6>Dados do Pagamento</h6>
                  <hr>

                  <div class="row mb-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="exampleInputMorada">Valor a Pagar</label>
                        <input type="hidden" class="form-control" value="<?php echo $id_p; ?>"  name="id_p" required />
                        <input type="hidden" class="form-control" value="<?php echo $data_p; ?>"  name="data_p" required />
                      <input type="text" class="form-control" id="exampleInputMorada" value="<?php echo $qtd_pagar; ?>" name="pagamento" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                       <div class="form-group">
                       <label for="exampleSelectGender">Forma de Pagamento</label>
                        <select class="form-control" id="exampleSelectGender" name="forma">
                          <option value="<?php echo $forma_p; ?>" selected><?php echo $forma_p; ?></option>
                          <option disabled>------------------------------------------</option>
                          <option value="Dinheiro Vivo">Dinheiro Vivo</option>
                          <option value="Cartão">Cartão</option>
                          <option value="Tranferência">Tranferência</option>
                        </select>
                      </div>
                    </div>
                  </div>

                           <div class="row clearfix" >
                                <div class="col-sm-12" align="center">
                                    <div class="form-group form-group-lg">
                                        <div class="form-line">
                                            <input type="submit" class="btn btn-primary" name="editar" value="Editar" />
                                        </div>
                                    </div>
                                </div>
                           </div>
                    </form>
                  </div>
                </div>
            </div>
         </div>

                  <!-- footer -->
                  <div class="container-fluid">
                     <div class="footer">
                        <p>Copyright © <?php echo date('Y'); ?> InovaSoft-Solutions.</p>
                     </div>
                  </div>
               </div>
               <!-- end dashboard inner -->
            </div>
         </div>
         <!-- model popup -->
         <!-- The Modal -->
         <div class="modal fade" id="myModal">
            <div class="modal-dialog">
               <div class="modal-content">
                  <!-- Modal Header -->
                  <div class="modal-header">
                     <h4 class="modal-title">Modal Heading</h4>
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <!-- Modal body -->
                  <div class="modal-body">
                     Modal body..
                  </div>
                  <!-- Modal footer -->
                  <div class="modal-footer">
                     <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
               </div>
            </div>
         </div>
         <!-- end model popup -->
      </div>
      <!-- jQuery -->
      <script src="../../assets/js/jquery.min.js"></script>
      <script src="../../assets/js/popper.min.js"></script>
      <script src="../../assets/js/bootstrap.min.js"></script>
      <!-- wow animation -->
      <script src="../../assets/js/animate.js"></script>
      <!-- select country -->
      <script src="../../assets/js/bootstrap-select.js"></script>
      <!-- owl carousel -->
      <script src="../../assets/js/owl.carousel.js"></script> 
      <!-- chart js -->
      <script src="../../assets/js/Chart.min.js"></script>
      <script src="../../assets/js/Chart.bundle.min.js"></script>
      <script src="../../assets/js/utils.js"></script>
      <script src="../../assets/js/analyser.js"></script>
      <!-- nice scrollbar -->
      <script src="../../assets/js/perfect-scrollbar.min.js"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- fancy box js -->
      <script src="../../assets/js/jquery-3.3.1.min.js"></script>
      <script src="../../assets/js/jquery.fancybox.min.js"></script>
      <!-- custom js -->
      <script src="../../assets/js/custom.js"></script>
      <!-- calendar file css -->    
      <script src="../../assets/js/semantic.min.js"></script>
   </body>
</html>
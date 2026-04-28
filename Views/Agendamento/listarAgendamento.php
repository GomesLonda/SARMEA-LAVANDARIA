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
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href="../assets/images/fevicon.png" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="../assets/style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="../assets/css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="../assets/css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="../assets/css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="../assets/css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="../assets/css/custom.css" />
      <!-- calendar file css -->
      <link rel="stylesheet" href="../assets/js/semantic.min.css" />
      <!-- fancy box js -->
      <link rel="stylesheet" href="../assets/css/jquery.fancybox.css" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="inner_page tables_page">
          <?php session_start(); if(!isset($_SESSION['id_f'])){ header("Location: ../"); } /* var_dump($this->dados); */ ?>
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <nav id="sidebar">
               <div class="sidebar_blog_1">
                  <div class="sidebar-header">
                     <div class="logo_section">
                        <a href="../HomeController/home"><img class="logo_icon img-responsive" src="../assets/images/logo/logo_.png" alt="#" /></a>
                     </div>
                  </div>
                  <div class="sidebar_user_info">
                     <div class="icon_setting"></div>
                     <div class="user_profle_side">
                       <!--  <div class="user_img"><img class="img-responsive" src="../assets/images/layout_img/user_img.jpg" alt="#" /></div> -->
                        <div class="user_info">

                              <img class="user_img rounded-circle" src="../assets/images/layout_img/undraw_profile.svg" alt="#" />
                              <h6 class="nome_"><?php echo $_SESSION['nome']; ?> <span class="online_animation"></span></h6>
                              <a class="" href="../FuncionarioController/logout"><span>Sair</span> <i class="fa fa-sign-out blue2_color"></i></a>
                        
                        </div>
                     </div>
                  </div>
               </div>
               <div class="sidebar_blog_2">
                   <a href="../HomeController/home"> <h4 align="center">PÁGINA INICIAL</h4></a>
                  <ul class="list-unstyled components">
                     <li class="active">
                        <a href="#dashboard" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-pencil-square-o orange_color"></i> <span>Agendamentos</span></a>
                        <ul class="collapse list-unstyled" id="dashboard">
                           <li>
                              <a href="../AgendamentoController/listar">> <span>Agendamentos Confirmados</span></a>
                              <a href="../AgendamentoController/listar">> <span>Agendamentos Pendentes</span></a>
                           </li>
                        </ul>
                     </li>
                     <li>
                        <a href="#element" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-tag purple_color"></i> <span>Artigos</span></a>
                        <ul class="collapse list-unstyled" id="element">
                           <li><a href="../ArtigoController/listar">> <span>Artigos Pendentes</span></a></li>
                           <li><a href="../ArtigoController/listar">> <span>Artigos Disponíveis</span></a></li>
                           <li><a href="../ArtigoController/listar">> <span>Artigos Recebidos</span></a></li>
                        </ul>
                     </li>
                     <!-- <li><a href="tables.html"><i class="fa fa-table purple_color2"></i> <span>Tables</span></a></li> -->
                     <li>
                        <a href="#apps" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-truck blue2_color"></i> <span>Entregas</span></a>
                        <ul class="collapse list-unstyled" id="apps">
                           <li><a href="../EntregaController/listar">> <span>Entregas Pendentes</span></a></li>
                           <li><a href="../EntregaController/listar">> <span>Entregas Concluídas</span></a></li>
                        </ul>
                     </li>

                     <li>
                        <a href="#users" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-users red_color"></i> <span>Clientes</span></a>
                        <ul class="collapse list-unstyled" id="users">
                           <li><a href="../AgendamentoController/index">> <span>Cadastrar Cliente</span></a></li>
                           <li><a href="../ClienteController/listar">> <span>Listar Clientes</span></a></li>
                        </ul>
                     </li>

                      <li>
                        <a href="#pagamento" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-money yellow_color"></i> <span>Pagamentos</span></a>
                        <ul class="collapse list-unstyled" id="pagamento">
                           <li><a href="../PagamentoController/listar">> <span>Pagamentos Pendentes</span></a></li>
                           <li><a href="../PagamentoController/listar">> <span>Pagamentos Confirmados</span></a></li>
                        </ul>
                     </li>

                     <li>
                        <a href="#func" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-user green_color"></i> <span>Funcionários</span></a>
                        <ul class="collapse list-unstyled" id="func">
                           <li><a href="../FuncionarioController/index">> <span>Cadastrar Funcionário</span></a></li>
                           <li><a href="../FuncionarioController/listar">> <span>Listar Funcionários</span></a></li>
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
                           <a href="../HomeController/home"><img class="img-responsive" src="../assets/images/logo/logo_.png" alt="#" /></a>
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
                              <h2 align="center">Lista de Agendamentos</h2>
                           </div>
                        </div>
                     </div>
                     <!-- row -->
                     <div class="row">
                       
                       
                        <!-- table section -->
                        <div class="col-md-12">
                           <div class="white_shd full margin_bottom_30">
                              
                              <div class="table_section padding_infor_info">
                              <a href='../Relatorio/relatorio_agendamento_geral.php' class="btn btn-warning btn-lg">Relatório </a>
                                 <div class="table-responsive-sm">
                                    <table class="table">
                                       <thead>
                                          <tr>
                                             <th>Cód. Agendamento</th>
                                             <th>Data Agendamento</th>
                                             <th>Nome do Cliente</th>
                                             <th>Telefone</th>
                                             <th>Morada</th>
                                             <th>Tipo Artigo</th>
                                             <th>Qtd. Artigo</th>
                                             <th>Desc. Artigos</th>
                                             <th>Status Agendamento</th>
                                             <th></th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                             <?php  foreach($this->dados as $resul){ extract($resul); ?>
                                          <tr>
			                                    <td><?php echo $resul['codigo_a']; ?></td>
			                                    <td><?php echo $resul['data_a']; ?></td>
			                                    <td><?php echo $resul['nome_c']; ?></td>
			                                    <td><?php echo $resul['telefone_c']; ?></td>
			                                    <td><?php echo $resul['morada_c']; ?></td>
			                                    <td><?php echo $resul['tipo_artigo']; ?></td>
			                                    <td><?php echo $resul['qtd_artigo']; ?></td>
			                                    <td><?php echo $resul['descricao_artigo']; ?></td>
			                                    <td><?php echo $resul['status_a']; ?></td>
			                                    <td>

                                             <?php if($resul['status_a']=="Pendente"){ ?>
                                                <a href='../PagamentoController/editar/<?php echo $resul['id_a'];  ?>' class="btn btn-primary btn-sm">Conf. Pagamento </a>
                                             <?php } ?>
                                                <a href='../AgendamentoController/editar/<?php echo $resul['id_a'];  ?>' class="btn btn-success btn-sm">Editar </a>
                                                   <?php //if($_SESSION['acesso']=="Admin"){ ?> 
                                                <!-- <a href='../AgendamentoController/excluir/<?php echo $resul['id_a'];  ?>' class="btn btn-danger btn-sm">Excluir </a> -->
				       		                           <?php //} ?>
			                                    </td>
		                                    </tr>

		                                    <?php } ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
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
      <script src="../assets/js/jquery.min.js"></script>
      <script src="../assets/js/popper.min.js"></script>
      <script src="../assets/js/bootstrap.min.js"></script>
      <!-- wow animation -->
      <script src="../assets/js/animate.js"></script>
      <!-- select country -->
      <script src="../assets/js/bootstrap-select.js"></script>
      <!-- owl carousel -->
      <script src="../assets/js/owl.carousel.js"></script> 
      <!-- chart js -->
      <script src="../assets/js/Chart.min.js"></script>
      <script src="../assets/js/Chart.bundle.min.js"></script>
      <script src="../assets/js/utils.js"></script>
      <script src="../assets/js/analyser.js"></script>
      <!-- nice scrollbar -->
      <script src="../assets/js/perfect-scrollbar.min.js"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- fancy box js -->
      <script src="../assets/js/jquery-3.3.1.min.js"></script>
      <script src="../assets/js/jquery.fancybox.min.js"></script>
      <!-- custom js -->
      <script src="../assets/js/custom.js"></script>
      <!-- calendar file css -->    
      <script src="../assets/js/semantic.min.js"></script>
   </body>
</html>
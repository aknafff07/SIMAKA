<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-t-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>SIMAKA</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?=base_url()?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue sidebar-mini <?=$this->uri->segment(1) =='sale' ? 'sidebar-collapse' : null ?>">

<div class="wrapper">
  <header class="main-header">
    <a href="<?=base_url('dashboard')?>" class="logo">
      <span class="logo-mini"><b>m</b>P</span>
      <span class="logo-lg"><b>SIMAKA</b></span>
    </a>
    <nav class="navbar navbar-static-top">
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li class="dropdown messages-menu">
            
            <ul class="dropdown-menu">
              <li class="header">You have 3 tasks</li>
              <li>
                <ul class="menu">
                  <li>
                    <a href="#">
                      <h3>Design Some Buttons
                        <small class="Pull-right">20%</small>
                      </h3>
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-aqua" style="width: 20%" role="progress bar">
                          <span class="sr-only">20% Complete </span>
                        </div> 
                      </div>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="footer">
                <a href="#">View All task</a>
              </li>
            </ul>
          </li>
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?=base_url()?>assets/dist/img/ronaldo.jpg" class="user-image" alt="User Image">
              <span class="hidden-xs"><?=$this->fungsi->user_login()->username?></span>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header">
                <img src="<?=base_url()?>assets/dist/img/ronaldo.jpg" class="img-circle" alt="User Image">
                <p><?=$this->fungsi->user_login()->name?>
                  <small><?=$this->fungsi->user_login()->address?></small>
                </p>
              </li>
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a href="<?=site_url('auth/logout')?>" class="btn btn-flat bg-red">Sign Out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?=base_url()?>assets/dist/img/ronaldo.jpg" class="img-circle">
        </div>
        <div class="pull-left info">
          <p><?=ucfirst($this->fungsi->user_login()->username)?></p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
        <li <?=$this->uri->segment(1)== 'dashboard' || $this->uri->segment(1)== '' ? 'class="active"' : '' ?>>
          <a href="<?=site_url('dashboard')?>"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
        </li>

        <li <?=$this->uri->segment(1)== 'jurusan' ? 'class="active"' : '' ?>>
            <a href="<?=site_url('jurusan')?>"><i class="fa fa-sitemap"></i> <span>Jurusan</span></a>
          </li>
      
          <li <?=$this->uri->segment(1)== 'dosen' ? 'class="active"' : '' ?>>
            <a href="<?=site_url('dosen')?>"><i class="fa fa-graduation-cap"></i> <span>Dosen</span></a>
          </li>
      
          <li <?=$this->uri->segment(1)== 'matakuliah' ? 'class="active"' : '' ?>>
            <a href="<?=site_url('matakuliah')?>"><i class="fa fa-book"></i> <span>Mata Kuliah</span></a>
          </li>
      
          <li <?=$this->uri->segment(1)== 'mahasiswa' ? 'class="active"' : '' ?>>
            <a href="<?=site_url('mahasiswa')?>"><i class="fa fa-id-card"></i> <span>Mahasiswa</span></a>
          </li>

        <li class="header">Settings</li>
        <li <?=$this->uri->segment(1)== 'user' ? 'class="active"' : '' ?>>
            <a href="<?=site_url('user')?>">
                <i class="fa fa-user"></i> <span>Users</span>
            </a>
        </li>

      </ul>
    </section>
  </aside>

  <script src="<?=base_url()?>assets/bower_components/jquery/dist/jquery.min.js"></script>
  
  <div class="content-wrapper">
    <section class="content"> <?php
        // Cek apakah ada parameter 'notif' di URL
        if ($this->input->get('notif')) {
            // Ambil pesan dan tipe notifikasi dari URL
            $message = urldecode($this->input->get('notif'));
            $type = $this->input->get('type');

            // Tentukan class alert berdasarkan tipe
            $alert_class = ($type == 'success') ? 'alert-success' : 'alert-danger';
            $icon_class = ($type == 'success') ? 'fa-check' : 'fa-ban';

            // Tampilkan HTML notifikasinya
            echo '
            <div class="alert ' . $alert_class . ' alert-dismissible" style="margin-bottom: 15px;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <i class="icon fa ' . $icon_class . '"></i> ' . $message . '
            </div>
            ';
        }
        ?>
        <?php echo $contents ?> </section>
  </div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0
    </div>
    <strong>Copyright 2025 By Aknaf Saputra </strong> All rights
    reserved.
  </footer>

  <script src="<?=base_url()?>assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="<?=base_url()?>assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
  <script src="<?=base_url()?>assets/dist/js/adminlte.min.js"></script>

  <script src="<?=base_url()?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
  <script src="<?=base_url()?>assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

  <script>
  $(document).ready(function(){
    $('#table1').DataTable()
  })

  $(document).ready(function() {
        // Atur timer untuk menghilangkan notifikasi setelah 4 detik
        window.setTimeout(function() {
            // Target semua elemen dengan class 'alert'
            $(".alert").fadeTo(500, 0).slideUp(500, function(){
                // Setelah animasi selesai, hapus elemen notifikasi dari halaman
                $(this).remove(); 
            });
        }, 2000); // 4000 milidetik = 4 detik
    });
  </script>

</body>
</html>
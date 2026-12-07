<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
  <div class="admin-shell">
    <!-- sidebar start -->
    <?php include('components/sidebar.php') ?>
    <!-- sidebar end -->
    <div class="admin-main">
      <!-- header start -->
      <?php include('components/header.php') ?>
      <!-- header end -->

      <main class="dashboard-content">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
        // fungsinya untuk mengubah halaman inti admin
        switch ($page) {
          // fungsinya untuk menamai halaman yang mau di arahkan
          // dashboard
          case 'dashboard':
            // halaman yang di buka
            include 'pages/dashboard.php';
            // menahan unlimited looping
            break;
          // About page
          case 'about':
            include 'pages/about/about.php';
            break;
          // tambah
          case 'about_tambah':
            include 'pages/about/tambah.php';
            break;
            case 'about_update':
              include  'pages/about//update.php';
              break;

          // hero
          case 'hero':
            include 'pages/hero/hero.php';
            break;
          case 'hero-tambah':
            include 'pages/hero/tambah.php';
            break;
            case 'hero-update':
              include 'pages/hero/update.php';
              break;
          // portofolio
          case 'portofolio':
            include 'pages/portofolio/portofolio.php';
            break;
            // portofolio
          case 'portofolio-tambah':
            include 'pages/portofolio/tambah.php';
            break;
            case 'portofolio_update':
              include  'pages/portofolio//update.php';
              break;
          // contact
          case 'contact':
            include 'pages/contact/contact.php';
            break;
            case 'contact_tambah';
            include 'pages/contact/tambah.php';
            break;
        }
        ?>
        <!-- dashboard end -->
      </main>

      <!-- footer start -->
      <?php include('components/footer.php') ?>
      <!-- footer end -->
    </div>
  </div>

  <!-- scrip start -->
  <?php include('partials/script.php') ?>
  <!-- script end -->
</body>

</html>
<?php
require 'visitor/function/AboutFunction.php';
?>
<section id="about" class="about section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>About</h2>
  </div>
  <!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 justify-content-between">
      <div class="col-lg-4 profile-img align-self-start">
        <img src="admin/asset/img/<?= htmlspecialchars($data['gambar']); ?>" class="img-fluid" alt="Profile Image" />
      </div>
      <div class="col-lg-7 content">
        <h3><?= htmlspecialchars($data['judul']); ?></h3>

        <h5 class="mt-3">Biodata Diri</h5>
        <ul>
          <li>
            <i class="bi bi-person"></i>
            <span><strong>Nama:</strong> Ayu Rahmawati</span>
          </li>
          <li>
            <i class="bi bi-calendar-event"></i>
            <span><strong>Tempat, Tanggal Lahir:</strong> Rejosari, 16 Januari 2009</span>
          </li>
          <li>
            <i class="bi bi-geo-alt"></i>
            <span><strong>Alamat Asal:</strong> Pesisir Barat, Lampung</span>
          </li>
          <li>
            <i class="bi bi-house"></i>
            <span><strong>Domisili Saat Ini:</strong> Ngepet, Srigading, Sanden, Bantul, Yogyakarta</span>
          </li>
        </ul>

        <h5 class="mt-3">Pengalaman &amp; Keahlian</h5>
        <ul>
          <li>
            <i class="bi bi-check2-all"></i>
            <span>Dipercaya menjabat sebagai Wakil Dewan Ambalan Pramuka</span>
          </li>
          <li>
            <i class="bi bi-check2-all"></i>
            <span>Aktif mengikuti kegiatan Saka Bahari, Kemah Bahari, dan PWD</span>
          </li>
          <li>
            <i class="bi bi-check2-all"></i>
            <span>Memiliki kemampuan komunikasi yang baik dan motivasi untuk terus berkembang</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>
<?php
if (!isset($conn)) {
  $connPath = __DIR__ . '/../../database/connection.php';
  if (file_exists($connPath)) {
    require_once $connPath;
  }
}

require_once __DIR__ . '/../../function/PortofolioFunction.php';

if (isset($_POST['submit'])) {
  $hasil = tambahportofolio($_POST);

  if ($hasil > 0) {
    echo "<script>
            alert('Data berhasil ditambahkan!');
            document.location.href = 'index.php?page=portofolio';
          </script>";
  } else {
    echo "<script>alert('Data gagal ditambahkan!');</script>";
  }
}
?>

<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading mb-4">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Tambah Data</p>
        <h1 class="h3 mb-1">Portofolio Section</h1>
        <p class="text-muted mb-0">Form penambahan data untuk portofolio section.</p>
      </div>
    </div>
  </div>

  <section class="row g-3">
    <div class="col-12 col-xl-9">
      <form class="panel needs-validation" method="POST" enctype="multipart/form-data" novalidate>
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i><span>Form Portofolio</span></h2>
            <p class="text-muted mb-0">Isi data portofolio dengan benar.</p>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-12">
            <label class="form-label" for="judul">Judul</label>
            <input class="form-control" id="judul" type="text" name="judul" placeholder="Masukkan judul portofolio" required>
            <div class="invalid-feedback">Judul wajib diisi.</div>
          </div>

          <div class="col-md-12">
            <label class="form-label" for="gambar">Gambar Portofolio</label>
            <input class="form-control" id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png" required>
            <div class="invalid-feedback">Gambar wajib diinput.</div>
          </div>

          <div class="col-md-12">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan deskripsi..." required></textarea>
            <div class="invalid-feedback">Deskripsi wajib diisi.</div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <a href="index.php?page=portofolio" class="btn btn-secondary">Kembali</a>
          <button class="btn btn-primary" type="submit" name="submit">
            <i class="bi bi-send" aria-hidden="true"></i> Submit Form
          </button>
        </div>
      </form>
    </div>
  </section>
</div>
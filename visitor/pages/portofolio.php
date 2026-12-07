<?php
include 'visitor/database/connection.php';
$portofolio = mysqli_query($conn, "SELECT * FROM portofolio_section ORDER BY id DESC");
?>

<section id="portfolio" class="portfolio section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <p>Berikut adalah dokumentasi kegiatan dan karya saya.</p>
    </div>
    <!-- End Section Title -->

    <div class="container">
        <div
            class="isotope-layout"
            data-default-filter="*"
            data-layout="masonry"
            data-sort="original-order">
            
            <!-- Portfolio Filters -->
            <ul
                class="portfolio-filters isotope-filters"
                data-aos="fade-up"
                data-aos-delay="100">
                <li data-filter="*" class="filter-active">All</li>
                <li data-filter=".filter-pramuka">Pramuka</li>
                <li data-filter=".filter-sertifikat">Sertifikat</li>
                <li data-filter=".filter-kegiatan">Kegiatan Lainnya</li>
            </ul>
            <!-- End Portfolio Filters -->

            <div
                class="row gy-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="200">

                <?php while ($row = mysqli_fetch_assoc($portofolio)) : 
                    // Logika otomatis untuk menentukan kelas filter berdasarkan kata kunci pada judul
                    $judul_lower = strtolower($row['judul']);
                    if (strpos($judul_lower, 'sertifikat') !== false) {
                        $filter_class = 'filter-sertifikat';
                    } elseif (strpos($judul_lower, 'pramuka') !== false) {
                        $filter_class = 'filter-pramuka';
                    } else {
                        $filter_class = 'filter-kegiatan';
                    }
                ?>
                    <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?= $filter_class; ?>">
                        <div class="portfolio-content h-100">
                            <!-- Menampilkan gambar dinamis dari folder admin/asset/img/ -->
                            <img
                                src="admin/asset/img/<?= $row['gambar']; ?>"
                                class="img-fluid"
                                alt="<?= $row['judul']; ?>" />
                            <div class="portfolio-info">
                                <h4><?= $row['judul']; ?></h4>
                                <p><?= $row['deskripsi']; ?></p>
                                <a
                                    href="admin/asset/img/<?= $row['gambar']; ?>"
                                    title="<?= $row['judul']; ?>"
                                    data-gallery="portfolio-gallery-<?= $filter_class; ?>"
                                    class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                <a
                                    href="portfolio-details.html"
                                    title="More Details"
                                    class="details-link"><i class="bi bi-link-45deg"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <!-- End Portfolio Item -->

            </div>
            <!-- End Portfolio Container -->
        </div>
    </div>
</section>
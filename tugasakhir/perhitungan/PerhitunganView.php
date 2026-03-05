<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama']) && $_SESSION['level'] !== 'admin') {

    // Memanggil Koneksi Database
    require_once "../assets/koneksi.php";
    $koneksi = connectDB(); // Menggunakan fungsi connectDB() untuk mendapatkan koneksi database

    // Memanggil file perhitunganAksi.php
    require_once "perhitunganAksi.php";

    // Mendapatkan data kriteria
    $kriteria = getKriteria($koneksi);

    // Mendapatkan data alternatif
    $alternatif = getAlternatif($koneksi);

    // Menghitung total bobot dari semua kriteria
    $totalBobot = hitungTotalBobot($kriteria);

    // Melakukan normalisasi bobot dan menyimpan ke database
    $kriteria = normalisasiBobot($kriteria, $totalBobot, $koneksi);

?>
    <!DOCTYPE html>
    <html lang="en" dir="ltr">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Penilaian Kinerja Karyawan Kontrak</title>
        <link rel="stylesheet" href="../assets/css/style.css" />
        <!--Bootstrap -->
        <link rel="stylesheet" href="../bootstrap-5.3.3-dist/css/bootstrap.min.css" />
        <!-- Boxicons CDN Link -->
        <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
        <!-- Icons Fontawesome -->
        <link rel="stylesheet" href="../fontawesome/css/all.css">
        <!-- Icon Sahid -->
        <link rel="shortcut icon" href="../assets/img/logoSahid.jpg">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables.bootstrap5.css">
    </head>

    <body>
        <?php include "../assets/basic/sidebar.php"; ?>
        <!-- START SECTION -->
        <section class="home-section">
            <div class="text">Data Perhitungan Metode SMART
                <div class="periode-perhitungan">
                    <input type="text" class="form-control" id="perhitungan-aktif" name="periode-aktif" readonly>
                </div>
                <!-- AWAL TABEL NORMALISASI BOBOT KRITERIA -->
                <div class="container-perhitungan">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Normalisasi bobot kriteria</b></span>
                        </div>
                        <div class="card-body">
                            <!-- Menampilkan daftar kriteria -->
                            <?php $kriteria = getKriteria($koneksi); ?>
                            <?php if (!empty($kriteria)) : ?>
                                <table id="tabel-normalisasi-bobot" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center; width: 190px;">Kode Kriteria</th>
                                            <th style="text-align: center;">Nama Kriteria</th>
                                            <th style="text-align: center; width: 190px;">Bobot Kriteria</th>
                                            <th style="text-align: center; width: 230px;">Normalisasi Bobot</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Persiapan menampilkan data
                                        $no = 1;
                                        foreach ($kriteria as $kriteria_item) : ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td style="text-align: center;"><?= $kriteria_item['kode_kriteria'] ?></td>
                                                <td style="text-align: center;"><?= $kriteria_item['nama_kriteria'] ?></td>
                                                <td style="text-align: center;"><?= $kriteria_item['bobot_kriteria'] ?></td>
                                                <td style="text-align: center;"><?= number_format($kriteria_item['normalisasi_bobot'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Kode Kriteria</th>
                                            <th style="text-align: center; width: 40%;">Nama Kriteria</th>
                                            <th style="text-align: center;">Bobot Kriteria</th>
                                            <th style="text-align: center;">Normalisasi Bobot</th>
                                        </tr>
                                    </tfoot>

                                </table>
                            <?php else : ?>
                                <p>Tidak ada Perhitungan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- AKHIR TABEL NORMALISASI BOBOT KRITERIA -->

                <!-- AWAL TABEL NILAI KRITERIA UNTUK SETIAP ALTERNATIF -->
                <div class="container-perhitungan">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Nilai kriteria untuk setiap alternatif</b></span>
                        </div>
                        <div class="card-body">
                            <?php
                            // Mendapatkan periode aktif
                            $sql_periode_aktif = "SELECT id_periode FROM periode WHERE status_periode = 'Aktif'";
                            $result_periode_aktif = $koneksi->query($sql_periode_aktif);

                            if ($result_periode_aktif && $result_periode_aktif->num_rows > 0) {
                                $row_periode_aktif = $result_periode_aktif->fetch_assoc();
                                $id_periode_aktif = $row_periode_aktif['id_periode'];
                            ?>
                                <!-- Menampilkan nilai kriteria untuk setiap alternatif -->
                                <?php $alternatif = getAlternatif($koneksi); ?>
                                <?php if (!empty($alternatif)) : ?>
                                    <table id="tabel-nilai-kriteria" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="text-align: center;">No</th>
                                                <th style="text-align: center;">Nama Alternatif</th>
                                                <?php foreach ($kriteria as $kriteria_item) : ?>
                                                    <th style="text-align: center;" title="<?= $kriteria_item['nama_kriteria'] ?>"><?= $kriteria_item['kode_kriteria'] ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Persiapan menampilkan data
                                            $no = 1;
                                            foreach ($alternatif as $alternatif_item) : ?>
                                                <tr>
                                                    <td style="text-align: center;"><?= $no++ ?></td>
                                                    <td style="text-align: left;"><?= $alternatif_item['nama_alternatif'] ?></td>
                                                    <?php foreach ($kriteria as $kriteria_item) : ?>
                                                        <!-- Menampilkan nilai subkriteria untuk setiap alternatif -->
                                                        <?php
                                                        $id_kriteria = $kriteria_item['id_kriteria'];
                                                        $id_alternatif = $alternatif_item['id_alternatif'];
                                                        // Query untuk mendapatkan nilai subkriteria dari tabel penilaian berdasarkan id kriteria dan id alternatif
                                                        $sql_nilai_subkriteria = "SELECT subkriteria_nilai, subkriteria_keterangan 
                                                                                    FROM penilaian 
                                                                                    JOIN subkriteria ON penilaian.subkriteria_id = subkriteria.subkriteria_id 
                                                                                    JOIN periode ON penilaian.id_periode = periode.id_periode
                                                                                    WHERE penilaian.id_kriteria = $id_kriteria AND penilaian.id_alternatif = $id_alternatif AND periode.status_periode = 'Aktif'";
                                                        $result_nilai_subkriteria = $koneksi->query($sql_nilai_subkriteria);

                                                        // Jika query berhasil dieksekusi dan ada data penilaian
                                                        if ($result_nilai_subkriteria && $result_nilai_subkriteria->num_rows > 0) {
                                                            // Ambil data nilai subkriteria
                                                            $nilai_subkriteria = $result_nilai_subkriteria->fetch_assoc();
                                                            $nilai = $nilai_subkriteria['subkriteria_nilai'];
                                                            $nama_subkriteria = $nilai_subkriteria['subkriteria_keterangan'];
                                                        } else {
                                                            // Jika tidak ada data penilaian, berikan nilai default
                                                            $nilai = "-";
                                                            $nama_subkriteria = "Tidak ada data";
                                                        }
                                                        ?>
                                                        <!-- Tambahkan title dengan nama subkriteria -->
                                                        <td style="text-align: center;" title="<?= $nama_subkriteria ?>"><?= $nilai ?></td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th style="text-align: center;"></th>
                                                <th style="text-align: center;"></th>
                                                <?php foreach ($kriteria as $kriteria_item) : ?>
                                                    <th style="text-align: center;"><?= $kriteria_item['kode_kriteria'] ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="text-align: center;">Nilai Minimal</td>
                                                <?php foreach ($kriteria as $kriteria_item) : ?>
                                                    <?php $min_value = getMinValue($koneksi, $kriteria_item['id_kriteria'], $id_periode_aktif); ?>
                                                    <td style="text-align: center;"><?= $min_value ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="text-align: center;">Nilai Maksimal</td>
                                                <?php foreach ($kriteria as $kriteria_item) : ?>
                                                    <?php $max_value = getMaxValue($koneksi, $kriteria_item['id_kriteria'], $id_periode_aktif); ?>
                                                    <td style="text-align: center;"><?= $max_value ?></td>
                                                <?php endforeach; ?>

                                            </tr>
                                        </tfoot>
                                    </table>
                                <?php else : ?>
                                    <p>Tidak ada data alternatif.</p>
                                <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- AKHIR TABEL NILAI KRITERIA UNTUK SETIAP ALTERNATIF -->

                <!-- AWAL TABEL NILAI UTILITY -->
                <div class="container-perhitungan">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Nilai utility</b></span>
                        </div>
                        <div class="card-body">
                            <!-- Menampilkan daftar kriteria -->
                            <?php $alternatif = getAlternatif($koneksi); ?>
                            <?php if (!empty($alternatif)) : ?>
                                <table id="tabel-nilai-utility" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: left;">Nama Alternatif</th>
                                            <?php foreach ($kriteria as $kriteria_item) : ?>
                                                <th style="text-align: center;"><?= $kriteria_item['kode_kriteria'] ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Persiapan menampilkan data
                                        $no = 1;
                                        foreach ($alternatif as $alternatif_item) :
                                            // Memanggil nilai utility untuk setiap alternatif
                                        ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td style="text-align: left;"><?= $alternatif_item['nama_alternatif'] ?></td>
                                                <?php foreach ($kriteria as $kriteria_item) : ?>
                                                    <!-- Hitung nilai utilitas untuk setiap kriteria -->
                                                    <?php
                                                    $id_kriteria = $kriteria_item['id_kriteria'];
                                                    $id_alternatif = $alternatif_item['id_alternatif'];
                                                    // Query untuk mendapatkan nilai subkriteria dari tabel penilaian berdasarkan id kriteria dan id alternatif
                                                    $sql_nilai_subkriteria = "SELECT subkriteria_nilai 
                                                                            FROM penilaian 
                                                                            JOIN subkriteria ON penilaian.subkriteria_id = subkriteria.subkriteria_id 
                                                                            WHERE penilaian.id_kriteria = $id_kriteria AND penilaian.id_alternatif = $id_alternatif AND penilaian.id_periode = $id_periode_aktif";
                                                    $result_nilai_subkriteria = $koneksi->query($sql_nilai_subkriteria);

                                                    // Jika query berhasil dieksekusi dan ada data penilaian
                                                    if ($result_nilai_subkriteria && $result_nilai_subkriteria->num_rows > 0) {
                                                        // Ambil data nilai subkriteria
                                                        $nilai_subkriteria = $result_nilai_subkriteria->fetch_assoc();
                                                        $subkriteria_nilai = $nilai_subkriteria['subkriteria_nilai'];
                                                    } else {
                                                        // Jika tidak ada data penilaian, berikan nilai default
                                                        $subkriteria_nilai = "-";
                                                    }

                                                    $min_value = getMinValue($koneksi, $id_kriteria, $id_periode_aktif); // Mendapatkan nilai minimal
                                                    $max_value = getMaxValue($koneksi, $id_kriteria, $id_periode_aktif); // Mendapatkan nilai maksimal
                                                    $jenis_kriteria = $kriteria_item['jenis_kriteria']; // Jenis kriteria (benefit atau cost)

                                                    // Hitung nilai utility menggunakan fungsi hitungNilaiUtility
                                                    $utility = hitungNilaiUtility($jenis_kriteria, $subkriteria_nilai, $min_value, $max_value);
                                                    ?>
                                                    <td style="text-align: center;">
                                                        <?php
                                                        if ($utility === '-') {
                                                            echo '-';
                                                        } else {
                                                            echo number_format($utility, 2);
                                                        }
                                                        ?>
                                                    </td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Nama Alternatif</th>
                                            <?php foreach ($kriteria as $kriteria_item) : ?>
                                                <th style="text-align: center;"><?= $kriteria_item['kode_kriteria'] ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </tfoot>
                                </table>
                            <?php else : ?>
                                <p>Tidak ada Perhitungan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- AKHIR TABEL NILAI UTILITY -->

                <!-- AWAL TABEL NILAI AKHIR METODE SMART -->
                <div class="container-perhitungan">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Nilai akhir metode SMART</b></span>
                        </div>
                        <div class="card-body">
                            <!-- Menampilkan daftar alternatif -->
                            <?php $alternatif = getAlternatif($koneksi); ?>
                            <?php if (!empty($alternatif)) : ?>
                                <table id="tabel-nilai-akhir" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center; width: 1%;">No</th>
                                            <th style="text-align: center; width: 35%;">Nama Alternatif</th>
                                            <th style="text-align: center; width: 25%;">Jenis Pekerjaan</th>
                                            <th style="text-align: center; width: 25%;">Hasil Akhir</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Persiapan menampilkan data
                                        $no = 1;
                                        foreach ($alternatif as $alternatif_item) : ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td style="text-align: left;"><?= $alternatif_item['nama_alternatif'] ?></td>
                                                <td style="text-align: left;"><?= $alternatif_item['jenis_pekerjaan'] ?></td>
                                                <?php
                                                $id_alternatif = $alternatif_item['id_alternatif'];
                                                $nilai_akhir = hitungNilaiAkhir($kriteria, $alternatif, $koneksi, $id_periode_aktif);
                                                ?>
                                                <td style="text-align: center;">
                                                    <?php echo isset($nilai_akhir[$id_alternatif]) && $nilai_akhir[$id_alternatif] != 0 ? number_format($nilai_akhir[$id_alternatif], 2) : '0'; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Nama Alternatif</th>
                                            <th style="text-align: center;">Jenis Pekerjaan</th>
                                            <th style="text-align: center;">Hasil Akhir</th>
                                        </tr>
                                    </tfoot>

                                </table>
                            <?php else : ?>
                                <p>Tidak ada Perhitungan.</p>
                            <?php endif; ?>
                        <?php
                            } else {
                                echo "Tidak ada periode aktif.";
                            }
                        ?>
                        </div>
                    </div>
                </div>
                <!-- AKHIR TABEL NILAI AKHIR METODE SMART -->
            </div>
        </section>
        <!-- END SECTION -->

        <script src="//code.jquery.com/jquery-3.7.1.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="//cdn.datatables.net/2.0.2/js/dataTables.js"></script>
        <script src="//cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
        <script src="../assets/js/script.js"></script>
        <script src="../bootstrap-5.3.3-dist/js/bootstrap.min.js"></script>

        <script>
            // Inisialisasi DataTable
            $(document).ready(function() {
                $('#tabel-normalisasi-bobot, #tabel-nilai-kriteria, #tabel-nilai-utility, #tabel-nilai-akhir').DataTable();
            });
        </script>
        <script>
            // Fungsi untuk mengisi nilai input periode aktif
            function isiNilaiPeriodeAktif() {
                <?php
                // Koneksi ke database
                $koneksi = connectDB();

                // Query untuk mengambil tahun dan bulan periode yang aktif
                $sql_periode_aktif = "SELECT tahun_periode, bulan_periode FROM periode WHERE status_periode = 'Aktif'";
                $result_periode_aktif = $koneksi->query($sql_periode_aktif);

                // Periksa apakah query berhasil dan hasilnya tidak kosong
                if ($result_periode_aktif && $result_periode_aktif->num_rows > 0) {
                    $row_periode_aktif = $result_periode_aktif->fetch_assoc();
                    $tahun_periode = $row_periode_aktif['tahun_periode'];
                    $bulan_periode = $row_periode_aktif['bulan_periode'];
                    echo "var periodeAktif = 'Periode: $tahun_periode $bulan_periode';";
                } else {
                    echo "var periodeAktif = 'Tidak ada periode aktif';";
                }
                ?>

                // Isi nilai input periode aktif dengan informasi yang diperoleh dari database
                document.getElementById('perhitungan-aktif').value = periodeAktif;
            }

            // Panggil fungsi saat halaman dimuat
            window.onload = isiNilaiPeriodeAktif;
        </script>
    </body>

    </html>

<?php
} else {
    header("Location: ../index.php");
    exit();
}
?>
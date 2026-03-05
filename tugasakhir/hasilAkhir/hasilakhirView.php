<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama'])) {

    // Memanggil Koneksi Database
    require_once "../assets/koneksi.php";
    $koneksi = connectDB(); // Menggunakan fungsi connectDB() untuk mendapatkan koneksi database

    require_once "../perhitungan/perhitunganAksi.php";
    // Mendapatkan ID periode aktif
    $sql_periode_aktif = "SELECT id_periode FROM periode WHERE status_periode = 'Aktif'";
    $result_periode_aktif = $koneksi->query($sql_periode_aktif);
    if ($result_periode_aktif && $result_periode_aktif->num_rows > 0) {
        $row_periode_aktif = $result_periode_aktif->fetch_assoc();
        $id_periode_aktif = $row_periode_aktif['id_periode'];
    }

    // Mendapatkan data alternatif
    $alternatif = getAlternatif($koneksi);

    // Mendapatkan data kriteria
    $kriteria = getKriteria($koneksi);

    // Memanggil fungsi hitungNilaiAkhir dengan ID periode aktif
    $nilai_akhir = hitungNilaiAkhir($kriteria, $alternatif, $koneksi, $id_periode_aktif);

    // Memanggil fungsi berikanPeringkat untuk memberikan peringkat pada setiap alternatif
    $alternatif_dengan_peringkat = berikanPeringkat($nilai_akhir, $alternatif);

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
            <div class="text">Data Hasil Akhir
                <div class="container-hasil">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Daftar Hasil Akhir - Periode
                                    <?php
                                    // Ambil tahun dan bulan periode yang aktif dari database
                                    $sql = "SELECT tahun_periode, bulan_periode FROM periode WHERE status_periode = 'Aktif'";
                                    $result = $koneksi->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        $row = $result->fetch_assoc();
                                        echo $row['tahun_periode'] . ' ' . $row['bulan_periode'];
                                    } else {
                                        echo "Tidak ada periode aktif";
                                    }
                                    ?>
                                </b></span>
                        </div>
                        <div class="card-body">
                            <!-- Button Cetak -->
                            <div class="periode-cetak">
                                <label for="selectPeriode" class="form-label">Pilih Periode Cetak:</label>
                                <select class="form-select" id="selectPeriode">
                                    <!-- Opsi pilihan periode disini -->
                                    <?php
                                    // Query untuk mendapatkan daftar periode
                                    $sql_periode = "SELECT id_periode, tahun_periode, bulan_periode, status_periode FROM periode";
                                    $result_periode = $koneksi->query($sql_periode);
                                    if ($result_periode && $result_periode->num_rows > 0) {
                                        while ($row_periode = $result_periode->fetch_assoc()) {
                                            $periode_label = $row_periode['tahun_periode'] . " " . $row_periode['bulan_periode'];
                                            if ($row_periode['status_periode'] == 'Aktif') {
                                                // Tandai periode yang aktif sebagai yang dipilih dan tambahkan kata (Aktif)
                                                $periode_label .= " (Aktif)";
                                                echo "<option value='" . $row_periode['id_periode'] . "' selected>" . $periode_label . "</option>";
                                            } else {
                                                echo "<option value='" . $row_periode['id_periode'] . "'>" . $periode_label . "</option>";
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                                <button type="button" id="btnCetakData" class="btn btn-success">
                                    <div class="fa-solid fa-print"></div><span> Cetak Data</span>
                                </button>
                            </div>
                            <!-- Menampilkan daftar hasil akhir -->
                            <?php if (!empty($alternatif_dengan_peringkat)) : ?>
                                <table id="example" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center; width:645px;">Nama Karyawan Kontrak</th>
                                            <th style="text-align: center;">Jenis Pekerjaan</th>
                                            <th style="text-align: center;">Hasil Akhir</th>
                                            <th style="text-align: center;">Peringkat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Persiapan menampilkan data
                                        $no = 1;
                                        foreach ($alternatif_dengan_peringkat as $alternatif_item) : ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td style="text-align: left;"><?= $alternatif_item['nama_alternatif'] ?></td>
                                                <td style="text-align: left;"><?= $alternatif_item['jenis_pekerjaan'] ?></td>
                                                <?php
                                                $id_alternatif = $alternatif_item['id_alternatif'];
                                                ?>
                                                <td style="text-align: center;">
                                                    <?php echo isset($nilai_akhir[$id_alternatif]) && $nilai_akhir[$id_alternatif] != 0 ? round($nilai_akhir[$id_alternatif] * 100) : '0'; ?>
                                                </td>
                                                <td style="text-align: center;">
                                                    <?= isset($alternatif_item['peringkat']) && $nilai_akhir[$id_alternatif] != 0 ? $alternatif_item['peringkat'] : '-' ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Nama Karyawan Kontrak</th>
                                            <th style="text-align: center;">Jenis Pekerjaan</th>
                                            <th style="text-align: center;">Hasil Akhir</th>
                                            <th style="text-align: center;">Peringkat</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            <?php else : ?>
                                <p>Tidak ada hasil akhir.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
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
            new DataTable('#example');
        </script>
        <script>
// Ketika dokumen siap
$(document).ready(function() {
    // Ketika tombol cetak data diklik
    $("#btnCetakData").click(function() {
        // Mendapatkan nilai ID periode yang dipilih
        var periodeValue = $("#selectPeriode").val();
        var selectedOptionText = $("#selectPeriode option:selected").text();
        var tahunBulan = selectedOptionText.split(" ");
        var tahun = tahunBulan[0];
        var bulan = tahunBulan[1];
        // Mengarahkan ke halaman hasilakhirCetak.php dengan menyertakan tahun dan bulan periode dalam URL
        window.location.href = "hasilakhirCetak.php?tahun_periode=" + tahun + "&bulan_periode=" + bulan;
    });
});

        </script>
    </body>

    </html>

<?php
} else {
    header("Location: ../index.php");
    exit();
}
?>
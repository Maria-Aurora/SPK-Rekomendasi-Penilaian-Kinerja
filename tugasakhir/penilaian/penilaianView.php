<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama']) && $_SESSION['level'] !== 'admin') {

    // Memanggil Koneksi Database
    require_once "../assets/koneksi.php";
    $koneksi = connectDB(); // Menggunakan fungsi connectDB() untuk mendapatkan koneksi database

    // Fungsi untuk mendapatkan data alternatif
    function getAlternatif($koneksi)
    {
        $sql = "SELECT a.id_alternatif, a.nama_alternatif, a.jenis_pekerjaan 
                FROM alternatif a 
                JOIN periode p ON a.tahun_terakhir = p.tahun_periode 
                WHERE p.status_periode = 'Aktif'";
        $result = $koneksi->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $alternatif[] = $row;
            }
            return $alternatif;
        } else {
            return [];
        }
    }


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
            <div class="text">Data Penilaian
                <div class="container-penilaian">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Daftar Data Penilaian - Periode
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
                            <!-- Menampilkan daftar alternatif -->
                            <?php $alternatif = getAlternatif($koneksi); ?>
                            <?php if (!empty($alternatif)) : ?>
                                <table id="example" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="small-column1" style="text-align: center;">No</th>
                                            <th style="text-align: center; width:950px;">Nama Karyawan Kontrak</th>
                                            <th style="text-align: center; width:50px;">Jenis Pekerjaan</th>
                                            <th class="small-column2" style="text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Ambil data kriteria dari database
                                        $sql_kriteria = "SELECT * FROM kriteria";
                                        $result_kriteria = $koneksi->query($sql_kriteria);

                                        // Cek jika query berhasil dan hasilnya tidak kosong
                                        if ($result_kriteria && $result_kriteria->num_rows > 0) {
                                            // Ambil data subkriteria dari database
                                            $sql_subkriteria = "SELECT * FROM subkriteria";
                                            $result_subkriteria = $koneksi->query($sql_subkriteria);

                                            // Cek jika query subkriteria berhasil dan hasilnya tidak kosong
                                            if ($result_subkriteria && $result_subkriteria->num_rows > 0) {
                                                // Ambil data periode yang sedang aktif
                                                $sql_periode_aktif = "SELECT id_periode FROM periode WHERE status_periode = 'Aktif'";
                                                $result_periode_aktif = $koneksi->query($sql_periode_aktif);

                                                // Jika query berhasil dan hasilnya tidak kosong
                                                if ($result_periode_aktif && $result_periode_aktif->num_rows > 0) {
                                                    // Ambil ID periode yang sedang aktif
                                                    $row_periode_aktif = $result_periode_aktif->fetch_assoc();
                                                    $id_periode_aktif = $row_periode_aktif['id_periode'];
                                                    // Loop untuk setiap item alternatif
                                                    // Persiapan menampilkan data
                                                    $no = 1;
                                                    foreach ($alternatif as $alternatif_item) : ?>
                                                        <tr>
                                                            <td style="text-align: center;"><?= $no++ ?></td>
                                                            <td style="text-align: left;"><?= $alternatif_item['nama_alternatif'] ?></td>
                                                            <td style="text-align: center;"><?= $alternatif_item['jenis_pekerjaan'] ?></td>
                                                            <?php
                                                            // Mendefinisikan variabel untuk menampung nilai id_alternatif dari array $alternatif_item
                                                            $id_alternatif = $alternatif_item['id_alternatif'];

                                                            // Query untuk mengecek apakah sudah ada id_penilaian untuk alternatif saat ini
                                                            $sql_cek_penilaian = "SELECT id_penilaian FROM penilaian WHERE id_alternatif = '$id_alternatif' AND id_periode = '$id_periode_aktif'";
                                                            $result_cek_penilaian = $koneksi->query($sql_cek_penilaian);

                                                            // Jika query berhasil dieksekusi dan ada data penilaian
                                                            if ($result_cek_penilaian && $result_cek_penilaian->num_rows > 0) {
                                                                // Ambil data penilaian
                                                                $penilaian = $result_cek_penilaian->fetch_assoc();
                                                                $id_penilaian = $penilaian['id_penilaian'];

                                                                // Tombol aksi menjadi "Ubah"
                                                                echo '  <td style="text-align: center;">
                                                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUbah' . $id_alternatif . '"><i class="fa-regular fa-edit"></i> Ubah</a>
                                                                    </td>';
                                                            } else {
                                                                // Tombol aksi tetap "Masukkan"
                                                                echo '  <td style="text-align: center;">
                                                                        <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah' . $id_alternatif . '"><i class="fa-solid fa-plus"></i> Masukkan</a>
                                                                    </td>';
                                                            }
                                                            ?>
                                                        </tr>

                                                        <?php
                                                        // Ambil tahun dan bulan periode yang aktif dari database
                                                        $sql_periode_aktif = "SELECT id_periode, tahun_periode, bulan_periode FROM periode WHERE status_periode = 'Aktif'";
                                                        $result_periode_aktif = $koneksi->query($sql_periode_aktif);

                                                        if ($result_periode_aktif && $result_periode_aktif->num_rows > 0) {
                                                            $row_periode_aktif = $result_periode_aktif->fetch_assoc();
                                                            $id_periode_aktif = $row_periode_aktif['id_periode'];
                                                            $tahun_periode_aktif = $row_periode_aktif['tahun_periode'];
                                                            $bulan_periode_aktif = $row_periode_aktif['bulan_periode'];

                                                            // Tampilkan modal penilaian hanya jika periode yang aktif sesuai dengan periode penilaian saat ini
                                                            if ($row['tahun_periode'] == $tahun_periode_aktif && $row['bulan_periode'] == $bulan_periode_aktif) {
                                                        ?>

                                                                <!-- Awal Modal Ubah -->
                                                                <div class="modal fade modal-lg" id="modalUbah<?= $alternatif_item['id_alternatif'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <!-- Judul modal disesuaikan dengan nama karyawan kontrak -->
                                                                                <h5 class="modal-title" id="staticBackdropLabel">
                                                                                    <span style="margin-left: 205px;">Ubah Data Penilaian Karyawan Kontrak</span><br>
                                                                                    <small>Nama: <?= $alternatif_item['nama_alternatif'] ?></small><br>
                                                                                    <small>Jenis Pekerjaan: <?= $alternatif_item['jenis_pekerjaan'] ?></small>
                                                                                </h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <!-- Form untuk mengubah data penilaian -->
                                                                            <form class="row g-3" method="POST" action="penilaianAksi.php">
                                                                                <!-- Input hidden untuk menyimpan id_alternatif -->
                                                                                <input type="hidden" name="id_alternatif" value="<?= $alternatif_item['id_alternatif'] ?>">
                                                                                <input type="hidden" name="id_periode" value="<?= $row_periode_aktif['id_periode'] ?>">
                                                                                <!-- Bagian tubuh modal -->
                                                                                <div class="row g-3 modal-body">
                                                                                    <?php
                                                                                    // Koneksi ke database
                                                                                    $koneksi = connectDB();
                                                                                    // Query untuk mengambil semua id_kriteria yang unik dari tabel kriteria
                                                                                    $sql_kriteria = "SELECT DISTINCT id_kriteria, nama_kriteria FROM kriteria";
                                                                                    $result_kriteria = $koneksi->query($sql_kriteria);
                                                                                    // Periksa apakah query berhasil dan hasilnya tidak kosong
                                                                                    if ($result_kriteria && $result_kriteria->num_rows > 0) {
                                                                                        // Loop melalui setiap baris hasil query untuk kriteria
                                                                                        while ($row_kriteria = $result_kriteria->fetch_assoc()) {
                                                                                            $id_kriteria = $row_kriteria['id_kriteria'];
                                                                                            $nama_kriteria = $row_kriteria['nama_kriteria'];

                                                                                            // Ambil nilai penilaian sebelumnya untuk kriteria ini
                                                                                            $sql_penilaian = "SELECT subkriteria_id FROM penilaian WHERE id_alternatif = {$alternatif_item['id_alternatif']} AND id_kriteria = $id_kriteria AND id_periode = $id_periode_aktif";
                                                                                            $result_penilaian = $koneksi->query($sql_penilaian);
                                                                                            $penilaian = $result_penilaian->fetch_assoc();
                                                                                            $nilai_sebelumnya = $penilaian ? $penilaian['subkriteria_id'] : '';
                                                                                    ?>
                                                                                            <!-- Label untuk setiap kriteria dan dropdown select untuk subkriteria -->
                                                                                            <div class="col-md-4">
                                                                                                <label for="<?= $nama_kriteria ?>" class="form-label"><?= $nama_kriteria ?></label>
                                                                                                <select title="Silakan pilih" name="subkriteria[<?= $id_kriteria ?>]" class="form-select" id="<?= $nama_kriteria ?>" required>
                                                                                                    <?php
                                                                                                    // Tentukan apakah harus menetapkan opsi "--Pilih subkriteria--" sebagai yang terpilih secara default
                                                                                                    $selected_default = empty($nilai_sebelumnya) ? 'selected' : '';

                                                                                                    // Opsi untuk subkriteria
                                                                                                    echo "<option value='' disabled $selected_default>--Pilih subkriteria--</option>";

                                                                                                    // Query untuk mengambil semua subkriteria_keterangan berdasarkan id_kriteria saat ini
                                                                                                    $sql_subkriteria = "SELECT subkriteria_id, subkriteria_keterangan, subkriteria_nilai FROM subkriteria WHERE id_kriteria = $id_kriteria";
                                                                                                    $result_subkriteria = $koneksi->query($sql_subkriteria);

                                                                                                    // Periksa apakah query subkriteria berhasil dan hasilnya tidak kosong
                                                                                                    if ($result_subkriteria && $result_subkriteria->num_rows > 0) {
                                                                                                        // Loop melalui setiap baris hasil query untuk subkriteria
                                                                                                        while ($row_subkriteria = $result_subkriteria->fetch_assoc()) {
                                                                                                            $subkriteria_id = $row_subkriteria['subkriteria_id'];
                                                                                                            $subkriteria_keterangan = $row_subkriteria['subkriteria_keterangan'];
                                                                                                            $subkriteria_nilai = $row_subkriteria['subkriteria_nilai'];
                                                                                                            // Tentukan apakah subkriteria ini dipilih sebelumnya
                                                                                                            $selected = ($subkriteria_id == $nilai_sebelumnya) ? 'selected' : '';
                                                                                                    ?>
                                                                                                            <!-- Opsi untuk setiap subkriteria -->
                                                                                                            <option value="<?= $subkriteria_id ?>" <?= $selected ?> <?php if (!empty($subkriteria_keterangan)) echo 'title="' . $subkriteria_keterangan . '"'; ?>>
                                                                                                                <?php
                                                                                                                // Mendefinisikan panjang maksimum teks sebelum elipsis ditambahkan
                                                                                                                $max_length = 79;

                                                                                                                // Memeriksa apakah teks lebih panjang dari panjang maksimum yang diizinkan
                                                                                                                if (strlen($subkriteria_keterangan) > $max_length) {
                                                                                                                    // Jika ya, potong teks dan tambahkan elipsis
                                                                                                                    $subkriteria_keterangan_display = substr($subkriteria_keterangan, 0, $max_length) . '...';
                                                                                                                } else {
                                                                                                                    // Jika tidak, gunakan teks lengkap
                                                                                                                    $subkriteria_keterangan_display = $subkriteria_keterangan;
                                                                                                                }

                                                                                                                // Menampilkan teks
                                                                                                                echo $subkriteria_keterangan_display;
                                                                                                                ?> - <?= $subkriteria_nilai ?>
                                                                                                            </option>
                                                                                                    <?php
                                                                                                        }
                                                                                                    } else {
                                                                                                        // Jika tidak ada subkriteria yang ditemukan, berikan pesan bahwa tidak ada subkriteria
                                                                                                        echo "<option value='' disabled selected>Tidak ada subkriteria</option>";
                                                                                                    }
                                                                                                    ?>
                                                                                                </select>
                                                                                            </div>
                                                                                    <?php
                                                                                        }
                                                                                    } else {
                                                                                        // Jika tidak ada kriteria yang ditemukan, berikan pesan bahwa tidak ada kriteria
                                                                                        echo "Tidak ada kriteria";
                                                                                    }
                                                                                    ?>
                                                                                </div>
                                                                                <!-- Bagian footer modal -->
                                                                                <div class="modal-footer">
                                                                                    <!-- Tombol untuk mereset nilai menjadi "Pilih subkriteria" -->
                                                                                    <button type="button" class="btn btn-warning resetBtn" data-modalid="<?= $alternatif_item['id_alternatif'] ?>"><i class="fa-solid fa-rotate-right"></i> Reset Pilihan</button>
                                                                                    <!-- Tombol untuk menyimpan perubahan -->
                                                                                    <button type="submit" class="btn btn-primary" name="bubah"><i class="fa-regular fa-save"></i> Simpan Perubahan</button>
                                                                                    <!-- Tombol untuk keluar dari modal -->
                                                                                    <button type="reset" value="reset" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- Akhir Modal Ubah -->

                                                                <!-- Awal Modal Tambah -->
                                                                <div class="modal fade modal-lg" id="modalTambah<?= $alternatif_item['id_alternatif'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <!-- Judul modal disesuaikan dengan nama karyawan kontrak -->
                                                                                <h5 class="modal-title" id="staticBackdropLabel">
                                                                                    <span style="margin-left: 190px;">Tambah Data Penilaian Karyawan Kontrak</span><br>
                                                                                    <small>Nama: <?= $alternatif_item['nama_alternatif'] ?></small><br>
                                                                                    <small>Jenis Pekerjaan: <?= $alternatif_item['jenis_pekerjaan'] ?></small>
                                                                                </h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <form class="row g-3" method="POST" action="penilaianAksi.php">
                                                                                <input type="hidden" name="id_alternatif" value="<?= $alternatif_item['id_alternatif'] ?>">
                                                                                <input type="hidden" name="id_periode" value="<?= $row_periode_aktif['id_periode'] ?>">
                                                                                <div class="row g-3 modal-body">
                                                                                    <?php
                                                                                    $koneksi = connectDB();
                                                                                    // Query untuk mengambil semua id_kriteria yang unik dari tabel kriteria
                                                                                    $sql_kriteria = "SELECT DISTINCT id_kriteria, nama_kriteria FROM kriteria";
                                                                                    $result_kriteria = $koneksi->query($sql_kriteria);
                                                                                    // Periksa apakah query berhasil dan hasilnya tidak kosong
                                                                                    if ($result_kriteria && $result_kriteria->num_rows > 0) {
                                                                                        // Loop melalui setiap baris hasil query untuk kriteria
                                                                                        while ($row_kriteria = $result_kriteria->fetch_assoc()) {
                                                                                            $id_kriteria = $row_kriteria['id_kriteria'];
                                                                                            $nama_kriteria = $row_kriteria['nama_kriteria'];
                                                                                    ?>
                                                                                            <!-- Label untuk setiap kriteria -->
                                                                                            <div class="col-md-4">
                                                                                                <label for="<?= $nama_kriteria ?>" class="form-label"><?= $nama_kriteria ?></label>
                                                                                                <!-- Dropdown select untuk subkriteria -->
                                                                                                <select title="Silakan pilih" name="subkriteria[<?= $id_kriteria ?>]" class="form-select" id="subkriteria_<?= $id_kriteria ?>" required>
                                                                                                    <?php
                                                                                                    // Query untuk mengambil semua subkriteria_keterangan berdasarkan id_kriteria saat ini
                                                                                                    $sql_subkriteria = "SELECT subkriteria_id, subkriteria_keterangan, subkriteria_nilai FROM subkriteria WHERE id_kriteria = $id_kriteria";
                                                                                                    $result_subkriteria = $koneksi->query($sql_subkriteria);
                                                                                                    // Periksa apakah query subkriteria berhasil dan hasilnya tidak kosong
                                                                                                    if ($result_subkriteria && $result_subkriteria->num_rows > 0) {
                                                                                                        echo "<option value='' disabled selected>--Pilih Subkriteria--</option>";
                                                                                                        // Loop melalui setiap baris hasil query untuk subkriteria
                                                                                                        while ($row_subkriteria = $result_subkriteria->fetch_assoc()) {
                                                                                                            $subkriteria_id = $row_subkriteria['subkriteria_id'];
                                                                                                            $subkriteria_keterangan = $row_subkriteria['subkriteria_keterangan'];
                                                                                                            $subkriteria_nilai = $row_subkriteria['subkriteria_nilai'];

                                                                                                    ?>
                                                                                                            <!-- Opsi untuk setiap subkriteria -->
                                                                                                            <option value="<?= $subkriteria_id ?>" <?= $selected ?> <?php if (!empty($subkriteria_keterangan)) echo 'title="' . $subkriteria_keterangan . '"'; ?>>
                                                                                                                <?php
                                                                                                                // Mendefinisikan panjang maksimum teks sebelum elipsis ditambahkan
                                                                                                                $max_length = 79;

                                                                                                                // Memeriksa apakah teks lebih panjang dari panjang maksimum yang diizinkan
                                                                                                                if (strlen($subkriteria_keterangan) > $max_length) {
                                                                                                                    // Jika ya, potong teks dan tambahkan elipsis
                                                                                                                    $subkriteria_keterangan_display = substr($subkriteria_keterangan, 0, $max_length) . '...';
                                                                                                                } else {
                                                                                                                    // Jika tidak, gunakan teks lengkap
                                                                                                                    $subkriteria_keterangan_display = $subkriteria_keterangan;
                                                                                                                }

                                                                                                                // Menampilkan teks
                                                                                                                echo $subkriteria_keterangan_display;
                                                                                                                ?> - <?= $subkriteria_nilai ?>
                                                                                                            </option>
                                                                                                    <?php
                                                                                                        }
                                                                                                    } else {
                                                                                                        // Jika tidak ada subkriteria yang ditemukan, berikan pesan bahwa tidak ada subkriteria
                                                                                                        echo "<option value='' disabled selected>Tidak ada subkriteria</option>";
                                                                                                    }
                                                                                                    ?>
                                                                                                </select>
                                                                                            </div>
                                                                                    <?php
                                                                                        }
                                                                                    } else {
                                                                                        // Jika tidak ada kriteria yang ditemukan, berikan pesan bahwa tidak ada kriteria
                                                                                        echo "Tidak ada kriteria";
                                                                                    }
                                                                                    ?>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="submit" class="btn btn-primary" name="bsimpan"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                                                                                    <button type="reset" value="reset" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- Akhir Modal Tambah -->
                                                        <?php
                                                            }
                                                        } else {
                                                            // Tidak ada periode aktif, tidak menampilkan modal
                                                            echo "Tidak ada periode aktif";
                                                        }
                                                        ?>
                                            <?php
                                                    endforeach;
                                                } else {
                                                    echo "Tidak ada data subkriteria.";
                                                }
                                            } else {
                                                echo "Tidak ada data kriteria.";
                                            }
                                            ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Nama Karyawan Kontrak</th>
                                            <th style="text-align: center;">Aksi</th>
                                        </tr>
                                    </tfoot>
                                <?php
                                        } else {
                                            // Jika tidak ada periode aktif
                                            echo "<tr><td colspan='4' style='text-align:center;'>Tidak ada periode aktif</td></tr>";
                                        }
                                ?>
                                </table>
                            <?php else : ?>
                                <p>Tidak ada alternatif.</p>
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
            // Fungsi untuk mereset pilihan pada modal ubah
            function resetPilihan(button) {
                // Temukan modal yang mengandung tombol
                var modal = button.closest('.modal');
                // Temukan semua elemen select di dalam modal
                var selects = modal.querySelectorAll('select');
                // Atur nilai semua select menjadi default ('')
                selects.forEach(function(select) {
                    select.value = '';
                });
                // Atur nilai opsi '--Pilih subkriteria--' menjadi terpilih
                selects.forEach(function(select) {
                    var option = select.querySelector('option[value=""]');
                    option.selected = true;
                });
            }

            // Menambahkan event listener untuk klik tombol reset
            document.querySelectorAll('.resetBtn').forEach(function(button) {
                button.addEventListener('click', function() {
                    resetPilihan(this);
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
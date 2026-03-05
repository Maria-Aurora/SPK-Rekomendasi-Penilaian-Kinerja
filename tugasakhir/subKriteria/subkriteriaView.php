<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama'])) {

    // Memanggil Koneksi Database
    require_once "../assets/koneksi.php";

    // Fungsi untuk mendapatkan data subkriteria berdasarkan ID kriteria
    function getSubkriteria($id_kriteria)
    {
        $koneksi = connectDB();
        if (!$koneksi) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }

        $sql = "SELECT id_kriteria, subkriteria_id, subkriteria_keterangan, subkriteria_nilai FROM subkriteria WHERE id_kriteria = $id_kriteria";
        $result = $koneksi->query($sql);

        if (!$result) {
            die("Query SQL gagal: " . $koneksi->error);
        }

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $subkriteria[] = $row;
            }
            return $subkriteria;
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
            <div class="text">Data Subkriteria</div>
            <div class="search-box">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari kriteria...">
            </div>
            <?php
            $koneksi = connectDB();
            $sql_kriteria = "SELECT id_kriteria, nama_kriteria FROM kriteria";
            $result_kriteria = $koneksi->query($sql_kriteria);

            if ($result_kriteria->num_rows > 0) {
                while ($row_kriteria = $result_kriteria->fetch_assoc()) {
                    $id_kriteria = $row_kriteria["id_kriteria"];
                    $nama_kriteria = $row_kriteria["nama_kriteria"];
            ?>
                    <div class="container-subkriteria">
                        <div class="card mt-4">
                            <div class="card-header fa-regular fa-rectangle-list">
                                <span><b><?= $nama_kriteria ?></b></span>
                            </div>
                            <div class="card-body">
                                <?php if ($_SESSION['level'] == 'admin') : ?>
                                    <!-- Menampilkan tautan "Tambah Data" untuk setiap kriteria -->
                                    <!-- Button trigger modal -->
                                    <input type="hidden" name='id_kriteria' value="<?= $row_kriteria["id_kriteria"] ?>">
                                    <button type="submit" value='Tambah Data Subkriteria' class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah<?= $row_kriteria["id_kriteria"] ?>">
                                        <div class="fa-solid fa-plus"></div><span> Tambah Data </span>
                                    </button>
                                <?php endif; ?>
                                <!-- Mendapatkan data subkriteria -->
                                <?php
                                $subkriteria = getSubkriteria($id_kriteria);
                                ?>
                                <!-- Menampilkan data subkriteria dalam tabel -->
                                <table id="example<?= $id_kriteria ?>" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center; width: 945px;">Nama Subkriteria</th>
                                            <th style="text-align: center;">Nilai</th>
                                            <?php if ($_SESSION['level'] == 'admin') : ?>
                                                <th style="text-align: center; width: 200px;">Aksi</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Persiapan menampilkan data
                                        $no = 1;
                                        if (!empty($subkriteria)) {
                                            foreach ($subkriteria as $subkriteria_item) {
                                        ?>
                                                <tr>
                                                    <td style="text-align: center;"><?= $no++ ?></td>
                                                    <td style="text-align: left;"><?= $subkriteria_item['subkriteria_keterangan'] ?></td>
                                                    <td style="text-align: center;"><?= $subkriteria_item['subkriteria_nilai'] ?></td>
                                                    <?php if ($_SESSION['level'] == 'admin') : ?>
                                                        <td>
                                                            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $subkriteria_item['subkriteria_id'] ?>"><i class="fa-regular fa-pen-to-square"></i></a>
                                                            <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $subkriteria_item['subkriteria_id'] ?>"><i class="fa-regular fa-trash-can"></i></a>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                                <!-- Awal Modal Ubah -->
                                                <div class="modal fade modal-lg" id="modalUbah<?= $subkriteria_item['subkriteria_id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="staticBackdropLabel">Ubah Data Subkriteria</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form class="row g-3" method="POST" action="subkriteriaAksi.php">
                                                                <input type="hidden" id="ubah-subkriteria-id" name="subkriteria_id" value="<?= $subkriteria_item['subkriteria_id'] ?>">
                                                                <div class="row g-3 modal-body">
                                                                    <div class="col-md-6">
                                                                        <label for="inputNama" class="form-label">Nama Subkriteria</label>
                                                                        <textarea name="tnama" title="Jika dimulai dengan huruf, maka dimulai dengan huruf kapital" class="form-control nama-subkriteria" id="inputNama" required onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off"><?= $subkriteria_item['subkriteria_keterangan'] ?></textarea>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label for="inputNilai" class="form-label">Nilai</label>
                                                                        <select id="inputNilai" class="form-select" name="tnilai" required>
                                                                            <option value="<?= $subkriteria_item['subkriteria_nilai'] ?>" hidden><?= $subkriteria_item['subkriteria_nilai'] ?></option>
                                                                            <option value="2">2</option>
                                                                            <option value="4">4</option>
                                                                            <option value="6">6</option>
                                                                            <option value="8">8</option>
                                                                            <option value="10">10</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary" name="bubah"><i class="fa-regular fa-floppy-disk"></i> Ubah data</button>
                                                                    <button type="reset" value="reset" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Akhir Modal Ubah -->

                                                <!-- Awal Modal Hapus -->
                                                <div class="modal fade modal-lg" id="modalHapus<?= $subkriteria_item['subkriteria_id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="staticBackdropLabel">Konfirmasi Hapus Data Subkriteria</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form class="row g-3" method="POST" action="subkriteriaAksi.php">
                                                                <input type="hidden" id="hapus-subkriteria-id" name="subkriteria_id" value="<?= $subkriteria_item['subkriteria_id'] ?>">
                                                                <div class="row g-3 modal-body">
                                                                    <h5 class="text-center"> Apakah anda yakin akan menghapus data ini? <br>
                                                                        <span class="text-danger"><?= $subkriteria_item['subkriteria_keterangan'] ?> - <?= $subkriteria_item['subkriteria_nilai'] ?></span>
                                                                    </h5>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary" name="bhapus"><i class="fa-regular fa-trash-can"></i> Ya, hapus saja!</button>
                                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Akhir Modal Hapus -->
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <td colspan='4'>Tidak ada subkriteria untuk kriteria ini.</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Nama Subkriteria</th>
                                            <th style="text-align: center;">Nilai</th>
                                            <?php if ($_SESSION['level'] == 'admin') : ?>
                                                <th style="text-align: center;">Aksi</th>
                                            <?php endif; ?>
                                        </tr>
                                    </tfoot>
                                </table>
                                <!-- Awal Modal Tambah -->
                                <div class="modal fade modal-lg" id="modalTambah<?= $row_kriteria["id_kriteria"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Subkriteria - <?= $row_kriteria["nama_kriteria"] ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form class="row g-3" method="POST" action="subkriteriaAksi.php">
                                                <input type="hidden" name="id_kriteria" value="<?= $row_kriteria["id_kriteria"] ?>">
                                                <div class="row g-3 modal-body">
                                                    <div class="col-md-6">
                                                        <label for="inputNama" class="form-label">Nama Subkriteria</label>
                                                        <textarea name="tnama" class="form-control nama-subkriteria" id="inputNama" title="Jika dimulai dengan huruf, maka dimulai dengan huruf kapital" required onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off"></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="inputNilai" class="form-label">Nilai</label>
                                                        <select id="inputNilai" class="form-select" name="tnilai" required oninvalid="this.setCustomValidity('Nilai belum diisi')" onchange="try{setCustomValidity('')}catch(e){}">
                                                            <option value="" disabled selected>--Pilih Nilai--</option>
                                                            <option value="2">2</option>
                                                            <option value="4">4</option>
                                                            <option value="6">6</option>
                                                            <option value="8">8</option>
                                                            <option value="10">10</option>
                                                        </select>
                                                    </div>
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
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>Tidak ada kriteria.</p>";
            }
            ?>
        </section>
        <!-- END SECTION -->

        <script src="//code.jquery.com/jquery-3.7.1.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="//cdn.datatables.net/2.0.2/js/dataTables.js"></script>
        <script src="//cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.js"></script>
        <script src="../assets/js/script.js"></script>
        <script src="../bootstrap-5.3.3-dist/js/bootstrap.min.js"></script>
        <script>
            <?php
            $result_kriteria = $koneksi->query($sql_kriteria);
            if ($result_kriteria->num_rows > 0) {
                while ($row_kriteria = $result_kriteria->fetch_assoc()) {
                    $id_kriteria = $row_kriteria["id_kriteria"];
                    $nama_kriteria = $row_kriteria["nama_kriteria"];
            ?>
                    // Inisialisasi DataTables hanya jika ada data yang tersedia
                    <?php if (!empty(getSubkriteria($id_kriteria))) { ?>
                        new DataTable('#example<?= $id_kriteria ?>');
                    <?php } ?>
            <?php
                }
            }
            ?>
        </script>
        <script>
            // Temukan semua textarea dengan kelas 'ket-kriteria'
            var textareas = document.querySelectorAll('.nama-subkriteria');

            // Iterasi melalui setiap textarea
            textareas.forEach(function(textarea) {
                // Tambahkan event listener untuk meng-handle perubahan
                textarea.addEventListener('change', function() {
                    var textareaValue = this.value;
                    // Validasi dengan pola tertentu
                    var pattern = /^[A-Z0-9][A-Za-z0-9.- ]*$/;
                    if (!pattern.test(textareaValue)) {
                        this.setCustomValidity("Jika dimulai dengan huruf, maka dimulai dengan huruf kapital");
                    } else {
                        this.setCustomValidity("");
                    }
                });
            });
        </script>
        <script>
            // Fungsi untuk melakukan pencarian kriteria
            function search() {
                var input, filter, cards, i, cardTitle, cardFound;
                input = document.getElementById("searchInput");
                filter = input.value.toUpperCase();

                // Dapatkan semua card
                cards = document.getElementsByClassName("container-subkriteria");

                // Loop melalui semua card
                for (i = 0; i < cards.length; i++) {
                    cardFound = false; // Setel cardFound menjadi false di awal setiap iterasi
                    // Periksa judul kriteria di setiap card
                    var header = cards[i].getElementsByClassName("card-header")[0];
                    if (header) {
                        var title = header.getElementsByTagName("span")[0].textContent.toUpperCase();
                        if (title.indexOf(filter) > -1) {
                            cards[i].style.display = ""; // Tampilkan card jika judul kriteria cocok dengan pencarian
                            cardFound = true; // Setel cardFound menjadi true jika judul kriteria cocok dengan pencarian
                        } else {
                            cards[i].style.display = "none"; // Sembunyikan card jika judul kriteria tidak cocok dengan pencarian
                        }
                    }
                }
            }

            // Tambahkan event listener untuk input pencarian
            document.getElementById("searchInput").addEventListener("input", search);
        </script>
    </body>

    </html>

<?php
} else {
    header("Location: ../index.php");
    exit();
}
?>
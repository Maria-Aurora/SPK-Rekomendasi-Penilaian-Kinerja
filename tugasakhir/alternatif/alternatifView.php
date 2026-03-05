<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama'])) {
    // Misalkan informasi level pengguna disimpan dalam session
    if (isset($_SESSION['level']) && $_SESSION['level'] === 'admin') {
        $margin = '100px'; // Jika level adalah admin, set margin-left ke 100px
    } else {
        $margin = '150px'; // Jika bukan admin, set margin-left ke 150px
    }

    // Memanggil Koneksi Database
    require_once "../assets/koneksi.php";
    $koneksi = connectDB(); // Menggunakan fungsi connectDB() untuk mendapatkan koneksi database

    // Fungsi untuk mendapatkan data kriteria
    function getAlternatif($koneksi)
    {
        $sql = "SELECT id_alternatif, nama_alternatif, jenis_kelamin, alamat_rumah, nomor_hp, jenis_pekerjaan, tahun_mulai, tahun_terakhir FROM alternatif";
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

    // Fungsi untuk mendapatkan daftar tahun periode dari database (distinct)
    function getTahunPeriodeMulai($koneksi)
    {
        $sql = "SELECT DISTINCT tahun_periode FROM periode";
        $result = $koneksi->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $tahun_periode_mulai[] = $row;
            }
            return $tahun_periode_mulai;
        } else {
            return [];
        }
    }

    // Fungsi untuk mendapatkan daftar tahun periode dan bulan periode dari database
    function getTahunPeriodeTerakhir($koneksi)
    {
        $sql = "SELECT tahun_periode, bulan_periode FROM periode";
        $result = $koneksi->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $tahun_periode_terakhir[] = $row;
            }
            return $tahun_periode_terakhir;
        } else {
            return [];
        }
    }

    $tahun_periode_mulai = getTahunPeriodeMulai($koneksi);
    $tahun_periode_terakhir = getTahunPeriodeTerakhir($koneksi);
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
            <div class="text">Data Alternatif
                <div class="container-alternatif">
                    <div class="card mt-4">
                        <div class="card-header fa-regular fa-rectangle-list">
                            <span><b>Daftar Data Alternatif</b></span>
                        </div>
                        <div class="card-body">
                            <?php if ($_SESSION['level'] == 'admin') : ?>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                    <div class="fa-solid fa-plus"></div><span> Tambah Data</span>
                                </button>
                            <?php endif; ?>
                            <!-- Menampilkan daftar alternatif -->
                            <?php $alternatif = getAlternatif($koneksi); ?>
                            <?php if (!empty($alternatif)) : ?>
                                <table id="example" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <?php if ($_SESSION['level'] == 'admin') : ?>
                                                <th style="text-align: center; width: 280px;">Nama Karyawan Kontrak</th>
                                            <?php endif; ?>
                                            <?php if ($_SESSION['level'] == 'user') : ?>
                                                <th style="text-align: center; width: 360px;">Nama Karyawan Kontrak</th>
                                            <?php endif; ?>
                                            <th style="text-align: center; width: 100px;">Jenis Kelamin</th>
                                            <th style="text-align: center; width: 200px;">Alamat Rumah</th>
                                            <th style="text-align: center; width: 150px;">Nomor HP</th>
                                            <th style="text-align: center;">Jenis Pekerjaan</th>
                                            <th style="text-align: center;">Tahun Periode Mulai</th>
                                            <th style="text-align: center;">Tahun Periode Terakhir</th>
                                            <?php if ($_SESSION['level'] == 'admin') : ?>
                                                <th style="text-align: center; width: 200px;">Aksi</th>
                                            <?php endif; ?>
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
                                                <td style="text-align: center;"><?= $alternatif_item['jenis_kelamin'] ?></td>
                                                <td style="text-align: center;"><?= $alternatif_item['alamat_rumah'] ?></td>
                                                <td style="text-align: center;"><?= $alternatif_item['nomor_hp'] ?></td>
                                                <td style="text-align: center;"><?= $alternatif_item['jenis_pekerjaan'] ?></td>
                                                <td style="text-align: center;"><?= $alternatif_item['tahun_mulai'] ?></td>
                                                <td style="text-align: center;"><?= $alternatif_item['tahun_terakhir'] ?></td>
                                                <?php if ($_SESSION['level'] == 'admin') : ?>
                                                    <td>
                                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $no ?>"><i class="fa-regular fa-pen-to-square"></i></a>
                                                        <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $no ?>"><i class="fa-regular fa-trash-can"></i></a>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                            <!-- Awal Modal Ubah -->
                                            <div class="modal fade modal-lg" id="modalUbah<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="staticBackdropLabel">Ubah Data Karyawan Kontrak</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form class="row g-3" method="POST" action="alternatifAksi.php">
                                                            <input type="hidden" name="id_alternatif" value="<?= $alternatif_item['id_alternatif'] ?>">
                                                            <div class="row g-3 modal-body">
                                                                <div class="col-md-6">
                                                                    <label for="inputNama" class="form-label">Nama Karyawan Kontrak</label>
                                                                    <input type="text" name="tnama" value="<?= $alternatif_item['nama_alternatif'] ?>" pattern="[A-Z][a-z ]{1,}$" title="Berawalan dengan huruf kapital dan tidak menggunakan karakter lain" class="form-control" id="inputNama" required oninvalid="this.setCustomValidity('Berawalan dengan huruf kapital dan tidak menggunakan karakter lain')" onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="inputJk" class="form-label">Jenis Kelamin</label>
                                                                    <select id="inputJk" class="form-select" name="tjk" required>
                                                                        <option value="<?= $alternatif_item['jenis_kelamin'] ?>" hidden><?= $alternatif_item['jenis_kelamin'] ?></option>
                                                                        <option value="Pria">Pria</option>
                                                                        <option value="Wanita">Wanita</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="inputAlamat" class="form-label">Alamat Rumah</label>
                                                                    <textarea name="talamat" value="<?= $alternatif_item['alamat_rumah'] ?>" title="Berawalan dengan huruf kapital" class="form-control ket-alternatif" id="inputAlamat" required oninvalid="this.setCustomValidity('Berawalan dengan huruf kapital')" onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off"><?= $alternatif_item['alamat_rumah'] ?></textarea>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="inputNomor" class="form-label">Nomor HP</label>
                                                                    <input type="text" name="tnomor" value="<?= $alternatif_item['nomor_hp'] ?>" pattern="[0-9]{6,13}$" class="form-control" id="inputNomor" required oninvalid="this.setCustomValidity('Hanya menggunakan angka')" onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="inputJp" class="form-label">Jenis Pekerjaan</label>
                                                                    <select id="inputJp" class="form-select" name="tjp" required>
                                                                        <option value="<?= $alternatif_item['jenis_pekerjaan'] ?>" hidden><?= $alternatif_item['jenis_pekerjaan'] ?></option>
                                                                        <option value="Front Office">Front Office</option>
                                                                        <option value="FB Service">FB Service</option>
                                                                        <option value="FB Product">FB Product</option>
                                                                        <option value="House Keeping">House Keeping</option>
                                                                        <option value="Engineering">Engineering</option>
                                                                        <option value="Accounting">Accounting</option>
                                                                        <option value="Sales & Marketing">Sales & Marketing</option>
                                                                        <option value="HR">HR</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="inputMulai" class="form-label">Tahun Periode Mulai</label>
                                                                    <select id="inputMulai" class="form-select" name="tmulai" required>
                                                                        <option value="<?= $alternatif_item['tahun_mulai'] ?>" hidden><?= $alternatif_item['tahun_mulai'] ?></option>
                                                                        <?php foreach ($tahun_periode_mulai as $tahun) : ?>
                                                                            <option value="<?= $tahun['tahun_periode'] ?>"><?= $tahun['tahun_periode'] ?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="inputTerakhir" class="form-label">Tahun Periode Terakhir</label>
                                                                    <select id="inputTerakhir" class="form-select" name="tterakhir" required>
                                                                        <option value="<?= $alternatif_item['tahun_terakhir'] ?>" hidden><?= $alternatif_item['tahun_terakhir'] ?></option>
                                                                        <?php foreach ($tahun_periode_terakhir as $tahun) : ?>
                                                                            <option value="<?= $tahun['tahun_periode'] ?> <?= $tahun['bulan_periode'] ?>"><?= $tahun['tahun_periode'] ?> <?= $tahun['bulan_periode'] ?></option>
                                                                        <?php endforeach; ?>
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
                                            <div class="modal fade modal-lg" id="modalHapus<?= $no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="staticBackdropLabel">Konfirmasi Hapus Data Alternatif</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form class="row g-3" method="POST" action="alternatifAksi.php">
                                                            <input type="hidden" name="id_alternatif" value="<?= $alternatif_item['id_alternatif'] ?>">
                                                            <div class="row g-3 modal-body">
                                                                <h5 class="text-center"> Apakah anda yakin akan menghapus data ini? <br>
                                                                    <span class="text-danger"><?= $alternatif_item['nama_alternatif'] ?> - <?= $alternatif_item['jenis_pekerjaan'] ?></span>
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
                                        <?php endforeach; ?>

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="text-align: center;">No</th>
                                            <th style="text-align: center;">Nama Karyawan Kontrak</th>
                                            <th style="text-align: center;">Jenis Kelamin</th>
                                            <th style="text-align: center;">Alamat Rumah</th>
                                            <th style="text-align: center;">Nomor HP</th>
                                            <th style="text-align: center;">Jenis Pekerjaan</th>
                                            <th style="text-align: center;">Tahun Periode Mulai</th>
                                            <th style="text-align: center;">Tahun Periode Terakhir</th>
                                            <?php if ($_SESSION['level'] == 'admin') : ?>
                                                <th style="text-align: center;">Aksi</th>
                                            <?php endif; ?>
                                        </tr>
                                    </tfoot>

                                </table>
                            <?php else : ?>
                                <p>Tidak ada alternatif.</p>
                            <?php endif; ?>

                            <!-- Awal Modal Tambah -->
                            <div class="modal fade modal-lg" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Karyawan Kontrak</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form class="row g-3" method="POST" action="alternatifAksi.php">
                                            <div class="row g-3 modal-body">
                                                <div class="col-md-6">
                                                    <label for="inputNama" class="form-label">Nama Karyawan Kontrak</label>
                                                    <input type="text" name="tnama" required pattern="[A-Z][a-z ]{1,}$" title="Berawalan dengan huruf kapital dan tidak menggunakan karakter lain" class="form-control" id="inputNama" required oninvalid="this.setCustomValidity('Berawalan dengan huruf kapital dan tidak menggunakan karakter lain')" onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="inputJk" class="form-label">Jenis Kelamin</label>
                                                    <select title="Silakan pilih jenis kelamin" id="inputJk" class="form-select" name="tjk" required oninvalid="this.setCustomValidity('Jenis kelamin belum diisi')" onchange="try{setCustomValidity('')}catch(e){}">
                                                        <option value="" disabled selected>--Pilih Jenis Kelamin--</option>
                                                        <option value="Pria">Pria</option>
                                                        <option value="Wanita">Wanita</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="inputAlamat" class="form-label">Alamat Rumah</label>
                                                    <textarea name="talamat" required title="Berawalan dengan huruf kapital" class="form-control ket-alternatif" id="inputAlamat" required oninvalid="this.setCustomValidity('Berawalan dengan huruf kapital')" onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off"></textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="inputNomor" class="form-label">Nomor HP</label>
                                                    <input type="text" name="tnomor" required title="Hanya menggunakan angka" pattern="[0-9]{6,13}$" class="form-control" id="inputNomor" required oninvalid="this.setCustomValidity('Hanya menggunakan angka')" onchange="try{setCustomValidity('')}catch(e){}" autocomplete="off">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="inputJp" class="form-label">Jenis Pekerjaan</label>
                                                    <select title="Silakan pilih jenis pekerjaan" id="inputJp" class="form-select" name="tjp" required oninvalid="this.setCustomValidity('Jenis pekerjaan belum diisi')" onchange="try{setCustomValidity('')}catch(e){}">
                                                        <option value="" disabled selected>--Pilih Jenis Pekerjaan--</option>
                                                        <option value="Front Office">Front Office</option>
                                                        <option value="FB Service">FB Service</option>
                                                        <option value="FB Product">FB Product</option>
                                                        <option value="House Keeping">House Keeping</option>
                                                        <option value="Engineering">Engineering</option>
                                                        <option value="Accounting">Accounting</option>
                                                        <option value="Sales & Marketing">Sales & Marketing</option>
                                                        <option value="HR">HR</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="inputMulai" class="form-label">Tahun Periode Mulai</label>
                                                    <select id="inputMulai" class="form-select" name="tmulai" required>
                                                        <option value="" disabled selected>--Pilih Tahun Periode Mulai--</option>
                                                        <?php foreach ($tahun_periode_mulai as $tahun) : ?>
                                                            <option value="<?= $tahun['tahun_periode'] ?>"><?= $tahun['tahun_periode'] ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="inputTerakhir" class="form-label">Tahun Periode Terakhir</label>
                                                    <select id="inputTerakhir" class="form-select" name="tterakhir" required>
                                                        <option value="" disabled selected>--Pilih Tahun Periode Terakhir--</option>
                                                        <?php foreach ($tahun_periode_terakhir as $tahun) : ?>
                                                            <option value="<?= $tahun['tahun_periode'] ?> <?= $tahun['bulan_periode'] ?>"><?= $tahun['tahun_periode'] ?> <?= $tahun['bulan_periode'] ?></option>
                                                        <?php endforeach; ?>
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
            // Temukan semua textarea dengan kelas 'ket-kriteria'
            var textareas = document.querySelectorAll('.ket-alternatif');

            // Iterasi melalui setiap textarea
            textareas.forEach(function(textarea) {
                // Tambahkan event listener untuk meng-handle perubahan
                textarea.addEventListener('change', function() {
                    var textareaValue = this.value;
                    // Validasi dengan pola tertentu
                    var pattern = /^[A-Z0-9][A-Za-z0-9.- ]*$/;
                    if (!pattern.test(textareaValue)) {
                        this.setCustomValidity("Berawalan dengan huruf kapital");
                    } else {
                        this.setCustomValidity("");
                    }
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
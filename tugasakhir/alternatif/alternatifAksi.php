<?php
// Memanggil Koneksi Database
include "../assets/koneksi.php";
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama']) && $_SESSION['level'] !== 'user') {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Alternatif - Penilaian Kinerja Karyawan Kontrak</title>
        <!-- Icon Sahid -->
        <link rel="shortcut icon" href="../assets/img/logoSahid.jpg">
    </head>

    <body>
        <link rel="stylesheet" href="../assets/sweetalert2/sweetalert2.min.css">
        <script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>

        <body></body>
        <?php
        //Uji jika tombol simpan di klik
        if (isset($_POST['bsimpan'])) {
            // Mengambil data dari form
            $nama_alternatif = $_POST['tnama'];
            $jk = $_POST['tjk'];
            $alamat = $_POST['talamat'];
            $no_hp = $_POST['tnomor'];
            $jp = $_POST['tjp'];
            $mulai = $_POST['tmulai'];
            $terakhir = $_POST['tterakhir'];

            // Koneksi ke database
            $koneksi = connectDB();

            //Persiapan simpan data baru
            $simpan = "INSERT INTO alternatif (nama_alternatif, jenis_kelamin, alamat_rumah, nomor_hp, jenis_pekerjaan, tahun_mulai, tahun_terakhir)
                    VALUES ('$nama_alternatif', '$jk', '$alamat', '$no_hp', '$jp', '$mulai', '$terakhir')";

            // Menjalankan query
            if ($koneksi->query($simpan) === TRUE) {
        ?>
                <!-- Jika simpan sukses -->
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Simpan data berhasil!'
                    }).then((result) => {
                        window.location = 'alternatifView.php';
                    })
                </script>
            <?php
            } else {
            ?>
                <!-- Jika simpan gagal -->
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Simpan data gagal!'
                    }).then((result) => {
                        window.location = 'alternatifView.php';
                    })
                </script>
            <?php
            }
            // Menutup koneksi ke database
            $koneksi->close();
        } else {
            // Jika form tidak disubmit, kembali ke halaman sebelumnya atau tampilkan pesan error
        }

        //Uji jika tombol ubah di klik
        if (isset($_POST['bubah'])) {
            // Mengambil data dari form
            $id_alternatif = $_POST['id_alternatif'];
            $nama_alternatif = $_POST['tnama'];
            $jk = $_POST['tjk'];
            $alamat = $_POST['talamat'];
            $no_hp = $_POST['tnomor'];
            $jp = $_POST['tjp'];
            $mulai = $_POST['tmulai'];
            $terakhir = $_POST['tterakhir'];

            // Koneksi ke database
            $koneksi = connectDB();

            //Persiapan ubah data
            // Query untuk mengubah data ke dalam tabel kriteria
            $ubah = "UPDATE alternatif SET 
                                    nama_alternatif = '$nama_alternatif',
                                    jenis_kelamin = '$jk',
                                    alamat_rumah = '$alamat',
                                    nomor_hp = '$no_hp',
                                    jenis_pekerjaan = '$jp',
                                    tahun_mulai = '$mulai',
                                    tahun_terakhir ='$terakhir'
                                WHERE id_alternatif = '$id_alternatif'
                                    ";

            // Menjalankan query
            if ($koneksi->query($ubah) === TRUE) {
            ?>
                <!-- Jika ubah sukses -->
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Ubah data berhasil!'
                    }).then((result) => {
                        window.location = 'alternatifView.php';
                    })
                </script>
            <?php
            } else {
            ?>
                <!-- Jika ubah gagal -->
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Ubah data gagal!'
                    }).then((result) => {
                        window.location = 'alternatifView.php';
                    })
                </script>
            <?php
            }
            // Menutup koneksi ke database
            $koneksi->close();
        } else {
            // Jika form tidak disubmit, kembali ke halaman sebelumnya atau tampilkan pesan error
        }

        //Uji jika tombol hapus di klik
        if (isset($_POST['bhapus'])) {
            // Mengambil data dari form
            $id_alternatif = $_POST['id_alternatif'];

            // Koneksi ke database
            $koneksi = connectDB();

            // Query untuk menghapus data pada tabel kriteria
            $hapus = "DELETE FROM alternatif WHERE id_alternatif = '$id_alternatif'";

            // Menjalankan query
            if ($koneksi->query($hapus) === TRUE) {
            ?>
                <!-- Jika hapus sukses -->
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Hapus data berhasil!'
                    }).then((result) => {
                        window.location = 'alternatifView.php';
                    })
                </script>
            <?php
            } else {
            ?>
                <!-- Jika hapus gagal -->
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Hapus data gagal!'
                    }).then((result) => {
                        window.location = 'alternatifView.php';
                    })
                </script>
        <?php
            }
            // Menutup koneksi ke database
            $koneksi->close();
        } else {
            // Jika form tidak disubmit, kembali ke halaman sebelumnya atau tampilkan pesan error
        }
        ?>

    </body>

    </html>
<?php
} else {
    header("Location: alternatifView.php");
    exit();
}
?>
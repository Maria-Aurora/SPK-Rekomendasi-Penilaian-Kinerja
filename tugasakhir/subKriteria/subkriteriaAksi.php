<?php
session_start();

// Memanggil Koneksi Database
require_once "../assets/koneksi.php";
if (isset($_SESSION['id']) && isset($_SESSION['nama']) && $_SESSION['level'] !== 'user') {

if (isset($_POST['id_kriteria']) || isset($_POST['subkriteria_id'])) {
    if (isset($_POST['id_kriteria'])) {
        $_SESSION['id_kriteria'] = $_POST['id_kriteria'];
    }
    if (isset($_POST['subkriteria_id'])) {
        $_SESSION['subkriteria_id'] = $_POST['subkriteria_id'];
    }
} else {
    // Jika tidak ada ID kriteria atau ID subkriteria
    header("Location: subkriteriaView.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubKriteria - Penilaian Kinerja Karyawan Kontrak</title>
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
        $nama_subkriteria = $_POST['tnama'];
        $nilai = $_POST['tnilai'];

        // Koneksi ke database
        $koneksi = connectDB();

        // Mendapatkan ID kriteria dari session
        $id_kriteria = $_SESSION['id_kriteria'];

        // Query untuk menyimpan data ke dalam tabel subkriteria
        $simpan = "INSERT INTO subkriteria (subkriteria_keterangan, subkriteria_nilai, id_kriteria)
                    VALUES ('$nama_subkriteria', '$nilai', '$id_kriteria')";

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
                    window.location = 'subkriteriaView.php';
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
                    window.location = 'subkriteriaView.php';
                })
            </script>
        <?php
        }
        // Menutup koneksi ke database
        $koneksi->close();
    } else {
        // Jika form tidak disubmit, kembali ke halaman sebelumnya atau tampilkan pesan error
    }

    // Memproses aksi ubah
    if (isset($_POST["bubah"])) {
        // Mendapatkan data dari formulir dan memvalidasi input
        $nama_subkriteria = htmlspecialchars($_POST["tnama"]); // Melindungi dari XSS
        $nilai_subkriteria = $_POST["tnilai"];

        // Koneksi ke database
        $koneksi = connectDB();

        // Mendapatkan id subkriteria dari session
        $subkriteria_id = $_SESSION['subkriteria_id'];
        $ubah = "UPDATE subkriteria SET
                                        subkriteria_keterangan = '$nama_subkriteria',
                                        subkriteria_nilai = '$nilai_subkriteria'
                                    WHERE subkriteria_id = $subkriteria_id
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
                    window.location = 'subkriteriaView.php';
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
                    window.location = 'subkriteriaView.php';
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
        // Mendapatkan id subkriteria dari session
        $subkriteria_id = $_SESSION['subkriteria_id'];

        // Koneksi ke database
        $koneksi = connectDB();

        // Query untuk menghapus data pada tabel kriteria
        $hapus = "DELETE FROM subkriteria WHERE subkriteria_id = '$subkriteria_id'";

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
                    window.location = 'subkriteriaView.php';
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
                    window.location = 'subkriteriaView.php';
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
    header("Location: subkriteriaView.php");
    exit();
}
?>
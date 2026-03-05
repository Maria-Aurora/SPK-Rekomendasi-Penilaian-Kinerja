<?php
session_start();

// Memanggil Koneksi Database
require_once "../assets/koneksi.php";

if (isset($_POST['id_alternatif'])) {
    $_SESSION['id_alternatif'] = $_POST['id_alternatif'];
} else { // Jika tidak ada ID kriteria atau ID subkriteria
    header("Location: penilaianView.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian - Penilaian Kinerja Karyawan Kontrak</title>
    <!-- Icon Sahid -->
    <link rel="shortcut icon" href="../assets/img/logoSahid.jpg">
</head>

<body>
    <link rel="stylesheet" href="../assets/sweetalert2/sweetalert2.min.css">
    <script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>

    <?php

    //Uji jika tombol simpan di klik
    if (isset($_POST['bsimpan'])) {
        // Mendapatkan ID dari form
        $id_alternatif = $_POST['id_alternatif'];
        $id_periode = $_POST['id_periode'];

        // Koneksi ke database
        $koneksi = connectDB();

        // Flag untuk menandai apakah ada kesalahan dalam simpan data
        $error_flag = false;

        // Loop melalui setiap kriteria yang ada
        foreach ($_POST['subkriteria'] as $id_kriteria => $subkriteria_id) {
            // Memasukkan data penilaian ke dalam tabel penilaian
            $sql_insert_penilaian = "INSERT INTO penilaian (id_alternatif, id_periode, id_kriteria, subkriteria_id) VALUES ('$id_alternatif', '$id_periode', '$id_kriteria', '$subkriteria_id')";
            $result_insert_penilaian = $koneksi->query($sql_insert_penilaian);
            if (!$result_insert_penilaian) {
                // Jika gagal mengubah data penilaian, set flag error
                $error_flag = true;
            }
        }

        // Menutup koneksi ke database
        $koneksi->close();

        // Menampilkan pesan berdasarkan hasil operasi
        if ($error_flag) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Simpan data gagal!'
                }).then((result) => {
                    window.location = 'penilaianView.php';
                })
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Simpan data berhasil!'
                }).then((result) => {
                    window.location = 'penilaianView.php';
                })
            </script>";
        }
    }

    if (isset($_POST["bubah"])) {
        // Mendapatkan ID alternatif dari form
        $id_alternatif = $_POST['id_alternatif'];
        $id_periode = $_POST['id_periode'];

        // Koneksi ke database
        $koneksi = connectDB();

        // Flag untuk menandai apakah ada kesalahan dalam operasi
        $error_flag = false;

        // Loop melalui setiap kriteria yang ada
        foreach ($_POST['subkriteria'] as $id_kriteria => $subkriteria_id) {
            // Periksa apakah subkriteria memiliki nilai
            if (!empty($subkriteria_id)) {
                // Memeriksa apakah ada entri penilaian untuk kriteria yang diubah
                $sql_check_exist = "SELECT * FROM penilaian WHERE id_alternatif = $id_alternatif AND id_kriteria = $id_kriteria AND id_periode = $id_periode";
                $result_check_exist = $koneksi->query($sql_check_exist);
                if ($result_check_exist && $result_check_exist->num_rows > 0) {
                    // Jika entri penilaian sudah ada, lakukan operasi pembaruan data
                    $sql_update_penilaian = "UPDATE penilaian SET subkriteria_id = '$subkriteria_id' WHERE id_alternatif = $id_alternatif AND id_kriteria = $id_kriteria AND id_periode = $id_periode";
                    $result_update_penilaian = $koneksi->query($sql_update_penilaian);
                    if (!$result_update_penilaian) {
                        // Jika gagal operasi, set flag error
                        $error_flag = true;
                    }
                } else {
                    // Jika entri penilaian belum ada, lakukan operasi penyimpanan data
                    $sql_insert_penilaian = "INSERT INTO penilaian (id_alternatif, id_kriteria, subkriteria_id, id_periode) VALUES ('$id_alternatif', '$id_kriteria', '$subkriteria_id', '$id_periode')";
                    $result_insert_penilaian = $koneksi->query($sql_insert_penilaian);
                    if (!$result_insert_penilaian) {
                        // Jika gagal operasi, set flag error
                        $error_flag = true;
                    }
                }
            } else {
                
            }
        }

        // Menutup koneksi ke database
        $koneksi->close();

        // Menampilkan pesan berdasarkan hasil operasi
        if ($error_flag) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Ubah data gagal!'
                }).then((result) => {
                    window.location = 'penilaianView.php';
                })
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Ubah data berhasil!'
                }).then((result) => {
                    window.location = 'penilaianView.php';
                })
            </script>";
        }
    }
    ?>

</body>

</html>
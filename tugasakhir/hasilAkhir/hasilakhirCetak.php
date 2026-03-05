<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['nama'])) {

    // Memanggil Koneksi Database
    require_once "../assets/koneksi.php";
    $koneksi = connectDB(); // Menggunakan fungsi connectDB() untuk mendapatkan koneksi database

    require_once "../perhitungan/perhitunganAksi.php";

    // Mendapatkan tahun_periode dan bulan_periode dari URL
    $tahun_periode = isset($_GET['tahun_periode']) ? $_GET['tahun_periode'] : '';
    $bulan_periode = isset($_GET['bulan_periode']) ? $_GET['bulan_periode'] : '';

    // Periksa apakah tahun_periode dan bulan_periode telah diset
    if (!empty($tahun_periode) && !empty($bulan_periode)) {
        // Gunakan tahun_periode dan bulan_periode dalam query untuk mendapatkan data
        $sql_periode = "SELECT id_periode FROM periode WHERE tahun_periode = '$tahun_periode' AND bulan_periode = '$bulan_periode'";
        $result_periode = $koneksi->query($sql_periode);
        if ($result_periode && $result_periode->num_rows > 0) {
            $row_periode = $result_periode->fetch_assoc();
            $id_periode = $row_periode['id_periode'];

            // Gunakan $id_periode untuk mendapatkan data alternatif dan kriteria yang sesuai dengan periode yang dipilih
            // Mendapatkan data alternatif berdasarkan periode
            $alternatif = getAlternatifByPeriode($koneksi, $id_periode);
            $kriteria = getKriteria($koneksi, $id_periode);
            $nilai_akhir = hitungNilaiAkhir($kriteria, $alternatif, $koneksi, $id_periode);
            $alternatif_dengan_peringkat = berikanPeringkat($nilai_akhir, $alternatif);


            // Load TCPDF library
            require_once('tcpdf/tcpdf.php');

            // Buat objek TCPDF baru
            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // Atur informasi dokumen
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Nama Pengarang');
            $pdf->SetTitle('Data Hasil Akhir');
            $pdf->SetSubject('Data Hasil Akhir');
            $pdf->SetKeywords('TCPDF, tabel, hasil akhir');

            // Atur margin
            $pdf->SetMargins(15, 15, 15);
            $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
            $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

            // Atur font
            $pdf->SetFont('helvetica', '', 11);

            $pdf->SetPrintHeader(false);
            $pdf->setPrintFooter(false);

            // Tambahkan halaman baru
            $pdf->AddPage();

            // Tambahkan logo
            $logo = '../assets/img/logoSahid.jpg';
            $pdf->Image($logo, 12, 3, 26, '', 'JPG');

            // Tambahkan teks di sebelah logo dengan style tebal (bold)
            $pdf->SetXY(17, 7);
            $pdf->SetFont('helvetica', 'B', 11);
            $pdf->Cell(0, 10, 'Laporan Hasil Akhir Penilian Kinerja Karyawan Kontrak', 0, 0, 'C');

            // Mengukur lebar teks untuk periode
            $periode = $tahun_periode . ' ' . $bulan_periode;
            $lebarTeksPeriode = $pdf->GetStringWidth('Untuk Periode: ' . $periode);

            // Tambahkan teks untuk periode di bagian bawah laporan
            $pdf->SetXY(17, 12); // Atur posisi X dan Y sesuai kebutuhan
            $pdf->SetFont('helvetica', '', 10); // Tetapkan jenis font, gaya, dan ukuran teks
            $pdf->Cell(0, 10, 'Untuk Periode: ' . $periode, 0, 0, 'C'); // Gambar teks

            // Mengukur lebar teks untuk tanggal
            $tanggal = date('d F Y');
            $lebarTeksTanggal = $pdf->GetStringWidth('Tanggal: ' . $tanggal);

            // Tambahkan tanggal cetak di ujung kanan atas
            $pdf->SetXY(226 - $lebarTeksTanggal, 0);
            $pdf->SetFont('helvetica', '', 9);
            $pdf->Cell(0, 10, 'Tanggal: ' . $tanggal, 0, 0, 'C');

            $pdf->SetFont('helvetica', '', 11); // Kembalikan font ke normal setelah selesai

            // Tambahkan satu garis di bawah logo
            $pdf->SetXY(5, 14);
            $pdf->Cell(200, 0, '', 'B', 1, 'C');

            // Set posisi X dan Y untuk menempatkan tabel di tengah halaman
            $pdf->SetXY(10, 25);

            // Tambahkan tabel
            $html = '<table border="1" cellpadding="5">
                    <thead>
                        <tr>
                            <th style="width: 6%; text-align: center; font-weight: bold;">No</th>
                            <th style="width: 40%; text-align: center; font-weight: bold;">Nama Karyawan Kontrak</th>
                            <th style="width: 20%; text-align: center; font-weight: bold;">Jenis Pekerjaan</th>
                            <th style="width: 20%; text-align: center; font-weight: bold;">Hasil Akhir</th>
                            <th style="width: 16%; text-align: center; font-weight: bold;">Peringkat</th>
                        </tr>
                    </thead>
                    <tbody>';

            // Isi tabel
            $no = 1;
            foreach ($alternatif_dengan_peringkat as $alternatif_item) {
                $html .= '<tr>
                        <td style="width: 6%; text-align: center;">' . $no++ . '</td>
                        <td style="width: 40%;">' . $alternatif_item['nama_alternatif'] . '</td>
                        <td style="width: 20%;">' . $alternatif_item['jenis_pekerjaan'] . '</td>
                        <td style="width: 20%; text-align: center;">' . (isset($nilai_akhir[$alternatif_item['id_alternatif']]) && $nilai_akhir[$alternatif_item['id_alternatif']] != 0 ? round($nilai_akhir[$alternatif_item['id_alternatif']] * 100) : '0') . '</td>
                        <td style="width: 16%; text-align: center;">' . ($alternatif_item['peringkat'] != 0 ? $alternatif_item['peringkat'] : '-') . '</td>
                    </tr>';
            }

            $html .= '</tbody></table>';

            // Tulis tabel ke halaman
            $pdf->writeHTML($html, true, false, true, false, '');

            // Tampilkan file PDF dalam browser
            $pdf->Output('Laporan Hasil Akhir Penilaian.pdf', 'I');

            // Exit script
            exit();
        } else {
            // Jika tidak ada data periode yang sesuai dengan yang dipilih, tampilkan pesan kesalahan
            echo "Tidak ada data periode yang sesuai dengan yang dipilih.";
        }
    } else {
        // Jika tahun_periode dan bulan_periode tidak diset, tampilkan pesan kesalahan
        echo "Tahun periode dan bulan periode tidak valid.";
    }    // Exit script

} else {
    header("Location: ../index.php");
    exit();
}

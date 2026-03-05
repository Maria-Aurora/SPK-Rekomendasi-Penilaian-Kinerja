<?php
function getAlternatifByPeriode($koneksi, $id_periode)
{
    $alternatif = array();

    $sql = "SELECT DISTINCT p.id_alternatif, a.nama_alternatif, a.jenis_pekerjaan
            FROM penilaian p
            JOIN alternatif a ON p.id_alternatif = a.id_alternatif
            WHERE p.id_periode = '$id_periode'";
    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $alternatif[] = array(
                'id_alternatif' => $row['id_alternatif'],
                'nama_alternatif' => $row['nama_alternatif'],
                'jenis_pekerjaan' => $row['jenis_pekerjaan'],
                // Tambahkan informasi lainnya sesuai kebutuhan
            );
        }
    }

    return $alternatif;
}

// Fungsi untuk mendapatkan data kriteria
function getKriteria($koneksi)
{
    $sql = "SELECT id_kriteria, kode_kriteria, nama_kriteria, bobot_kriteria, jenis_kriteria, normalisasi_bobot FROM kriteria";
    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $kriteria[] = $row;
        }
        return $kriteria;
    } else {
        return [];
    }
}

// Fungsi untuk mendapatkan data alternatif
function getAlternatif($koneksi)
{
    $sql = "SELECT DISTINCT a.id_alternatif, a.nama_alternatif, a.jenis_pekerjaan
            FROM penilaian AS p
            JOIN periode AS pe ON p.id_periode = pe.id_periode
            JOIN alternatif AS a ON p.id_alternatif = a.id_alternatif
            WHERE pe.status_periode = 'Aktif'";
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

// Fungsi untuk mendapatkan data subkriteria
function getSubkriteria($koneksi)
{
    $sql = "SELECT subkriteria_id, subkriteria_nilai, subkriteria_keterangan FROM subkriteria";
    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $subkriteria[] = $row;
        }
        return $subkriteria;
    } else {
        return [];
    }
}


// --- AWAL PERHITUNGAN NORMALISASI ---
// Fungsi untuk menghitung total bobot dari semua kriteria
function hitungTotalBobot($kriteria)
{
    $totalBobot = 0;
    foreach ($kriteria as $kriteria_item) {
        $totalBobot += $kriteria_item['bobot_kriteria'];
    }
    return $totalBobot;
}

// Fungsi untuk melakukan normalisasi bobot
function normalisasiBobot($kriteria, $totalBobot, $koneksi)
{
    foreach ($kriteria as &$kriteria_item) {
        $bobotNormalisasi = $kriteria_item['bobot_kriteria'] / $totalBobot;
        $kriteria_item['normalisasi_bobot'] = $bobotNormalisasi;

        // Update nilai normalisasi_bobot di database
        $id_kriteria = $kriteria_item['id_kriteria'];
        $normalisasi_bobot = $bobotNormalisasi; // Normalisasi bobot yang akan disimpan
        $sql_update = "UPDATE kriteria SET normalisasi_bobot = $normalisasi_bobot WHERE id_kriteria = $id_kriteria";
        $koneksi->query($sql_update);
    }
    return $kriteria;
}
// --- AKHIR PERHITUNGAN NORMALISASI ---

// --- AWAL PERHITUNGAN NILAI UTILITY ---
// --- AWAL PERHITUNGAN NILAI MIN MAX ---
// Fungsi untuk mendapatkan nilai minimal dari tabel penilaian berdasarkan ID kriteria dan ID periode
function getMinValue($koneksi, $id_kriteria, $id_periode_aktif)
{
    $sql = "SELECT MIN(subkriteria.subkriteria_nilai) AS min_value 
            FROM penilaian 
            JOIN subkriteria ON penilaian.subkriteria_id = subkriteria.subkriteria_id 
            WHERE penilaian.id_kriteria = $id_kriteria
            AND penilaian.id_periode = $id_periode_aktif";
    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['min_value'];
    } else {
        return "-";
    }
}

// Fungsi untuk mendapatkan nilai maksimal dari tabel penilaian berdasarkan ID kriteria dan ID periode
function getMaxValue($koneksi, $id_kriteria, $id_periode_aktif)
{
    $sql = "SELECT MAX(subkriteria.subkriteria_nilai) AS max_value 
            FROM penilaian 
            JOIN subkriteria ON penilaian.subkriteria_id = subkriteria.subkriteria_id 
            WHERE penilaian.id_kriteria = $id_kriteria
            AND penilaian.id_periode = $id_periode_aktif";
    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['max_value'];
    } else {
        return "-";
    }
}

// Fungsi untuk mendapatkan nilai subkriteria dari database berdasarkan ID kriteria dan ID alternatif
function getNilaiSubkriteria($koneksi, $id_kriteria, $id_alternatif, $id_periode_aktif)
{
    $sql = "SELECT subkriteria_nilai 
                FROM penilaian 
                JOIN subkriteria ON penilaian.subkriteria_id = subkriteria.subkriteria_id 
                WHERE penilaian.id_kriteria = $id_kriteria 
                AND penilaian.id_alternatif = $id_alternatif
                AND penilaian.id_periode = $id_periode_aktif"; // Tambahkan kondisi untuk id periode aktif
    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['subkriteria_nilai'];
    } else {
        return 0; // Jika tidak ada data, kembalikan nilai default
    }
}


// Fungsi untuk menghitung nilai utility berdasarkan jenis kriteria (benefit atau cost)
function hitungNilaiUtility($jenis_kriteria, $subkriteria_nilai, $min_value, $max_value)
{
    // Menangani kasus ketika tidak ada nilai subkriteria
    if (empty($subkriteria_nilai)) {
        return '-';
    }
    // Menangani kasus ketika $max_value sama dengan $min_value
    if ($max_value == $min_value) {
        return 0;
    }
    if ($jenis_kriteria == 'Benefit') {
        return ($subkriteria_nilai - $min_value) / ($max_value - $min_value);
    } elseif ($jenis_kriteria == 'Cost') {
        return ($max_value - $subkriteria_nilai) / ($max_value - $min_value);
    } else {
        // Jika tidak ada jenis kriteria
        return null;
    }
}

// --- AKHIR PERHITUNGAN NILAI UTILITY ---

// --- AWAL PERHITUNGAN NILAI AKHIR ---
// Fungsi untuk menghitung nilai akhir metode SMART untuk setiap alternatif
function hitungNilaiAkhir($kriteria, $alternatif, $koneksi, $id_periode_aktif)
{
    $nilai_akhir = []; // Inisialisasi array untuk menyimpan nilai akhir

    // Looping untuk setiap alternatif
    foreach ($alternatif as $alternatif_item) {
        $id_alternatif = $alternatif_item['id_alternatif'];
        $total_nilai_akhir = 0; // Inisialisasi total nilai akhir untuk alternatif tertentu

        // Looping untuk setiap kriteria
        foreach ($kriteria as $kriteria_item) {
            // Hitung nilai utility untuk kriteria dan alternatif tertentu
            $nilai_utility = hitungNilaiUtility(
                $kriteria_item['jenis_kriteria'],
                getNilaiSubkriteria($koneksi, $kriteria_item['id_kriteria'], $id_alternatif, $id_periode_aktif),
                getMinValue($koneksi, $kriteria_item['id_kriteria'], $id_periode_aktif),
                getMaxValue($koneksi, $kriteria_item['id_kriteria'], $id_periode_aktif)
            );

            // Konversi $nilai_utility ke tipe data desimal
            $nilai_utility = floatval($nilai_utility);
            // Hitung nilai akhir untuk kriteria tertentu
            $nilai_akhir_kriteria = $nilai_utility * $kriteria_item['normalisasi_bobot'];
            // Tambahkan nilai akhir kriteria ke total nilai akhir
            $total_nilai_akhir += $nilai_akhir_kriteria;
        }

        // Simpan total nilai akhir untuk alternatif tertentu
        $nilai_akhir[$id_alternatif] = $total_nilai_akhir;
    }

    return $nilai_akhir;
}

// --- AKHIR PERHITUNGAN NILAI AKHIR ---

// --- AWAL PEMERINGKATAN ---
// Fungsi untuk memberikan peringkat pada data
function berikanPeringkat($nilai_akhir, $alternatif)
{
    // Mengurutkan alternatif berdasarkan nilai akhir
    usort($alternatif, function ($a, $b) use ($nilai_akhir) {
        // Jika nilai akhir sama, bandingkan nama alternatif untuk memastikan urutan yang konsisten
        if ($nilai_akhir[$b['id_alternatif']] == $nilai_akhir[$a['id_alternatif']]) {
            return strcmp($a['nama_alternatif'], $b['nama_alternatif']);
        }
        return $nilai_akhir[$b['id_alternatif']] <=> $nilai_akhir[$a['id_alternatif']];
    });

    // Memberikan peringkat pada setiap alternatif
    $peringkat = 1;
    $prev_score = null;
    $prev_same_score_rank = null; // Menyimpan peringkat untuk nilai yang sama
    foreach ($alternatif as $key => $row) {
        if ($nilai_akhir[$row['id_alternatif']] != $prev_score) {
            $prev_score = $nilai_akhir[$row['id_alternatif']];
            $prev_same_score_rank = $peringkat; // Simpan peringkat terakhir untuk nilai yang sama
        }
        $alternatif[$key]['peringkat'] = $prev_same_score_rank; // Gunakan peringkat yang sama jika nilai sama
        $peringkat = $prev_same_score_rank + 1; // Set peringkat berikutnya untuk nilai berbeda
    }

    return $alternatif;
}

// --- AKHIR PEMERINGKATAN ---

<?php
include '../../../config/koneksi.php';
include '../../../assets/libs/SimpleXLSX.php';

use Shuchkin\SimpleXLSX;

if (isset($_POST['import'])) {
    if (isset($_FILES['file_excel']) && $_FILES['file_excel']['error'] == 0) {
        $allowedExts = array("xlsx");
        $extension = explode(".", $_FILES["file_excel"]["name"]);
        $extension = end($extension);

        if (in_array($extension, $allowedExts)) {
            if ($xlsx = SimpleXLSX::parse($_FILES['file_excel']['tmp_name'])) {
                $count = 0;
                $sheetNames = $xlsx->sheetNames();

                foreach ($sheetNames as $sheetIndex => $sheetName) {
                    foreach ($xlsx->rows($sheetIndex) as $k => $r) {
                        if ($k === 0)
                            continue; // Skip header row for each sheet

                        // Expecting: Nama Lengkap, Alamat, Program (Optional)
                        // If Program (col 2) is missing/empty, use Sheet Name
                        if (!empty($r[0])) {
                            $nama = mysqli_real_escape_string($koneksi, $r[0]);
                            $alamat = isset($r[1]) ? mysqli_real_escape_string($koneksi, $r[1]) : '';

                            // Use column 2 for program, otherwise fallback to sheet name
                            $programRaw = isset($r[2]) && !empty($r[2]) ? $r[2] : $sheetName;
                            $program = mysqli_real_escape_string($koneksi, $programRaw);

                            $query = "INSERT INTO presensi (nama_lengkap, alamat, program, status_kehadiran) VALUES ('$nama', '$alamat', '$program', 'Hadir')";
                            if (mysqli_query($koneksi, $query)) {
                                $count++;
                            }
                        }
                    }
                }
                echo "<script>alert('Berhasil mengimport total $count data dari " . count($sheetNames) . " sheet!'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Gagal membaca file: " . SimpleXLSX::parseError() . "'); window.location.href='index.php';</script>";
            }
        } else {
            echo "<script>alert('Format file tidak didukung! Harap gunakan file .xlsx'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Terjadi kesalahan saat mengunggah file.'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
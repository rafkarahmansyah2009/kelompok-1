<?php
// Fungsi untuk membersihkan input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk menentukan warna background berdasarkan jenis kelamin
function getBackgroundColor($jenis_kelamin) {
    if ($jenis_kelamin == "Laki-laki") {
        return "#d0ebff"; // Biru muda
    } else {
        return "#ffe0e9"; // Pink muda
    }
}
?>
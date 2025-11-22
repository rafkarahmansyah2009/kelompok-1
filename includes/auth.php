<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit();
}

// Fungsi untuk mengecek role user
function checkRole($role)
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] != $role) {
        header("Location: ../index.php");
        exit();
    }
}

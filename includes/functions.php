<?php
// Fungsi sanitasi input (mencegah XSS & SQL Injection dasar)
function clean_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Cek role (kalau auth.php belum include)
if (!function_exists('checkRole')) {
    function checkRole($role)
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != $role) {
            header("Location: ../index.php");
            exit();
        }
    }
}

<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

// Cek role user
checkRole('siswa');

// Ambil data siswa (perbaikan query)
$id_user = $_SESSION['id_user'];
$siswa_sql = "SELECT s.*, u.* 
              FROM users u
              LEFT JOIN siswa s ON s.id_user = u.id_user 
              WHERE u.id_user = '$id_user'";
$siswa_result = mysqli_query($conn, $siswa_sql);

// Debug untuk memeriksa query
if (!$siswa_result) {
    die("Error dalam query: " . mysqli_error($conn));
}

$siswa = mysqli_fetch_assoc($siswa_result);

// Debug untuk memeriksa data
if (!$siswa) {
    // Tampilkan informasi debug
    echo "Debug info:<br>";
    echo "ID User: " . $id_user . "<br>";
    echo "Query SQL: " . $siswa_sql . "<br>";
    die("Data siswa tidak ditemukan dalam database");
}

// Ambil data semua siswa (perbaikan query)
$all_siswa_sql = "SELECT u.nama, s.kelas 
                  FROM users u
                  LEFT JOIN siswa s ON s.id_user = u.id_user
                  WHERE u.role = 'siswa'";
$all_siswa_result = mysqli_query($conn, $all_siswa_sql);

// Ambil data semua guru (perbaikan query)
$all_guru_sql = "SELECT u.nama, g.mata_pelajaran 
                 FROM users u
                 LEFT JOIN guru g ON g.id_user = u.id_user
                 WHERE u.role = 'guru'";
$all_guru_result = mysqli_query($conn, $all_guru_sql);

// Tentukan warna background
$bg_class = isset($siswa['jenis_kelamin']) ?
    (($siswa['jenis_kelamin'] == "Laki-laki") ? "bg-laki-laki" : "bg-perempuan") :
    "bg-default";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Sistem Informasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="<?php echo $bg_class; ?>">
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="user-info">
                <i class="bi bi-person-circle fs-1"></i>
                <h4><?php echo isset($siswa['nama']) ? htmlspecialchars($siswa['nama']) : 'Nama tidak tersedia'; ?></h4>
                <p>Kelas: <?php echo isset($siswa['kelas']) ? htmlspecialchars($siswa['kelas']) : 'Kelas tidak tersedia'; ?></p>
            </div>
            <a href="logout.php" class="btn logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="welcome-alert">
                <h4><i class="bi bi-emoji-smile"></i> Hai, <?php echo isset($siswa['nama']) ? htmlspecialchars($siswa['nama']) : 'Siswa'; ?> 👋</h4>
                <p class="mb-0">Selamat belajar!</p>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="data-card">
                        <h5><i class="bi bi-people-fill"></i> Daftar Semua Siswa</h5>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($all_siswa_result) > 0) {
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($all_siswa_result)) {
                                            echo "<tr>";
                                            echo "<td>" . $no++ . "</td>";
                                            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center'>Tidak ada data siswa</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="data-card">
                        <h5><i class="bi bi-person-badge-fill"></i> Daftar Guru</h5>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Mapel</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($all_guru_result) > 0) {
                                        while ($row = mysqli_fetch_assoc($all_guru_result)) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['mata_pelajaran']) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='2' class='text-center'>Tidak ada data guru</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>

</html>
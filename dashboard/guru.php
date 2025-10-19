<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

// Cek role user
checkRole('guru');

// Ambil data guru
$id_user = $_SESSION['id_user'];
$guru_sql = "SELECT g.*, u.* 
             FROM users u
             LEFT JOIN guru g ON g.id_user = u.id_user 
             WHERE u.id_user = '$id_user'";
$guru_result = mysqli_query($conn, $guru_sql);
$guru = mysqli_fetch_assoc($guru_result);

// Ambil data semua siswa
$all_siswa_sql = "SELECT u.nama, s.kelas 
                  FROM users u
                  JOIN siswa s ON s.id_user = u.id_user
                  WHERE u.role = 'siswa'
                  ORDER BY s.kelas, u.nama";
$all_siswa_result = mysqli_query($conn, $all_siswa_sql);

// Ambil data semua guru
$all_guru_sql = "SELECT u.nama, g.mata_pelajaran 
                 FROM users u
                 JOIN guru g ON g.id_user = u.id_user
                 WHERE u.role = 'guru'";
$all_guru_result = mysqli_query($conn, $all_guru_sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Sistem Informasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="<?php echo isset($guru['jenis_kelamin']) ? ($guru['jenis_kelamin'] == 'Laki-laki' ? 'bg-laki-laki' : 'bg-perempuan') : 'bg-default'; ?>">
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="user-info">
                <i class="bi bi-person-circle fs-1"></i>
                <h4><?php echo isset($guru['nama']) ? htmlspecialchars($guru['nama']) : 'Nama tidak tersedia'; ?></h4>
                <p><?php echo isset($guru['mata_pelajaran']) ? htmlspecialchars($guru['mata_pelajaran']) : 'Mata Pelajaran tidak tersedia'; ?></p>
            </div>
            <a href="logout.php" class="btn logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="welcome-alert">
                <h4><i class="bi bi-emoji-smile"></i> Selamat datang, <?php echo isset($guru['nama']) ? htmlspecialchars($guru['nama']) : 'Guru'; ?> 👋</h4>
                <p class="mb-0">Semoga hari Anda menyenangkan!</p>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="data-card">
                        <h5><i class="bi bi-people-fill"></i> Daftar Semua Siswa</h5>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>NAMA SISWA</th>
                                        <th>KELAS</th>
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
                                        <th>NAMA</th>
                                        <th>MAPEL</th>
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
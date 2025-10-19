<?php
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/functions.php';

// Cek role user
checkRole('siswa');

// Ambil data siswa
$id_user = $_SESSION['id_user'];
$siswa_sql = "SELECT s.*, u.jenis_kelamin FROM siswa s JOIN users u ON s.id_user = u.id_user WHERE s.id_user = $id_user";
$siswa_result = mysqli_query($conn, $siswa_sql);
$siswa = mysqli_fetch_assoc($siswa_result);

// Ambil data semua siswa
$all_siswa_sql = "SELECT s.*, u.nama, u.jenis_kelamin FROM siswa s JOIN users u ON s.id_user = u.id_user";
$all_siswa_result = mysqli_query($conn, $all_siswa_sql);

// Ambil data semua guru
$all_guru_sql = "SELECT g.*, u.nama, u.jenis_kelamin FROM guru g JOIN users u ON g.id_user = u.id_user";
$all_guru_result = mysqli_query($conn, $all_guru_sql);

// Tentukan warna background
$bg_class = ($siswa['jenis_kelamin'] == "Laki-laki") ? "bg-laki-laki" : "bg-perempuan";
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
                <h4><?php echo $siswa['nama_siswa']; ?></h4>
                <p>Kelas: <?php echo $siswa['kelas']; ?></p>
            </div>
            <a href="logout.php" class="btn logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="welcome-alert">
                <h4><i class="bi bi-emoji-smile"></i> Hai, <?php echo $siswa['nama_siswa']; ?> 👋</h4>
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
                                            echo "<td>" . $row['nama_siswa'] . "</td>";
                                            echo "<td>" . $row['kelas'] . "</td>";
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
                                            echo "<td>" . $row['nama_guru'] . "</td>";
                                            echo "<td>" . $row['mata_pelajaran'] . "</td>";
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
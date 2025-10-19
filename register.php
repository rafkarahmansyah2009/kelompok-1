<?php
// PANGGIL FUNCTIONS DI AWAL AGAR TIDAK ERROR
include 'includes/functions.php';
session_start();
include 'includes/config.php';

// Jika user sudah login, redirect ke dashboard sesuai role
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] == 'guru') {
        header("Location: dashboard/guru.php");
    } else {
        header("Location: dashboard/siswa.php");
    }
    exit();
}

// Proses registrasi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = clean_input($_POST['username']);
    $password = clean_input($_POST['password']);
    $nama = clean_input($_POST['nama']);
    $jenis_kelamin = clean_input($_POST['jenis_kelamin']);
    $role = clean_input($_POST['role']);

    // Cek apakah username sudah ada
    $check_sql = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Username sudah digunakan";
    } else {
        // Insert data ke tabel users
        $sql = "INSERT INTO users (username, password, nama, jenis_kelamin, role) 
                VALUES ('$username', '$password', '$nama', '$jenis_kelamin', '$role')";

        if (mysqli_query($conn, $sql)) {
            $id_user = mysqli_insert_id($conn);

            // Jika role adalah guru, tambahkan data ke tabel guru
            if ($role == 'guru') {
                $mata_pelajaran = clean_input($_POST['mata_pelajaran']);
                $guru_sql = "INSERT INTO guru (id_user, nama_guru, mata_pelajaran) 
                             VALUES ('$id_user', '$nama', '$mata_pelajaran')";
                mysqli_query($conn, $guru_sql);
            }
            // Jika role adalah siswa, tambahkan data ke tabel siswa
            else if ($role == 'siswa') {
                $kelas = clean_input($_POST['kelas']);
                $siswa_sql = "INSERT INTO siswa (id_user, nama_siswa, kelas) 
                              VALUES ('$id_user', '$nama', '$kelas')";
                mysqli_query($conn, $siswa_sql);
            }

            $success = "Registrasi berhasil. Silakan <a href='index.php'>login</a>.";
        } else {
            $error = "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Informasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
    <div class="auth-container">
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card">
                <div class="card-header">
                    <i class="bi bi-person-plus-fill fs-1"></i>
                    <h3 class="mt-2">Buat Akun Baru</h3>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($error)) { ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                        </div>
                    <?php } ?>
                    <?php if (isset($success)) { ?>
                        <div class="alert alert-success" role="alert">
                            <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
                        </div>
                    <?php } ?>
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" required>
                                    <label class="form-check-label" for="laki">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" required>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Daftar Sebagai</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>
                        <div id="guruFields" class="mb-3" style="display: none;">
                            <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                            <input type="text" class="form-control" id="mata_pelajaran" name="mata_pelajaran">
                        </div>
                        <div id="siswaFields" class="mb-3" style="display: none;">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text" class="form-control" id="kelas" name="kelas">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Register</button>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <p>Sudah punya akun? <a href="index.php" class="text-decoration-none fw-bold">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        document.getElementById('role').addEventListener('change', function() {
            const guruFields = document.getElementById('guruFields');
            const siswaFields = document.getElementById('siswaFields');

            if (this.value === 'guru') {
                guruFields.style.display = 'block';
                siswaFields.style.display = 'none';
                document.getElementById('mata_pelajaran').setAttribute('required', 'required');
                document.getElementById('kelas').removeAttribute('required');
            } else if (this.value === 'siswa') {
                guruFields.style.display = 'none';
                siswaFields.style.display = 'block';
                document.getElementById('mata_pelajaran').removeAttribute('required');
                document.getElementById('kelas').setAttribute('required', 'required');
            } else {
                guruFields.style.display = 'none';
                siswaFields.style.display = 'none';
                document.getElementById('mata_pelajaran').removeAttribute('required');
                document.getElementById('kelas').removeAttribute('required');
            }
        });
    </script>
</body>

</html>
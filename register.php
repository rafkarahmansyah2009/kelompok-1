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
    $role = clean_input($_POST['role']);
    $kode = clean_input($_POST['kode']); // NIS atau NIP

    // Cek apakah username sudah ada
    $check_sql = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Username sudah digunakan";
    } else {
        // Insert data ke tabel users
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if (mysqli_query($conn, $sql)) {
            $id_user = mysqli_insert_id($conn);

            // Jika role adalah guru, tambahkan data ke tabel guru
            if ($role == 'guru') {
                $guru_sql = "INSERT INTO guru (user_id, nama, NIP) VALUES ('$id_user', '$nama', '$kode')";
                mysqli_query($conn, $guru_sql);
            }
            // Jika role adalah siswa, tambahkan data ke tabel siswa
            else if ($role == 'siswa') {
                $siswa_sql = "INSERT INTO siswa (user_id, nama, NIS) VALUES ('$id_user', '$nama', '$kode')";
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
                            <label for="role" class="form-label">Daftar Sebagai</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>
                        <div id="kodeFields" class="mb-3" style="display: none;">
                            <label id="kodeLabel" class="form-label"></label>
                            <input type="text" class="form-control" id="kode" name="kode">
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
            const kodeFields = document.getElementById('kodeFields');
            const kodeLabel = document.getElementById('kodeLabel');

            if (this.value === 'guru') {
                kodeFields.style.display = 'block';
                kodeLabel.textContent = 'NIP';
                document.getElementById('kode').setAttribute('required', 'required');
            } else if (this.value === 'siswa') {
                kodeFields.style.display = 'block';
                kodeLabel.textContent = 'NIS';
                document.getElementById('kode').setAttribute('required', 'required');
            } else {
                kodeFields.style.display = 'none';
                document.getElementById('kode').removeAttribute('required');
            }
        });
    </script>
</body>

</html>
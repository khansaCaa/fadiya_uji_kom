<?php
require("function.php");

$error = "";
$success = "";

if (isset($_POST['tombol_register'])) {

    $hasil = register($_POST);

    if ($hasil === true) {
        $success = "Register berhasil! Mengarahkan ke halaman login...";
        
        // Redirect otomatis setelah 1 detik
        echo "<script>
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 1000);
              </script>";
    } else {
        $error = $hasil;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f6f7fb;
        }

        .register-card {
            margin-top: 10%;
            padding: 30px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <div class="register-card">

                    <h3 class="text-center mb-4">Register</h3>

                    <!-- Error Alert -->
                    <?php if ($error) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Success Alert -->
                    <?php if ($success) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">

                        <!-- Username -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required autocomplete="off">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required autocomplete="off">
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                        </div>

                        <!-- Button -->
                        <button type="submit" name="tombol_register" class="btn btn-primary w-100">Register</button>

                        <p class="mt-2 text-center">
                            Sudah punya akun?
                            <a href="login.php">Login</a>
                        </p>

                    </form>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
include 'koneksi.php';
if(isset ($_POST['register'])){
    $username = $_POST['username'];
    $name = $_POST['nama'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);


    $query = "INSERT INTO ivan (username, name, email,phone, password) VALUES ('$username','$name', '$email','$phone', '$password')";
    $result = mysqli_query($koneksi, $query);
    if($result){
        echo "Registration successful. You can now <a href='login.php'>login</a>.";
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white"style="padding:40px!important;">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card p-4 bg-secondary text-white" style="width: 380px; border-radius: 12px;">
        <h3 class="text-center mb-3">Register</h3>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="nama" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="number" class="form-control" name="phone" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" class="btn btn-light w-100" name="register">Register</button>
        </form>

        <div class="text-center mt-3">
            <a href="login.php" class="text-white">Already have an account? Login</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


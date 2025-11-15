<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client List</title>

    <link rel="stylesheet" href="stylesheet.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>

<body style="background-color:black; color:white;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">snapzone</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="clientlist.php">Client List</a></li>

                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<div class="full" style="padding:30px;">

    <h2 class="text-center">📸 Client Booking List</h2>
    <br>

    <table border="1" style="color:white; width:100%; text-align:center;">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Package</th>
            <th>Payment</th>
            <th>Location</th>
            <th>Time</th>
            <th>Details</th>
        </tr>

        <?php
            include 'koneksi.php';

            $data = mysqli_query($koneksi, "SELECT * FROM clients");
            while($d = mysqli_fetch_array($data)){
        ?>

        <tr>
            <td><?= $d['id']; ?></td>
            <td><?= $d['username']; ?></td>
            <td><?= $d['package']; ?></td>
            <td><?= $d['payment']; ?></td>
            <td><?= $d['location']; ?></td>
            <td><?= $d['time']; ?></td>
            <td><?= $d['details']; ?></td>

            <td>
                <a href="client_delete.php?id=<?= $d['id']; ?>" style="color:red;">DELETE</a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="client_add.php" style="display:flex; justify-content:center; font-size:20px; color:white;">
        + Add New Client
    </a>

</div>

</body>
</html>

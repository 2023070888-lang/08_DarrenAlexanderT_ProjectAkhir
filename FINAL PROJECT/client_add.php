<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>

<style>
  .center-box {
    width: 50%;
    margin: auto;
  }
</style>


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

<body style="background:black;">

<div class="full center-box" style="margin-top:70px;">
  <fieldset>
    <legend style="color:white; font-weight:bold; font-size:34px;">Add Client Booking</legend>

    <form method="post" action="upload_client.php">
      <table style="color:white;">
        
        <tr>
          <td>Username :</td>
          <td><input type="text" name="username" class="inbox" required></td>
        </tr>

        <tr>
          <td>Package:</td>
          <td><input type="text" name="package" class="inbox" required></td>
        </tr>

        <tr>
          <td>Payment Method:</td>
          <td><input type="text" name="payment" class="inbox" required></td>
        </tr>

        <tr>
          <td>Location:</td>
          <td><input type="text" name="location" class="inbox" required></td>
        </tr>

        <tr>
          <td>Time:</td>
          <td><input type="time" name="time" class="inbox" required></td>
        </tr>

        <tr>
          <td>Details:</td>
          <td><input type="text" name="details" class="inbox" required></td>
        </tr>

        <tr>
          <td></td>
          <td>
            <input type="submit" value="Add Client"
            style="
              font-weight:bold;
              background-color:rgb(5,218,87);
              font-size:19px;
              border-radius:30px;
              padding:10px;
              width:200px;
              cursor:pointer;">
          </td>
        </tr>

      </table>
    </form>

    <br>
    <a href="clientlist.php" style="color:white;">BACK</a>

  </fieldset>
</div>

</body>
</html>

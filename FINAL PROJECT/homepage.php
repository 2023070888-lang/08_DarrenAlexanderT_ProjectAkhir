<!doctype html>
<html lang="en">
<head>
  <link rel="stylesheet" href="stylesheet.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SnapZone - Football Photography</title>

</head>
<body>

  <header>
  <nav class="navbar">
    <div class="nav-left">
      <a href="index.php">Home</a>
      <a href="homepage.php">Gallery</a>
      <a href="#pricing">Pricing</a>
      <a href="#contact">Contact Us</a>
      <a href="aboutus.php">About Us</a>
      <a href="clientlist.php">Client List</a>
    </div>

    <div class="nav-right">
      <a href="login.php" class="login-btn">Login</a>
      <a href="register.php" class="register-btn">Register</a>
    </div>
  </nav>

  </header>

  <section id="home">
    <h1>SnapZone</h1>
    <p>“Every goal, every glance, every glory — captured.”</p>
  </section>

  <section id="gallery" class="gallery">
    <img src="Photos\photo1.jpeg" alt="Photo 1">
    <img src="Photos\photo2.jpeg" alt="Photo 2">
    <img src="Photos\photo3.jpeg" alt="Photo 3">
    <img src="Photos\photo4.jpeg" alt="Photo 4">
    <img src="Photos\photo5.jpeg" alt="Photo 5">
    <img src="Photos\photo6.jpeg" alt="Photo 6">
    <img src="Photos\photo7.jpeg" alt="Photo 7">
    <img src="Photos\photo8.jpeg" alt="Photo 8">
    <img src="Photos\photo9.jpeg" alt="Photo 9">
    <img src="Photos\photo10.jpeg" alt="Photo 10">
    <img src="Photos\photo11.jpeg" alt="Photo 11">
    <img src="Photos\photo12.jpeg" alt="Photo 12">
    <img src="Photos\photo13.jpeg" alt="Photo 13">
    <img src="Photos\Photo14.jpeg" alt="Photo 14">
    <img src="Photos\Photo15.jpeg" alt="Photo 15">
    <img src="Photos\Photo16.jpeg" alt="Photo 16">
    <img src="Photos\Photo17.jpeg" alt="Photo 17">
    <img src="Photos\Photo18.jpeg" alt="Photo 18">
    <img src="Photos\Photo19.jpeg" alt="Photo 19">
    <img src="Photos\Photo20.jpeg" alt="Photo 20">
    <img src="Photos\Photo21.jpeg" alt="Photo 21">
    <img src="Photos\Photo22.jpeg" alt="Photo 22">
    <img src="Photos\Photo23.jpeg" alt="Photo 23">
    <img src="Photos\Photo24.jpeg" alt="Photo 24">
    <img src="Photos\Photo25.jpeg" alt="Photo 25">
    <img src="Photos\Photo26.jpeg" alt="Photo 26">
    <img src="Photos\Photo27.jpeg" alt="Photo 27">
    <img src="Photos\Photo28.jpeg" alt="Photo 28">
    <img src="Photos\Photo29.jpeg" alt="Photo 29">


  </section>

  <section id="pricing">
  <h2>Pricing</h2>
  <p>Choose the package that suits you best.</p>

  <table class="pricing-table">
    <tr>
      <th>Package</th>
      <th>Details</th>
      <th>Price</th>
      <th>Booking</th> 
    </tr>
    <tr>
      <td>Sunday League</td>
      <td>1-hour session, Amateur Football, 100-200 photos </td>
      <td>$50</td>
      <td><button class="book-btn" onclick="window.location.href='upload_client.php';">Book Photographer</button></td>
    </tr>
    <tr>
      <td>Professional</td>
      <td>Full Time Game, One team only, 50-150 photos</td>
      <td>$100</td>
      <td><button class="book-btn"onclick="window.location.href='upload_client.php';">Book Photographer</button></td>
    </tr>
    <tr>
      <td>Matchday</td>
      <td>Full Time Game, Two teams, 100-150 photos each team</td>
      <td>$200</td>
      <td><button class="book-btn"onclick="window.location.href='upload_client.php';">Book Photographer</button></td>
    </tr>
        <tr>
      <td>Personal</td>
      <td>Full Time Game, Personal Single photographer, 50-100 personalized photos</td>
      <td>$90</td>
      <td><button class="book-btn"onclick="window.location.href='upload_client.php';">Book Photographer</button></td>
    </tr>
  </table>
    <p>* $30 Extra-time fees are charged afterwards, penalties included</p>
    <p>* All files will be shared in a Google Drive folder</p>
</section>

  <section id="contact">
    <h2>Contact Us</h2>
    <p>Email: <a href="mailto:snapzonesupport@gmail.com" style="color:#ccc;">snapzonesupport@gmail.com</a></p>
  </section>

  <footer>
    &copy; <span id="year"></span> SnapZone Football. All rights reserved.
  </footer>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center light-background sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

     <?php
// include connection only once
include_once './server/connection.php';

// connect to DB
$conn = connectDB();

// fetch home_heading from table `home`
$sql = "SELECT home_heading FROM home LIMIT 1"; 
$result = $conn->query($sql);

$home_heading = "Kelly"; // fallback in case DB is empty

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $home_heading = $row['home_heading'];
}
?>
<a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
    <!-- Uncomment the line below if you also wish to use an image logo -->
    <!-- <img src="assets/img/logo.png" alt=""> -->
 <h1 class="sitename">
  <?php 
    // take only the first word before space
    $firstName = explode(" ", $home_heading)[0]; 
    echo htmlspecialchars($firstName); 
  ?>
</h1>

</a>


      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="resume.php">Resume</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <div class="header-social-links">
        <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
        <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
      </div>

    </div>
  </header>
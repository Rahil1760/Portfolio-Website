 <footer id="footer" class="footer light-background">

    <div class="container">
      <div class="copyright text-center ">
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
        <p>© <span>Copyright</span> <strong class="px-1 sitename"> <?php 
    // take only the first word before space
    $firstName = explode(" ", $home_heading)[0]; 
    echo htmlspecialchars($firstName); 
  ?></strong> <span>All Rights Reserved<br></span></p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <a href=""><i class="bi bi-twitter-x"></i></a>
        <a href=""><i class="bi bi-facebook"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a href=“https://themewagon.com>ThemeWagon
      </div>
    </div>

  </footer>
<?php
include 'section/head.php';
include 'section/header.php';
?>
<main class="main">

  <!-- Services Section -->
  <section id="services" class="services section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Services</h2>
      <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div><!-- End Section Title -->

    <div class="container">

      <div class="row gy-4">
        <?php
        error_reporting(E_ALL);
ini_set('display_errors', 1);
       function getServices() {
    include_once './server/connection.php'; // <-- fixed

    $conn = connectDB();

    $sql = "SELECT * FROM `Services`";
    $result = $conn->query($sql);

    $services = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }
    }

    $conn->close();
    return $services;
}

        // call the function
        $services = getServices();

        // loop through data
        if (!empty($services)) {
          foreach ($services as $service) { ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
              <div class="service-item position-relative">
                <div class="icon">
                   <svg width="100" height="100" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                  <path stroke="none" stroke-width="0" fill="currentColor" d="M300,521.0016835830174C376.1290562159157,517.8887921683347,466.0731472004068,529.7835943286574,510.70327084640275,468.03025145048787C554.3714126377745,407.6079735673963,508.03601936045806,328.9844924480964,491.2728898941984,256.3432110539036C474.5976632858925,184.082847569629,479.9380746630129,96.60480741107993,416.23090153303,58.64404602377083C348.86323505073057,18.502131276798302,261.93793281208167,40.57373210992963,193.5410806939664,78.93577620505333C130.42746243093433,114.334589627462,98.30271207620316,179.96522072025542,76.75703585869454,249.04625023123273C51.97151888228291,328.5150500222984,13.704378332031375,421.85034740162234,66.52175969318436,486.19268352777647C119.04800174914682,550.1803526380478,217.28368757567262,524.383925680826,300,521.0016835830174"></path>
                </svg>
                  <i class="<?php echo htmlspecialchars($service['service_icon']); ?>"></i>
                </div>
                <h3><?php echo htmlspecialchars($service['service_title']); ?></h3>
                <p><?php echo htmlspecialchars($service['service_description']); ?></p>
              </div>
            </div>
          <?php }
        } else {
          echo "<p>No services available.</p>";
        }
        ?>
      </div>

    </div>
  </section>
</main>


  <?php
  include 'section/footer.php';
  include 'section/footer_script.php';
?>
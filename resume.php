<?php
include 'section/head.php';
include 'section/header.php';
?>

  <main class="main">

    <!-- Resume Section -->
    <section id="resume" class="resume section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Resume</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <h3 class="resume-title">Sumary</h3>

           <?php
// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kelly_adams";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user summary info
$userSql = "SELECT full_name, summary FROM users WHERE user_id = 1"; 
$userResult = $conn->query($userSql);
$user = $userResult->fetch_assoc();

// Fetch user_points for the same user
$pointsSql = "SELECT point_text FROM user_points WHERE user_id = 1";
$pointsResult = $conn->query($pointsSql);
?>

<div class="resume-item pb-0">
    <h4><?php echo htmlspecialchars($user['full_name']); ?></h4>
    <p><em><?php echo htmlspecialchars($user['summary']); ?></em></p>
    <ul>
        <?php while($point = $pointsResult->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($point['point_text']); ?></li>
        <?php endwhile; ?>
    </ul>
</div><!-- End Resume Item -->

<?php $conn->close(); ?>


          <div>
            <?php
// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kelly_adams";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch education details for the user
$eduSql = "SELECT degree, year_range, institution, description 
           FROM education";
$eduResult = $conn->query($eduSql);
?>

<h3 class="resume-title">Education</h3>

<?php while($edu = $eduResult->fetch_assoc()): ?>
    <div class="resume-item">
        <h4><?php echo htmlspecialchars($edu['degree']); ?></h4>
        <h5><?php echo htmlspecialchars($edu['year_range']); ?></h5>
        <p><em><?php echo htmlspecialchars($edu['institution']); ?></em></p>
        <p><?php echo htmlspecialchars($edu['description']); ?></p>
    </div><!-- End Resume Item -->
<?php endwhile; ?>

<?php $conn->close(); ?>

          </div>

          </div>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
    <h3 class="resume-title">Professional Experience</h3>

    <?php
    include_once './server/connection.php';
    $conn = connectDB();

    // Fetch experiences
    $sql = "SELECT * FROM Resume_professional_experience ORDER BY start_date DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($exp = $result->fetch_assoc()) {
            echo '<div class="resume-item">';
            echo '<h4>' . htmlspecialchars($exp['job_title']) . '</h4>';
            echo '<h5>' . htmlspecialchars($exp['start_date']) . ' - ' . htmlspecialchars($exp['end_date']) . '</h5>';
            
            // Fetch descriptions for this experience
            $detailsSql = "SELECT description_text FROM Resume_professional_experience_details WHERE experience_id = " . intval($exp['id']);
            $detailsResult = $conn->query($detailsSql);

            echo '<ul>';
            if ($detailsResult->num_rows > 0) {
                while ($detail = $detailsResult->fetch_assoc()) {
                    echo '<li>' . htmlspecialchars($detail['description_text']) . '</li>';
                }
            }
            echo '</ul>';

            echo '</div><!-- End Resume Item -->';
        }
    } else {
        echo "<p>No professional experience found.</p>";
    }

    $conn->close();
    ?>
</div>


        </div>

      </div>

    </section><!-- /Resume Section -->

  </main>


  <?php
  include 'section/footer_script.php';
  include 'section/footer.php';
  ?>
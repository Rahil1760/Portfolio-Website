<?php
include 'section/head.php';
include 'section/header.php';
?>

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section">
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);     

    include_once './server/connection.php';

    $conn = connectDB();
    $sql = "SELECT home_heading, home_subHeading, home_image, home_buttonText FROM HOME LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        ?>
        <img src="assets/img/<?php echo htmlspecialchars($row['home_image']); ?>" alt="" data-aos="fade-in">

        <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              <h2><?php echo htmlspecialchars($row['home_heading']); ?></h2>
              <p><?php echo htmlspecialchars($row['home_subHeading']); ?></p>
              <a href="about.php" class="btn-get-started">
                <?php echo htmlspecialchars($row['home_buttonText']); ?>
              </a>
            </div>
          </div>
        </div>
        <?php
    } else {
        echo "<p class='text-center'>No data found</p>";
    }

    $conn->close();
    ?>
  </section><!-- /Hero Section -->
  <section>
   <?php
  error_reporting(E_ALL);
    ini_set('display_errors', 1);
// ✅ MAKE SURE YOU HAVE DATABASE CONNECTION
// Example: assuming you have a db.php that sets up $pdo
require_once './server/connectDBpdo.php';
$pdo = connectDBpdo(); // 👈 THIS MAKES $pdo AVAILABLE; // <-- ADJUST THIS PATH TO YOUR DB CONNECTION FILE

// Fetch data
$stmt = $pdo->query("SELECT * FROM about_section ORDER BY id DESC LIMIT 1");
$about = $stmt->fetch();

$skills = $pdo->query("SELECT * FROM skills ORDER BY display_order ASC")->fetchAll();
$stats = $pdo->query("SELECT * FROM stats")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
?>

<div class="main">

  <!-- ========== ABOUT SECTION ========== -->
  <section id="about" class="about section">
    <div class="container section-title" data-aos="fade-up">
      <h2><?= htmlspecialchars($about['title'] ?? 'About') ?></h2>
      <p><?= htmlspecialchars($about['subtitle'] ?? '') ?></p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row gy-4 justify-content-center">
        <div class="col-lg-4">
          <img src="<?= htmlspecialchars($about['profile_image'] ?? 'assets/img/default.jpg') ?>" class="img-fluid" alt="Profile">
        </div>
        <div class="col-lg-8 content">
          <h2><?= htmlspecialchars($about['job_title'] ?? '') ?></h2>
          <p class="fst-italic py-3">
            <?= htmlspecialchars($about['intro_text'] ?? '') ?>
          </p>

          <div class="row">
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span><?= htmlspecialchars($about['birthday'] ?? '') ?></span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span><?= htmlspecialchars($about['website'] ?? '') ?></span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span><?= htmlspecialchars($about['phone'] ?? '') ?></span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span><?= htmlspecialchars($about['city'] ?? '') ?></span></li>
              </ul>
            </div>
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span><?= htmlspecialchars($about['age'] ?? '') ?></span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span><?= htmlspecialchars($about['degree'] ?? '') ?></span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span><?= htmlspecialchars($about['email'] ?? '') ?></span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span><?= htmlspecialchars($about['freelance'] ?? '') ?></span></li>
              </ul>
            </div>
          </div>

          <p class="py-3">
            <?= htmlspecialchars($about['description'] ?? '') ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== SKILLS SECTION ========== -->
  <section id="skills" class="skills section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Skills</h2>
      <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row skills-content skills-animation">
        <div class="col-lg-6">
          <?php foreach (array_slice($skills, 0, 3) as $skill): ?>
            <div class="progress">
              <span class="skill"><span><?= htmlspecialchars($skill['skill_name']) ?></span> <i class="val"><?= $skill['percentage'] ?>%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="<?= $skill['percentage'] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $skill['percentage'] ?>%;"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="col-lg-6">
          <?php foreach (array_slice($skills, 3) as $skill): ?>
            <div class="progress">
              <span class="skill"><span><?= htmlspecialchars($skill['skill_name']) ?></span> <i class="val"><?= $skill['percentage'] ?>%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="<?= $skill['percentage'] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $skill['percentage'] ?>%;"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== STATS SECTION ========== -->
  <section id="stats" class="stats section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Facts</h2>
      <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row gy-4">
        <?php foreach ($stats as $stat): ?>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item text-center w-100 h-100">
              <span data-purecounter-start="0" data-purecounter-end="<?= $stat['value'] ?>" data-purecounter-duration="1" class="purecounter"></span>
              <p><?= htmlspecialchars($stat['stat_name']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ========== TESTIMONIALS SECTION ========== -->
  <section id="testimonials" class="testimonials section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Testimonials</h2>
      <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="swiper init-swiper">
        <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 600,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": "auto",
            "pagination": {
              "el": ".swiper-pagination",
              "type": "bullets",
              "clickable": true
            }
          }
        </script>
        <div class="swiper-wrapper">
          <?php foreach ($testimonials as $t): ?>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="<?= htmlspecialchars($t['image_path'] ?? 'assets/img/default-testimonial.jpg') ?>" class="testimonial-img" alt="<?= htmlspecialchars($t['client_name']) ?>">
                <h3><?= htmlspecialchars($t['client_name']) ?></h3>
                <h4><?= htmlspecialchars($t['job_title']) ?></h4>
                <div class="stars">
                  <?php for ($i = 0; $i < ($t['rating'] ?? 5); $i++): ?>
                    <i class="bi bi-star-fill"></i>
                  <?php endfor; ?>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span><?= htmlspecialchars($t['message']) ?></span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

</div>
  </section>
  <!-- resume section here -->
    <div class="main">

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

            <div class="resume-item pb-0">
              <h4>Brandon Johnson</h4>
              <p><em>Innovative and deadline-driven Graphic Designer with 3+ years of experience designing and developing user-centered digital/print marketing material from initial concept to final, polished deliverable.</em></p>
              <ul>
                <li>Portland par 127,Orlando, FL</li>
                <li>(123) 456-7891</li>
                <li>alice.barkley@example.com</li>
              </ul>
            </div><!-- Edn Resume Item -->

            <h3 class="resume-title">Education</h3>
            <div class="resume-item">
              <h4>Master of Fine Arts &amp; Graphic Design</h4>
              <h5>2015 - 2016</h5>
              <p><em>Rochester Institute of Technology, Rochester, NY</em></p>
              <p>Qui deserunt veniam. Et sed aliquam labore tempore sed quisquam iusto autem sit. Ea vero voluptatum qui ut dignissimos deleniti nerada porti sand markend</p>
            </div><!-- Edn Resume Item -->

            <div class="resume-item">
              <h4>Bachelor of Fine Arts &amp; Graphic Design</h4>
              <h5>2010 - 2014</h5>
              <p><em>Rochester Institute of Technology, Rochester, NY</em></p>
              <p>Quia nobis sequi est occaecati aut. Repudiandae et iusto quae reiciendis et quis Eius vel ratione eius unde vitae rerum voluptates asperiores voluptatem Earum molestiae consequatur neque etlon sader mart dila</p>
            </div><!-- Edn Resume Item -->

          </div>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
    <h3 class="resume-title">Professional Experience</h3>

    <?php
    $conn = new mysqli("localhost", "root", "", "kelly_adams");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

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

  </div>
   <!-- resume section end here -->
    <!-- Services Section Starts here -->
    <section>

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
      </div>
    </section>
    
     <!-- Services section ends here -->
      <!-- Portfolio section start  -->
     
<?php
// --- ENABLE ERROR REPORTING FOR DEBUGGING ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- CONNECT TO DATABASE FIRST ---
require_once './server/connectDBpdo.php';
$pdo = connectDBpdo();

// --- NOW FETCH DATA FROM DATABASE ---

// Fetch portfolio section title & description
$sectionStmt = $pdo->query("SELECT title, description FROM portfolio_section LIMIT 1");
$section = $sectionStmt->fetch();

// Fetch categories for filters (excluding 'All' if it was stored)
$categoryStmt = $pdo->query("
    SELECT id, name, filter_class 
    FROM portfolio_categories 
    WHERE filter_class != '*' 
    ORDER BY FIELD(name, 'App', 'Card', 'Web')
");
$categories = $categoryStmt->fetchAll();

// Fetch all portfolio items with their category info
$itemStmt = $pdo->query("
    SELECT 
        pi.title,
        pi.subtitle,
        pi.image_path,
        pi.gallery_tag,
        pi.details_link,
        pc.filter_class
    FROM portfolio_items pi
    JOIN portfolio_categories pc ON pi.category_id = pc.id
    ORDER BY pi.sort_order ASC
");
$items = $itemStmt->fetchAll();

?>

<main class="main">

  <!-- Portfolio Section -->
  <section id="portfolio" class="portfolio section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2><?php echo htmlspecialchars($section['title'] ?? 'Portfolio'); ?></h2>
      <p><?php echo htmlspecialchars($section['description'] ?? 'Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit'); ?></p>
    </div><!-- End Section Title -->

    <div class="container">

      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

        <!-- Portfolio Filters -->
        <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
          <li data-filter="*" class="filter-active">All</li>
          <?php foreach ($categories as $category): ?>
            <li data-filter=".<?php echo htmlspecialchars($category['filter_class']); ?>">
              <?php echo htmlspecialchars($category['name']); ?>
            </li>
          <?php endforeach; ?>
        </ul><!-- End Portfolio Filters -->

        <!-- Portfolio Items Container -->
        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

          <?php foreach ($items as $item): ?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?php echo htmlspecialchars($item['filter_class']); ?>">
              <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($item['title']); ?>">
              <div class="portfolio-info">
                <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                <p><?php echo htmlspecialchars($item['subtitle']); ?></p>
                <a href="<?php echo htmlspecialchars($item['image_path']); ?>" 
                   title="<?php echo htmlspecialchars($item['title']); ?>" 
                   data-gallery="<?php echo htmlspecialchars($item['gallery_tag']); ?>" 
                   class="glightbox preview-link">
                  <i class="bi bi-zoom-in"></i>
                </a>
                <a href="<?php echo htmlspecialchars($item['details_link']); ?>" 
                   title="More Details" 
                   class="details-link">
                  <i class="bi bi-link-45deg"></i>
                </a>
              </div>
            </div><!-- End Portfolio Item -->
          <?php endforeach; ?>

        </div><!-- End Portfolio Container -->

      </div>

    </div>

  </section><!-- /Portfolio Section -->

</main>
       <!-- portfolio section ends here -->
      <!-- Contact section starts here -->
     <?php

try {
    require_once './server/connectDBpdo.php';
$pdo = connectDBpdo();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("
        SELECT 
            section_title,
            section_description,
            address_title,
            address_text,
            phone_title,
            phone_number,
            email_title,
            email_address,
            map_embed_code
        FROM contact_info
        WHERE id = 1
    ");
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        die("Contact info not configured.");
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>

<main class="main">
    <!-- Contact Section -->
        <?php
// Fetch contact info from DB (server-side render for SEO + initial load)
try {
    require_once './server/connectDBpdo.php';
$pdo = connectDBpdo();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("
        SELECT 
            section_title,
            section_description,
            address_title,
            address_text,
            phone_title,
            phone_number,
            email_title,
            email_address,
            map_embed_code
        FROM contact_info
        WHERE id = 1
    ");
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        die("Contact info not configured.");
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>

<main class="main">
    <!-- Contact Section -->
    <section id="contact" class="contact section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2><?php echo htmlspecialchars($contact['section_title']); ?></h2>
            <p><?php echo htmlspecialchars($contact['section_description']); ?></p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-lg-5">
                    <div class="info-wrap">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($contact['address_title']); ?></h3>
                                <p><?php echo htmlspecialchars($contact['address_text']); ?></p>
                            </div>
                        </div>

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                            <i class="bi bi-telephone flex-shrink-0"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($contact['phone_title']); ?></h3>
                                <p><?php echo htmlspecialchars($contact['phone_number']); ?></p>
                            </div>
                        </div>

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-envelope flex-shrink-0"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($contact['email_title']); ?></h3>
                                <p><?php echo htmlspecialchars($contact['email_address']); ?></p>
                            </div>
                        </div>

                        <?php if (!empty($contact['map_embed_code'])): ?>
                            <?php echo $contact['map_embed_code']; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-7">
                    <form id="contactForm" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <label for="name-field" class="pb-2">Your Name</label>
                                <input type="text" name="name" id="name-field" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email-field" class="pb-2">Your Email</label>
                                <input type="email" name="email" id="email-field" class="form-control" required>
                            </div>

                            <div class="col-md-12">
                                <label for="subject-field" class="pb-2">Subject</label>
                                <input type="text" name="subject" id="subject-field" class="form-control" required>
                            </div>

                            <div class="col-md-12">
                                <label for="message-field" class="pb-2">Message</label>
                                <textarea class="form-control" name="message" rows="10" id="message-field" required></textarea>
                            </div>

                            <div class="col-md-12 text-center">
                                <div class="loading d-none">Loading</div>
                             
                                <div class="sent-message text-success d-none">Your message has been sent. Thank you!</div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div><!-- End Contact Form -->
            </div>
        </div>
    </section><!-- /Contact Section -->
</main>

<!-- ✅ AJAX & JS BELOW -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();

        // Reset UI states
        $('.loading').removeClass('d-none');
        $('.sent-message, .error-message').addClass('d-none');
        $('.form-control').removeClass('is-invalid');

        $.ajax({
            url: './server/contact-data.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('.loading').addClass('d-none');
                if (response.status === 'success') {
                    // ✅ Clear the form
                    $('#contactForm')[0].reset();
                    
                    // ✅ Show success message
                    $('.sent-message')
                        .text(response.message || 'Your message has been sent. Thank you!')
                        .removeClass('d-none');
                } else {
                    // Show error
                    $('.error-message')
                        .text(response.message || 'Something went wrong.')
                        .removeClass('d-none');
                }
            },
            error: function() {
                $('.loading').addClass('d-none');
                $('.error-message')
                    .text('Failed to send message. Please try again later.')
                    .removeClass('d-none');
            }
        });
    });
});
</script>
                </div><!-- End Contact Form -->
            </div>
        </div>
    </section><!-- /Contact Section -->
</main>

<!-- ✅ AJAX & JS BELOW -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    $('#contactForm').on('submit', function(e) {
        e.preventDefault(); // Prevent default form submission

        // Reset messages and remove red/error styling
        $('.error-message').text('').removeClass('text-danger'); 
        $('.form-control').removeClass('is-invalid'); 
        $('.sent-message').addClass('d-none');
        $('.loading').removeClass('d-none');

        $.ajax({
            url: './server/contact-data.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('.loading').addClass('d-none');
                if (response.status === 'success') {
                    $('.sent-message').removeClass('d-none').text(response.message);
                    $('#contactForm')[0].reset(); // Clear form

                 
                    $('.form-control').removeClass('is-invalid'); 
                    $('.error-message').removeClass('text-danger');
                } else {
                    $('.error-message').text(response.message || 'Something went wrong.').addClass('text-danger');
                }
            },
            error: function() {
                $('.loading').addClass('d-none');
                $('.error-message').text('Failed to send message. Please try again later.').addClass('text-danger');
            }
        });
    });

});
</script>
       <!-- Contact section ends here -->
</main>

<?php

include 'section/footer.php';
include 'section/footer_script.php';
?>

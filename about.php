<?php
include 'section/head.php';
include 'section/header.php';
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

<?php
include 'section/footer.php';
include 'section/footer_script.php';
?>
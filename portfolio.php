<?php
include 'section/head.php';
include 'section/header.php';
?>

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

<?php
include 'section/footer.php';
include 'section/footer_script.php';
?>
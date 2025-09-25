 <?php
  include 'section/head.php';
  include 'section/header.php';
 ?>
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
 <?php
 include 'section/footer.php';
 include 'section/footer_script.php';
 ?>

</body>

</html>
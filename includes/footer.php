
<?php
// includes/footer.php

if (!isset($base)) {
    $projectRoot = str_replace("\\", "/", realpath(__DIR__ . "/.."));
    $docRoot = str_replace("\\", "/", realpath($_SERVER["DOCUMENT_ROOT"]));
    $base = rtrim(substr($projectRoot, strlen($docRoot)), "/");
}
?>

<!-- FOOTER -->
<footer class="footer">

    <div class="container footer-content">

        <!-- About -->
        <div>
            <h3>🐢 Sea Turtle Conservation</h3>
            <p>
                Protecting sea turtles through awareness,
                education and conservation.
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h4>Quick Links</h4>
            <a href="<?= $base ?>/index.php">Home</a>
            <a href="<?= $base ?>/pages/about.php">About Us</a>
            <a href="<?= $base ?>/pages/blogs.php">Blogs</a>
            <a href="<?= $base ?>/pages/tours.php">Tours &amp; Booking</a>
            <a href="<?= $base ?>/pages/contact.php">Contact Us</a>
        </div>

        <!-- Contact -->
        <div>
            <h4>Contact</h4>
            <p>Ahungalla, Sri Lanka</p>
            <p>Sea Turtle Conservation Centre</p>
            <a href="<?= $base ?>/pages/contact.php">Send an Inquiry</a>
        </div>

        <!-- Social Media -->
        <div>
            <h4>Follow Us</h4>

            <div class="social-links">

                <a href="https://www.facebook.com/share/1F86xuoBDS/"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fab fa-facebook-f"></i>
                    Facebook
                </a>

                <a href="https://www.instagram.com/ahungalla_sea_turtles?jplx=YXFjbnAydWh1ZXJ3"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fab fa-instagram"></i>
                    Instagram
                </a>

                <a href="https://youtube.com/@ahungalla_seaturtles?si=7XYJnZl2WbhH07MZ"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fab fa-youtube"></i>
                    YouTube
                </a>

            </div>
        </div>

    </div>

    <div class="copyright">
        <p>
            &copy; <?= date("Y") ?>
            Sea Turtle Conservation Centre. All Rights Reserved.
        </p>
    </div>

</footer>

</body>
</html>

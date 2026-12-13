<?php
$whatsappNumber = '233509640629';
$footerWaLink   = "https://wa.me/{$whatsappNumber}?text=" . urlencode("Hello 360 Security Company Limited, I would like to get in touch.");
?>
<footer id="contact" class="site-footer">
    <div class="container footer-grid">
        <!-- Column 1: About Us -->
        <div class="footer-col">
            <h3 class="footer-heading">ABOUT US</h3>
            <p class="footer-desc">
                <strong>360 Security Company Limited</strong> provides reliable, professional security guards, training, and electronic security solutions to protect your people, property, and peace of mind.
            </p>
        </div>

        <!-- Column 2: Office Details -->
        <div class="footer-col">
            <h3 class="footer-heading">OFFICE</h3>
            <p><strong>Email:</strong> <a href="mailto:info@360securitygh.com">info@360securitygh.com</a></p>
            <p><strong>WhatsApp:</strong> <a href="<?php echo $footerWaLink; ?>" target="_blank" rel="noopener noreferrer">0509640629</a></p>

            <div class="office-branch">
                <h4 class="branch-title">Accra Office</h4>
                <p><strong>Phone:</strong> <a href="tel:+233500733675">0500733675</a>/<a href="tel:+233500733681">0500733681</a></p>
                <p><strong>Location:</strong> Kanda Estates, Aboso Street</p>
            </div>

            <div class="office-branch">
                <h4 class="branch-title">Techiman Office</h4>
                <p><strong>Phone:</strong> <a href="tel:+233509640701">0509640701</a>/<a href="tel:+233509640670">0509640670</a></p>
                <p><strong>Location:</strong> Opposite Nana Abena Market</p>
            </div>
        </div>

        <!-- Column 3: Stay in Touch -->
        <div class="footer-col">
            <h3 class="footer-heading">STAY IN TOUCH</h3>
            <div class="social-links">
                <a href="#" target="_blank" rel="noopener noreferrer" class="social-box" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="#" target="_blank" rel="noopener noreferrer" class="social-box" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="<?php echo $footerWaLink; ?>" target="_blank" rel="noopener noreferrer" class="social-box" aria-label="WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> 360 Security Company Limited.</p>
    </div>
</footer>

<!-- Floating WhatsApp Quick-Action Button -->
<a href="<?php echo $footerWaLink; ?>" target="_blank" rel="noopener noreferrer" class="floating-whatsapp" aria-label="Chat with us on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<script src="assets/script.js"></script>
</body>
</html>
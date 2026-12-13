<?php
$whatsappNumber = $whatsappNumber ?? '233509640629';
$ctaWaLink      = $defaultWaLink ?? "https://wa.me/{$whatsappNumber}?text=" . urlencode("Hello 360 Security Company Limited, I would like to inquire about your security services.");
?>
<!-- CALL TO ACTION BANNER -->
<section class="cta-banner" style="background-image: url('assets/images/cta-bg.jpg');">
    <div class="cta-overlay"></div>
    <div class="container cta-content">
        <h2 class="cta-title">Secure Your Property, People, and Peace of Mind</h2>
        <a href="<?php echo $ctaWaLink; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-white">
            Contact us Now
        </a>
    </div>
</section>
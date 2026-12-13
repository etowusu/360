<?php
$pageTitle = 'About Us | 360 Security Company Limited';
include 'includes/head.php';
?>
<!-- Dedicated About Stylesheet -->
<link rel="stylesheet" href="assets/about.css">
<?php
include 'includes/header.php';

// Business WhatsApp Configuration (Ghana format: 233 + number without leading 0)
$whatsappNumber = '233509640629';
$defaultWaLink  = "https://wa.me/{$whatsappNumber}?text=" . urlencode("Hello 360 Security Company Limited, I would like to learn more about your company and services.");

$corePillars = [
    [
        'icon'  => 'fa-solid fa-user-check',
        'badge' => 'Pillar 01',
        'title' => 'Disciplined Personnel',
        'desc'  => 'Vetted, well-trained security officers committed to vigilance, order, and respectful conduct on site.'
    ],
    [
        'icon'  => 'fa-solid fa-shield-halved',
        'badge' => 'Pillar 02',
        'title' => 'Practical Training',
        'desc'  => 'Structured guard and private bodyguard training programs built around real-world security scenarios.'
    ],
    [
        'icon'  => 'fa-solid fa-video',
        'badge' => 'Pillar 03',
        'title' => 'Smart Surveillance',
        'desc'  => 'Reliable CCTV camera installation and electric perimeter wiring/fencing to deter threats early.'
    ],
    [
        'icon'  => 'fa-solid fa-compass-drafting',
        'badge' => 'Pillar 04',
        'title' => 'Tailored Consultancy',
        'desc'  => 'Clear risk assessments and security advice designed around each client’s property and operations.'
    ]
];
?>

<main class="about-page">
    <!-- ABOUT PAGE HERO BANNER -->
    <section class="about-page-hero" style="background-image: url('assets/images/hero-bg.jpg');">
        <div class="about-page-hero-overlay"></div>
        <div class="container about-page-hero-content">
            <span class="about-kicker">360 Security Company Limited</span>
            <h1 class="about-page-hero-title">About Us</h1>
            <p class="about-page-hero-subtitle">Delivering disciplined security personnel, practical training, and electronic protection for confidence and peace of mind.</p>
            <a href="<?php echo $defaultWaLink; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black">
                Talk to Us on WhatsApp
            </a>
        </div>
    </section>

    <!-- STORY & MISSION SECTION -->
    <section class="about-story-section section-padding">
        <div class="container about-story-grid">
            <div class="about-story-copy">
                <h2 class="section-title">Who We Are</h2>
                <div class="title-underline"></div>
                <p>Security failures don't just cause losses&mdash;they destroy trust, disrupt lives, and put what matters most at risk.</p>
                <p>At <strong>360 Security Company Limited</strong>, we solve this problem by delivering disciplined, professional, and highly trained security personnel along with reliable electronic and surveillance solutions tailored to each client's unique needs.</p>
                <p>We exist to give you confidence, protection, and complete peace of mind, knowing your people, property, and operations are always secure.</p>
                <a href="services.php" class="btn btn-black about-story-btn">Explore Our Services</a>
            </div>

            <div class="about-story-media">
                <img src="assets/images/about-guard.jpg" alt="360 Security Officer holding handheld metal detector" class="about-story-image">
            </div>
        </div>
    </section>

    <!-- CORE PILLARS / WHY 360 SECURITY (2 cards per row on mobile) -->
    <section class="about-pillars-section section-padding">
        <div class="container">
            <div class="section-header-left">
                <h2 class="section-title">Why Choose 360 Security</h2>
                <div class="title-underline"></div>
            </div>

            <div class="pillars-grid">
                <?php foreach ($corePillars as $pillar): ?>
                    <article class="pillar-card">
                        <div class="pillar-card-top">
                            <div class="pillar-icon">
                                <i class="<?php echo htmlspecialchars($pillar['icon']); ?>"></i>
                            </div>
                            <span class="pillar-badge"><?php echo htmlspecialchars($pillar['badge']); ?></span>
                        </div>
                        <h3 class="pillar-title"><?php echo htmlspecialchars($pillar['title']); ?></h3>
                        <p class="pillar-desc"><?php echo htmlspecialchars($pillar['desc']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SHARED CTA BANNER -->
    <?php include 'includes/cta.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
<?php
$pageTitle = '360 Security Company Limited | Anytime, Anywhere';
include 'includes/head.php';
include 'includes/header.php';

// Business WhatsApp Configuration (Ghana format: 233 + number without leading 0)
$whatsappNumber = '233509640629';
$defaultWaLink  = "https://wa.me/{$whatsappNumber}?text=" . urlencode("Hello 360 Security Company Limited, I would like to inquire about your security services.");
?>

<main>
    <!-- HERO SECTION -->
    <section id="home" class="hero-section" style="background-image: url('assets/images/hero-bg.jpg');">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="hero-title">Get Reliable Security &ndash;<br>Anytime, Anywhere</h1>
            <a href="<?php echo $defaultWaLink; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-white">
                Contact us Now
            </a>
        </div>
    </section>

    <!-- ABOUT US SECTION -->
    <section id="about" class="about-section section-padding">
        <div class="container about-grid">
            <div class="about-text">
                <h2 class="section-title">About Us</h2>
                <p>Security failures don't just cause losses&mdash;they destroy trust, disrupt lives, and put what matters most at risk.</p>
                <p>At <strong>360 Security Company Limited</strong>, we solve this problem by delivering disciplined, professional, and highly trained security personnel along with reliable electronic and surveillance solutions tailored to each client's unique needs.</p>
                <p>We exist to give you confidence, protection, and complete peace of mind, knowing your people, property, and operations are always secure.</p>
                <a href="<?php echo $defaultWaLink; ?>" target="_blank" rel="noopener noreferrer" class="text-link">
                    Learn more
                </a>
            </div>
            <div class="about-image-wrapper">
                <img src="assets/images/about-guard.jpg" alt="360 Security Officer holding handheld metal detector" class="about-image">
            </div>
        </div>
    </section>

    <!-- OUR SERVICES SECTION -->
    <section id="services" class="services-section section-padding">
        <div class="container">
            <div class="section-header-left">
                <h2 class="section-title">Our Services</h2>
                <div class="title-underline"></div>
            </div>

            <div class="services-grid">
                <!-- Service 1 -->
                <article class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3 class="service-title">Man Guard Security Services</h3>
                    <p class="service-desc">We provide disciplined, well-trained security personnel to protect businesses, homes, events, and institutions with professionalism and reliability.</p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security, I would like to learn more about Man Guard Security Services.'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">Learn more</a>
                </article>

                <!-- Service 2 -->
                <article class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="service-title">Security Guards Training</h3>
                    <p class="service-desc">We deliver comprehensive training programs that equip guards with the skills, discipline, and confidence needed to perform effectively in real security environments.</p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security, I would like to learn more about Security Guards Training.'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">Learn more</a>
                </article>

                <!-- Service 3 -->
                <article class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-video"></i>
                    </div>
                    <h3 class="service-title">Security Camera Installation</h3>
                    <p class="service-desc">We install high-quality CCTV and surveillance systems to enhance monitoring, deter threats, and improve overall safety.</p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security, I would like to learn more about Security Camera Installation.'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">Learn more</a>
                </article>

                <!-- Service 4 -->
                <article class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <h3 class="service-title">Security Consultancy (Security Advice)</h3>
                    <p class="service-desc">We offer expert security assessment and guidance to help you identify risks and implement effective protective measures.</p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security, I would like to learn more about Security Consultancy.'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">Learn more</a>
                </article>

                <!-- Service 5 -->
                <article class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 class="service-title">Electric Wiring and Fencing</h3>
                    <p class="service-desc">We provide professional electric wiring and secure electric fencing solutions to strengthen property protection and prevent unauthorized access.</p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security, I would like to learn more about Electric Wiring and Fencing.'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">Learn more</a>
                </article>

                <!-- Service 6 -->
                <article class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h3 class="service-title">Private Bodyguard Training</h3>
                    <p class="service-desc">We train elite personal bodyguards with advanced skills to ensure professional personal protection services.</p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security, I would like to learn more about Private Bodyguard Training.'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">Learn more</a>
                </article>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
   <?php include 'includes/cta.php'; ?>

    <!-- OUR CLIENTS SECTION -->
    <section id="clients" class="clients-section section-padding">
        <div class="container">
            <h2 class="section-title text-center">Our Clients</h2>

            <div class="clients-grid" id="clientsGrid">
                <div class="client-card">
                    <img src="assets/images/client-vvu.png" alt="Valley View University">
                </div>
                <div class="client-card">
                    <img src="assets/images/client-greensprout.jpeg" alt="Green Sprout Montessori">
                </div>
                <div class="client-card">
                    <img src="assets/images/client-baccsod.png" alt="BACCSOD M'Anidaso">
                </div>
                <div class="client-card">
                    <img src="assets/images/client-nadkansco.png" alt="Nadkansco Company Limited">
                </div>
                <div class="client-card">
                    <img src="assets/images/client-aglow.jpeg" alt="Aglow Chicken">
                </div>
                <div class="client-card">
                    <img src="assets/images/client-cop.jpeg" alt="Partner Institution">
                </div>
            </div>

            <!-- Interactive Indicator Dots -->
            <div class="carousel-dots" id="clientDots" aria-label="Client showcase indicators">
                <button class="dot active" data-index="0" aria-label="Slide 1"></button>
                <button class="dot" data-index="1" aria-label="Slide 2"></button>
                <button class="dot" data-index="2" aria-label="Slide 3"></button>
                <button class="dot" data-index="3" aria-label="Slide 4"></button>
                <button class="dot" data-index="4" aria-label="Slide 5"></button>
                <button class="dot" data-index="5" aria-label="Slide 6"></button>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
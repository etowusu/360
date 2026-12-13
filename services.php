<?php
$pageTitle = 'Our Services | 360 Security Company Limited';
include 'includes/head.php';
?>
<!-- Dedicated Services Stylesheet -->
<link rel="stylesheet" href="assets/services.css">
<?php
include 'includes/header.php';

// Business WhatsApp Configuration (Ghana format: 233 + number without leading 0)
$whatsappNumber = '233509640629';
$defaultWaLink  = "https://wa.me/{$whatsappNumber}?text=" . urlencode("Hello 360 Security Company Limited, I would like to inquire about your security services.");

$services = [
    [
        'icon'        => 'fa-solid fa-user-shield',
        'badge'       => 'Physical Security',
        'title'       => 'Man Guard Security Services',
        'summary'     => 'We provide disciplined, well-trained security personnel to protect businesses, homes, events, and institutions with professionalism and reliability.',
        'highlights'  => [
            'Commercial & corporate premises',
            'Residential estates & private homes',
            'Event crowd & access control',
            'Day & night shift patrols'
        ],
        'wa_message'  => 'Hello 360 Security, I would like to request a quote or learn more about Man Guard Security Services.'
    ],
    [
        'icon'        => 'fa-solid fa-shield-halved',
        'badge'       => 'Capacity Building',
        'title'       => 'Security Guards Training',
        'summary'     => 'We deliver comprehensive training programs that equip guards with the skills, discipline, and confidence needed to perform effectively in real security environments.',
        'highlights'  => [
            'Access control & incident reporting',
            'Emergency response & drills',
            'Ethics, vigilance & customer conduct',
            'Practical field simulations'
        ],
        'wa_message'  => 'Hello 360 Security, I would like information on Security Guards Training programs.'
    ],
    [
        'icon'        => 'fa-solid fa-video',
        'badge'       => 'Electronic Surveillance',
        'title'       => 'Security Camera Installation',
        'summary'     => 'We install high-quality CCTV and surveillance systems to enhance monitoring, deter threats, and improve overall safety.',
        'highlights'  => [
            'Indoor & outdoor HD/IP cameras',
            'Remote viewing & recording setup',
            'Perimeter & entry-point coverage',
            'Routine system checks & support'
        ],
        'wa_message'  => 'Hello 360 Security, I need help with Security Camera Installation.'
    ],
    [
        'icon'        => 'fa-solid fa-clipboard-check',
        'badge'       => 'Risk & Advisory',
        'title'       => 'Security Consultancy (Security Advice)',
        'summary'     => 'We offer expert security assessment and guidance to help you identify risks and implement effective protective measures.',
        'highlights'  => [
            'Site vulnerability assessments',
            'Security policy & SOP planning',
            'Operational risk mitigation',
            'Tailored protection recommendations'
        ],
        'wa_message'  => 'Hello 360 Security, I would like to book a Security Consultancy session.'
    ],
    [
        'icon'        => 'fa-solid fa-bolt',
        'badge'       => 'Perimeter Defense',
        'title'       => 'Electric Wiring and Fencing',
        'summary'     => 'We provide professional electric wiring and secure electric fencing solutions to strengthen property protection and prevent unauthorized access.',
        'highlights'  => [
            'High-security perimeter fencing',
            'Alarm & deterrent integration',
            'Residential, farm & commercial walls',
            'Durable, clean installation'
        ],
        'wa_message'  => 'Hello 360 Security, I would like to inquire about Electric Wiring and Fencing.'
    ],
    [
        'icon'        => 'fa-solid fa-user-tie',
        'badge'       => 'Close Protection',
        'title'       => 'Private Bodyguard Training',
        'summary'     => 'We train elite personal bodyguards with advanced skills to ensure professional personal protection services.',
        'highlights'  => [
            'Executive & VIP protection drills',
            'Route planning & situational awareness',
            'Threat avoidance & de-escalation',
            'Discretion & tactical readiness'
        ],
        'wa_message'  => 'Hello 360 Security, I would like details on Private Bodyguard Training.'
    ]
];
?>

<main class="services-page">
    <!-- SERVICES PAGE BANNER -->
    <section class="services-hero" style="background-image: url('assets/images/hero-bg.jpg');">
        <div class="services-hero-overlay"></div>
        <div class="container services-hero-content">
            <span class="services-kicker">360 Security Company Limited</span>
            <h1 class="services-hero-title">Our Security Services</h1>
            <p class="services-hero-subtitle">Disciplined personnel, modern surveillance, and practical protection tailored to your property and operations.</p>
            <a href="<?php echo $defaultWaLink; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black">
                Request Service via WhatsApp
            </a>
        </div>
    </section>

    <!-- ALL SERVICES GRID (2 cards per row on mobile) -->
    <section class="services-catalog section-padding">
        <div class="container">
            <div class="catalog-header">
                <h2 class="section-title">What We Offer</h2>
                <div class="title-underline"></div>
            </div>

            <div class="catalog-grid">
                <?php foreach ($services as $service): ?>
                    <?php
                    $serviceWaUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($service['wa_message']);
                    ?>
                    <article class="catalog-card">
                        <div class="catalog-card-top">
                            <div class="catalog-icon">
                                <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                            </div>
                            <span class="catalog-badge"><?php echo htmlspecialchars($service['badge']); ?></span>
                        </div>

                        <h3 class="catalog-title"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="catalog-summary"><?php echo htmlspecialchars($service['summary']); ?></p>

                        <ul class="catalog-list">
                            <?php foreach ($service['highlights'] as $item): ?>
                                <li><?php echo htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="<?php echo $serviceWaUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black catalog-btn">
                            Inquire on WhatsApp
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SHARED CTA BANNER -->
    <?php include 'includes/cta.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
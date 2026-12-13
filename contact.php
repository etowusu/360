<?php
$pageTitle = 'Contact Us | 360 Security Company Limited';
include 'includes/head.php';
?>
<!-- Dedicated Contact Stylesheet -->
<link rel="stylesheet" href="assets/contact.css">
<?php
include 'includes/header.php';

// Business WhatsApp Configuration (Ghana format: 233 + number without leading 0)
$whatsappNumber = '233509640629';
$defaultWaLink  = "https://wa.me/{$whatsappNumber}?text=" . urlencode("Hello 360 Security Company Limited, I would like to get in touch regarding your services.");
?>

<main class="contact-page">
    <!-- CONTACT HERO BANNER -->
    <section class="contact-hero" style="background-image: url('assets/images/hero-bg.jpg');">
        <div class="contact-hero-overlay"></div>
        <div class="container contact-hero-content">
            <span class="contact-kicker">360 Security Company Limited</span>
            <h1 class="contact-hero-title">Contact Us</h1>
            <p class="contact-hero-subtitle">Reach out to our Accra or Techiman offices for security guards, guard training, CCTV installation, electric fencing, or security consultancy.</p>
            <a href="<?php echo $defaultWaLink; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black">
                Chat on WhatsApp Now
            </a>
        </div>
    </section>

    <!-- OFFICE BRANCHES & QUICK CONTACT CARDS (2 per row on mobile) -->
    <section class="contact-branches section-padding">
        <div class="container">
            <div class="section-header-left">
                <h2 class="section-title">Our Offices &amp; Channels</h2>
                <div class="title-underline"></div>
            </div>

            <div class="branches-grid">
                <!-- Accra Office -->
                <article class="branch-card">
                    <div class="branch-card-top">
                        <div class="branch-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <span class="branch-tag">Head / Regional Office</span>
                    </div>
                    <h3 class="branch-name">Accra Office</h3>
                    <p class="branch-detail"><strong>Location:</strong> Kanda Estates, Aboso Street</p>
                    <p class="branch-detail">
                        <strong>Phone:</strong>
                        <a href="tel:+233500733675">0500733675</a> /
                        <a href="tel:+233500733681">0500733681</a>
                    </p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security (Accra Office), I would like to make an inquiry.'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black branch-btn">
                        WhatsApp Accra
                    </a>
                </article>

                <!-- Techiman Office -->
                <article class="branch-card">
                    <div class="branch-card-top">
                        <div class="branch-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <span class="branch-tag">Branch Office</span>
                    </div>
                    <h3 class="branch-name">Techiman Office</h3>
                    <p class="branch-detail"><strong>Location:</strong> Opposite Nana Abena Market</p>
                    <p class="branch-detail">
                        <strong>Phone:</strong>
                        <a href="tel:+233509640701">0509640701</a> /
                        <a href="tel:+233509640670">0509640670</a>
                    </p>
                    <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode('Hello 360 Security (Techiman Office), I would like to make an inquiry.'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black branch-btn">
                        WhatsApp Techiman
                    </a>
                </article>

                <!-- Direct WhatsApp -->
                <article class="branch-card">
                    <div class="branch-card-top">
                        <div class="branch-icon">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <span class="branch-tag">Fastest Response</span>
                    </div>
                    <h3 class="branch-name">Business WhatsApp</h3>
                    <p class="branch-detail"><strong>Number:</strong> 0509640629</p>
                    <p class="branch-detail"><strong>Hours:</strong> Mon &ndash; Sat, 8:00 AM &ndash; 6:00 PM</p>
                    <a href="<?php echo $defaultWaLink; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black branch-btn">
                        Message 0509640629
                    </a>
                </article>

                <!-- Email -->
                <article class="branch-card">
                    <div class="branch-card-top">
                        <div class="branch-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <span class="branch-tag">Official Email</span>
                    </div>
                    <h3 class="branch-name">Email Desk</h3>
                    <p class="branch-detail"><strong>Email:</strong> <a href="mailto:info@360securitygh.com">info@360securitygh.com</a></p>
                    <p class="branch-detail"><strong>For:</strong> Proposals, contracts &amp; general info</p>
                    <a href="mailto:info@360securitygh.com?subject=<?php echo urlencode('Security Inquiry - 360 Security Company Limited'); ?>" class="btn btn-black branch-btn">
                        Send Email
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- WHATSAPP QUICK INQUIRY & MAP SECTION -->
    <section class="map-inquiry-section section-padding">
        <div class="container map-inquiry-grid">
            <!-- Left: Direct-to-WhatsApp Inquiry Builder (No Backend) -->
            <div class="inquiry-box">
                <h2 class="section-title">Send a Quick Message</h2>
                <p class="inquiry-intro">Fill in your details below and click to send your inquiry directly to our WhatsApp desk (<strong>0509640629</strong>).</p>

                <form id="whatsappInquiryForm" data-wa-number="<?php echo htmlspecialchars($whatsappNumber); ?>" novalidate>
                    <!-- Honeypot field (hidden from real users) -->
                    <div class="hp-field" aria-hidden="true">
                        <label for="waWebsite">Website</label>
                        <input type="text" id="waWebsite" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="waName">Your Name</label>
                        <input type="text" id="waName" name="name" placeholder="Enter your full name" maxlength="80" required>
                    </div>

                    <div class="form-group">
                        <label for="waPhone">Phone / WhatsApp Number</label>
                        <input type="tel" id="waPhone" name="phone" placeholder="e.g. 024XXXXXXX" maxlength="20" required>
                    </div>

                    <div class="form-group">
                        <label for="waService">Service Needed</label>
                        <select id="waService" name="service">
                            <option value="Man Guard Security Services">Man Guard Security Services</option>
                            <option value="Security Guards Training">Security Guards Training</option>
                            <option value="Security Camera Installation">Security Camera Installation</option>
                            <option value="Security Consultancy (Security Advice)">Security Consultancy (Security Advice)</option>
                            <option value="Electric Wiring and Fencing">Electric Wiring and Fencing</option>
                            <option value="Private Bodyguard Training">Private Bodyguard Training</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="waMessage">Message / Location Details</label>
                        <textarea id="waMessage" name="message" rows="4" placeholder="Tell us your location and what you need..." maxlength="500" required></textarea>
                    </div>

                    <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"></p>

                    <button type="submit" id="waSubmitBtn" class="btn btn-black form-submit-btn">
                        <i class="fa-brands fa-whatsapp"></i> Send via WhatsApp
                    </button>
                </form>
            </div>

            <!-- Right: Embedded Google Map -->
            <div class="map-box">
                <h2 class="section-title">Find Us on the Map</h2>
                <p class="map-intro">Use the map below to view our location and plan your visit.</p>
                <div class="map-frame-wrapper">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3970.8818053027017!2d-0.19411252501456838!3d5.584483594396282!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfdf9b0ffcdf8cb3%3A0x4cb95d44935953a2!2sDision%20Group!5e0!3m2!1sen!2sgh!4v1797159013733!5m2!1sen!2sgh" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="360 Security Location Map"></iframe>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('whatsappInquiryForm');
    const submitBtn = document.getElementById('waSubmitBtn');
    const feedback = document.getElementById('formFeedback');
    if (!form || !submitBtn || !feedback) return;

    const COOLDOWN_MS = 4000;
    let cooldownTimer = null;

    const cleanText = (val, maxLen) => {
        return val
            .replace(/[\u0000-\u001F\u007F]/g, '')
            .replace(/\s+/g, ' ')
            .trim()
            .slice(0, maxLen);
    };

    const setMessage = (msg, isError = false) => {
        feedback.textContent = msg;
        feedback.classList.toggle('is-error', isError);
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // 1. Honeypot check
        const honeypot = document.getElementById('waWebsite');
        if (honeypot && honeypot.value.trim() !== '') {
            return;
        }

        // 2. Cooldown guard against double-taps / rapid repeats
        if (submitBtn.disabled) {
            return;
        }

        // 3. Input cleanup & basic validation
        const name = cleanText(document.getElementById('waName').value, 80);
        const phoneRaw = cleanText(document.getElementById('waPhone').value, 20);
        const phoneDigits = phoneRaw.replace(/[^\d+]/g, '');
        const service = cleanText(document.getElementById('waService').value, 80);
        const message = cleanText(document.getElementById('waMessage').value, 500);

        if (name.length < 2) {
            setMessage('Please enter your name.', true);
            return;
        }
        if (phoneDigits.length < 7) {
            setMessage('Please enter a valid phone or WhatsApp number.', true);
            return;
        }
        if (message.length < 5) {
            setMessage('Please enter a short message or location detail.', true);
            return;
        }

        setMessage('Opening WhatsApp...');

        const waNumber = form.getAttribute('data-wa-number') || '233509640629';
        const text =
            `Hello 360 Security Company Limited,\n` +
            `Name: ${name}\n` +
            `Phone: ${phoneRaw}\n` +
            `Service: ${service}\n` +
            `Message: ${message}`;

        const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank', 'noopener,noreferrer');

        // Start short cooldown
        submitBtn.disabled = true;
        const originalHtml = submitBtn.innerHTML;
        submitBtn.textContent = 'Please wait...';

        clearTimeout(cooldownTimer);
        cooldownTimer = setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
            setMessage('');
        }, COOLDOWN_MS);
    });
});
</script>

<?php include 'includes/footer.php'; ?>
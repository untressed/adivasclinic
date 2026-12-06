<?php
/**
 * Homepage Template - Barbie World Studio Aesthetic for Adiva's Clinic
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main barbie-site-main">

    <!-- ═══ BARBIE WORLD STYLE HERO SECTION ═══ -->
    <section class="barbie-hero-section">
        <!-- Full-Screen Background Video -->
        <div class="hero-video-bg" aria-hidden="true">
            <video
                class="hero-bg-video"
                autoplay
                muted
                loop
                playsinline
                preload="auto"
                poster="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-portrait.jpg' ); ?>"
            >
                <source src="<?php echo esc_url( get_template_directory_uri() . '/assets/videos/hero-bg.mp4' ); ?>" type="video/mp4">
            </video>
            <div class="hero-video-overlay"></div>
        </div>

        <div class="adivas-container barbie-hero-container">
            <div class="barbie-hero-grid">

                <!-- Left Content Column -->
                <div class="barbie-hero-content">
                    
                    <!-- Pill Badge (Matches screenshot: ♥ YOUR DOLLHOUSE OF BEAUTY) -->
                    <div class="dollhouse-badge">
                        <span class="heart-icon">♥</span>
                        <span class="badge-text"><?php esc_html_e( 'YOUR DOLLHOUSE OF BEAUTY', 'adivasclinic' ); ?></span>
                    </div>

                    <!-- Big Bold Title with Golden Cursive Tagline -->
                    <h1 class="barbie-hero-title">
                        <span class="title-bold-dark">Adiva's</span>
                        <span class="title-bold-dark">Clinic</span>
                        <span class="title-cursive-gold"><?php esc_html_e( 'Luxury Aesthetics, Natural Results.', 'adivasclinic' ); ?></span>
                    </h1>

                    <!-- Cursive Tagline (Matches screenshot: Enhancing your natural beauty the doll way.) -->
                    <p class="barbie-script-tagline">
                        <?php esc_html_e( 'Enhancing your natural beauty the doll way.', 'adivasclinic' ); ?>
                    </p>

                    <!-- Subtitle Description -->
                    <p class="barbie-lead-text">
                        <?php esc_html_e( 'Premium aesthetic treatments designed to define, refresh and sculpt your natural features with Level 4 clinical precision and authentic FDA-approved products.', 'adivasclinic' ); ?>
                    </p>

                    <!-- Action Buttons -->
                    <div class="barbie-hero-cta">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-hero-lg">
                            <span><?php esc_html_e( 'BOOK YOUR APPOINTMENT', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" class="btn-barbie-outline btn-hero-lg">
                            <span><?php esc_html_e( 'EXPLORE SERVICES', 'adivasclinic' ); ?></span>
                        </a>
                    </div>

                    <!-- Trust Signals Bar -->
                    <div class="barbie-trust-bar">
                        <div class="trust-pill">
                            <span class="trust-dot"></span>
                            <span><?php esc_html_e( 'Level 4 Qualified Practitioner', 'adivasclinic' ); ?></span>
                        </div>
                        <div class="trust-pill">
                            <span class="trust-dot"></span>
                            <span><?php esc_html_e( '100% Medical Grade & Insured', 'adivasclinic' ); ?></span>
                        </div>
                        <div class="trust-pill">
                            <span class="trust-dot"></span>
                            <span><?php esc_html_e( '5.0 ★ Client Satisfaction', 'adivasclinic' ); ?></span>
                        </div>
                    </div>

                </div>

                <!-- Right Visual Column: Rounded White Card with Floating Heart Badge (Matches screenshot) -->
                <div class="barbie-hero-visual">
                    <div class="barbie-portrait-frame">
                        <!-- Floating Heart Badge in Top-Right Corner -->
                        <div class="floating-heart-bubble">
                            <span>♥</span>
                        </div>

                        <!-- Portrait Artwork / Practitioner Visual -->
                        <div class="portrait-image-wrapper">
                            <img
                                src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-portrait.jpg' ); ?>"
                                alt="Practitioner Adiva - Adiva's Clinic Aesthetics Specialist"
                                class="portrait-avatar-img"
                                width="440"
                                height="550"
                                loading="eager"
                            />
                        </div>

                        <!-- Bottom Card Overlay Ribbon -->
                        <div class="portrait-overlay-ribbon">
                            <span class="ribbon-title"><?php esc_html_e( "ADIVA'S CLINIC STUDIO", 'adivasclinic' ); ?></span>
                            <span class="ribbon-subtitle"><?php esc_html_e( 'Bespoke Non-Surgical Aesthetics', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ═══ FEATURED SERVICES STRIP ═══ -->
    <section class="home-services-strip">
        <div class="adivas-container">
            <div class="section-header-centered">
                <div class="dollhouse-badge">
                    <span class="heart-icon">♥</span>
                    <span class="badge-text"><?php esc_html_e( 'OUR SPECIALISMS', 'adivasclinic' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Signature Aesthetic Treatments', 'adivasclinic' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Crafted to enhance your natural beauty with precision, safety, and artful contouring.', 'adivasclinic' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <div class="services-strip-grid">
                <a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" class="strip-card">
                    <div class="strip-card-thumb">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-1.jpg' ); ?>" alt="<?php esc_attr_e( 'Lip Top Up & Facial Fillers', 'adivasclinic' ); ?>" loading="lazy" />
                    </div>
                    <h3><?php esc_html_e( 'Lip Top Up & Fillers', 'adivasclinic' ); ?></h3>
                    <p><?php esc_html_e( 'Lip top ups, cheek, jawline, chin sculpting, non-surgical rhinoplasty, and under-eye filler.', 'adivasclinic' ); ?></p>
                    <span class="strip-card-link"><?php esc_html_e( 'From £60.00', 'adivasclinic' ); ?> &rarr;</span>
                </a>

                <a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" class="strip-card">
                    <div class="strip-card-thumb">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/anti-wrinkle.jpg' ); ?>" alt="<?php esc_attr_e( 'Botox 2 Areas', 'adivasclinic' ); ?>" loading="lazy" />
                    </div>
                    <h3><?php esc_html_e( 'Botox 2 Areas', 'adivasclinic' ); ?></h3>
                    <p><?php esc_html_e( 'Targeted dual-area smoothing of forehead and frown lines with natural expression.', 'adivasclinic' ); ?></p>
                    <span class="strip-card-link"><?php esc_html_e( '£240.00', 'adivasclinic' ); ?> &rarr;</span>
                </a>

                <a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" class="strip-card">
                    <div class="strip-card-thumb">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/skin-booster.jpg' ); ?>" alt="<?php esc_attr_e( 'Microneedling X3 Package', 'adivasclinic' ); ?>" loading="lazy" />
                    </div>
                    <h3><?php esc_html_e( 'Microneedling X3 Package', 'adivasclinic' ); ?></h3>
                    <p><?php esc_html_e( '3-session collagen induction course for acne scars, pores, and smooth texture.', 'adivasclinic' ); ?></p>
                    <span class="strip-card-link"><?php esc_html_e( '£240.00', 'adivasclinic' ); ?> &rarr;</span>
                </a>

                <a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" class="strip-card">
                    <div class="strip-card-thumb">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/facial-skin.jpg' ); ?>" alt="<?php esc_attr_e( 'Hydrafacial & Consultation', 'adivasclinic' ); ?>" loading="lazy" />
                    </div>
                    <h3><?php esc_html_e( 'Hydrafacial & Consultation', 'adivasclinic' ); ?></h3>
                    <p><?php esc_html_e( '5-star rated deep-pore Hydrafacial (£80) and 1-on-1 facial aesthetic consultation (£40).', 'adivasclinic' ); ?></p>
                    <span class="strip-card-link"><?php esc_html_e( 'From £40.00', 'adivasclinic' ); ?> &rarr;</span>
                </a>
            </div>

            <div class="section-cta-center">
                <a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" class="btn-barbie-book">
                    <span><?php esc_html_e( 'VIEW ALL TREATMENTS & PRICING', 'adivasclinic' ); ?></span>
                    <span class="sparkle-icon">✦</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ═══ ABOUT & CLINIC STANDARD ═══ -->
    <section class="home-about-preview">
        <div class="adivas-container">
            <div class="about-preview-grid">
                <div class="about-preview-visual">
                    <div class="about-visual-card">
                        <span class="vc-label"><?php esc_html_e( 'THE ADIVA STANDARD', 'adivasclinic' ); ?></span>
                        <h3><?php esc_html_e( 'Clinical Excellence Meets Artistic Vision', 'adivasclinic' ); ?></h3>
                        <p style="color:rgba(255,255,255,0.85); font-size:0.92rem; line-height:1.65;">
                            <?php esc_html_e( 'Operating from a modern clinical environment with dedicated client parking, Level 4 practitioner certifications, and full insurance.', 'adivasclinic' ); ?>
                        </p>
                        <ul class="vc-list">
                            <li><?php esc_html_e( 'Level 4 Advanced Aesthetic Qualifications', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'FDA-Approved Medical Grade Injectables', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Allergy Patch Testing Protocols', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Emergency Hyaluronidase Ready', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Personalized Aftercare Support via WhatsApp', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <div class="about-preview-text">
                    <div class="dollhouse-badge">
                        <span class="heart-icon">♥</span>
                        <span class="badge-text"><?php esc_html_e( 'ABOUT OUR CLINIC', 'adivasclinic' ); ?></span>
                    </div>
                    <h2 class="section-title"><?php esc_html_e( 'Your Beauty, Sculpted With Subtlety & Care', 'adivasclinic' ); ?></h2>
                    <div class="section-divider" style="margin:0 0 24px;"></div>
                    <p class="about-preview-body">
                        <?php esc_html_e( "At Adiva’s Clinic, we believe the most stunning aesthetic enhancements are completely harmonious. We do not subscribe to exaggerated trends or unnatural alterations.", 'adivasclinic' ); ?>
                    </p>
                    <p class="about-preview-body">
                        <?php esc_html_e( "Combining comprehensive anatomical mastery with an eye for feminine elegance, our practitioner tailors every millilitre of product to match your unique face, lips, and contours.", 'adivasclinic' ); ?>
                    </p>
                    <div class="about-mini-badges">
                        <span class="mini-badge">✓ Level 4 Qualified</span>
                        <span class="mini-badge">✓ Fully Insured UK Practice</span>
                        <span class="mini-badge">✓ Medical Grade Products</span>
                        <span class="mini-badge">✓ Bespoke Aftercare</span>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn-barbie-book">
                        <span><?php esc_html_e( 'READ OUR FULL STORY', 'adivasclinic' ); ?></span>
                        <span class="sparkle-icon">✦</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ EDITORIAL QUOTE STRIP ═══ -->
    <section class="editorial-quote-section">
        <div class="adivas-container">
            <div class="quote-content-wrapper">
                <span class="gold-quote-mark">&ldquo;</span>
                <blockquote class="editorial-quote-text">
                    <?php esc_html_e( "True aesthetic excellence is never about altering who you are. It is the meticulous science of harmonizing your innate contours, restoring youthful radiance, and instilling supreme confidence.", 'adivasclinic' ); ?>
                </blockquote>
                <cite class="quote-author-tag"><?php esc_html_e( "— The Clinical Ethos at Adiva's Clinic", 'adivasclinic' ); ?></cite>
            </div>
        </div>
    </section>

    <!-- ═══ PACKAGES & SERIES PREVIEW ═══ -->
    <section class="home-packages-preview">
        <div class="adivas-container">
            <div class="section-header-centered">
                <div class="dollhouse-badge">
                    <span class="heart-icon">♥</span>
                    <span class="badge-text"><?php esc_html_e( '3-SESSION SERIES', 'adivasclinic' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Signature Treatment Packages', 'adivasclinic' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Course pricing tailored to achieve the highest longevity and transformation.', 'adivasclinic' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <div class="packages-grid">
                <div class="package-card">
                    <div>
                        <span class="package-badge"><?php esc_html_e( 'MOST POPULAR', 'adivasclinic' ); ?></span>
                        <h3 class="package-name"><?php esc_html_e( 'Lumi Eyes Brightening Series', 'adivasclinic' ); ?></h3>
                        <div class="package-price-wrap">
                            <span class="package-price-tag"><?php esc_html_e( 'Course of 3 Sessions', 'adivasclinic' ); ?></span>
                            <span class="package-savings"><?php esc_html_e( 'Save 20% vs single session price', 'adivasclinic' ); ?></span>
                        </div>
                        <p class="package-desc"><?php esc_html_e( 'Cellular regenerative DNA technology targeting under-eye dark circles, hollows, and fatigue.', 'adivasclinic' ); ?></p>
                    </div>
                    <div class="package-footer">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block"><?php esc_html_e( 'Enquire for Course', 'adivasclinic' ); ?></a>
                    </div>
                </div>

                <div class="package-card featured-package">
                    <div>
                        <span class="package-badge"><span class="package-badge-pink"><?php esc_html_e( 'ULTIMATE PROTOCOL', 'adivasclinic' ); ?></span></span>
                        <h3 class="package-name"><?php esc_html_e( 'Profhilo® Bioremodeling', 'adivasclinic' ); ?></h3>
                        <div class="package-price-wrap">
                            <span class="package-price-tag"><?php esc_html_e( 'Full 2-Session Course', 'adivasclinic' ); ?></span>
                            <span class="package-savings"><?php esc_html_e( '+ Maintenance treatment included', 'adivasclinic' ); ?></span>
                        </div>
                        <p class="package-desc"><?php esc_html_e( 'The premier non-volumizing hyaluronic bioremodeling protocol for skin laxity and glow.', 'adivasclinic' ); ?></p>
                    </div>
                    <div class="package-footer">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block"><?php esc_html_e( 'Book Complete Protocol', 'adivasclinic' ); ?></a>
                    </div>
                </div>

                <div class="package-card">
                    <div>
                        <span class="package-badge"><?php esc_html_e( 'EVENT READY', 'adivasclinic' ); ?></span>
                        <h3 class="package-name"><?php esc_html_e( 'Glass Skin Transformation', 'adivasclinic' ); ?></h3>
                        <div class="package-price-wrap">
                            <span class="package-price-tag"><?php esc_html_e( '3-Session Course', 'adivasclinic' ); ?></span>
                            <span class="package-savings"><?php esc_html_e( 'HydraFacial + Microneedling', 'adivasclinic' ); ?></span>
                        </div>
                        <p class="package-desc"><?php esc_html_e( 'Vortex extraction, peeling, and microneedling collagen induction over 8 weeks.', 'adivasclinic' ); ?></p>
                    </div>
                    <div class="package-footer">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block"><?php esc_html_e( 'Enquire for Course', 'adivasclinic' ); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ CALL TO ACTION BANNER ═══ -->
    <section class="barbie-cta-banner">
        <div class="adivas-container">
            <div class="dollhouse-badge" style="background:#fff; margin-bottom:16px;">
                <span class="heart-icon">♥</span>
                <span class="badge-text" style="color:#FF2B85;"><?php esc_html_e( 'JOIN THE ADIVA EXPERIENCE', 'adivasclinic' ); ?></span>
            </div>
            <h2 class="cta-banner-title"><?php esc_html_e( 'Ready To Enhance Your Natural Beauty?', 'adivasclinic' ); ?></h2>
            <p class="cta-banner-subtitle"><?php esc_html_e( 'Book your £40 consultation today. Slots fill quickly — early reservation recommended.', 'adivasclinic' ); ?></p>
            <div class="cta-banner-buttons">
                <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-white btn-hero-lg">
                    <span><?php esc_html_e( 'BOOK CONSULTATION NOW', 'adivasclinic' ); ?></span>
                    <span class="sparkle-icon">✦</span>
                </a>
                <a href="https://wa.me/447741877254" class="btn-barbie-outline-white btn-hero-lg" target="_blank" rel="noopener noreferrer">
                    <span><?php esc_html_e( 'WHATSAPP ENQUIRIES', 'adivasclinic' ); ?></span>
                </a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>

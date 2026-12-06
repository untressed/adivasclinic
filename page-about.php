<?php
/**
 * Template Name: About Page
 * Description: Practitioner and Clinic profile for Adiva's Clinic Studio in Windsor, Berkshire.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <div class="dollhouse-badge">
                <span class="heart-icon">♥</span>
                <span class="badge-text"><?php esc_html_e( 'OUR STORY & ETHOS · WINDSOR, BERKSHIRE', 'adivasclinic' ); ?></span>
            </div>
            <h1 class="page-title"><?php esc_html_e( "About Adiva's Clinic Studio", 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Level 4 certified aesthetic mastery built on clinical precision, natural facial harmony, and authentic FDA-approved injectables.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> About</p>
        </div>
    </header>

    <section class="about-page-section">
        <div class="adivas-container">
            <div class="about-page-grid">
                
                <!-- Left Visual Box -->
                <div class="about-visual-pink">
                    <div class="about-specialist-photo">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/adiva-specialist.jpg' ); ?>" alt="<?php esc_attr_e( 'Adiva - Aesthetic Specialist', 'adivasclinic' ); ?>" loading="lazy" />
                    </div>
                    <span class="dollhouse-badge" style="margin-bottom:12px;">
                        <span class="heart-icon">♥</span>
                        <span class="badge-text"><?php esc_html_e( 'THE ADIVA STANDARD', 'adivasclinic' ); ?></span>
                    </span>
                    <h3><?php esc_html_e( 'Clinical Mastery Meets Aesthetic Precision', 'adivasclinic' ); ?></h3>
                    
                    <div class="about-num-list">
                        <div class="about-num-item">
                            <span class="a-num">01</span>
                            <div class="a-num-text">
                                <strong><?php esc_html_e( 'Level 4 Certified Practitioner', 'adivasclinic' ); ?></strong>
                                <p><?php esc_html_e( 'Accredited under the UK’s highest aesthetic clinical competency frameworks.', 'adivasclinic' ); ?></p>
                            </div>
                        </div>
                        <div class="about-num-item">
                            <span class="a-num">02</span>
                            <div class="a-num-text">
                                <strong><?php esc_html_e( 'FDA-Approved Medical Grade Products', 'adivasclinic' ); ?></strong>
                                <p><?php esc_html_e( 'Only authentic, batch-verified pharmaceutical grade injectables.', 'adivasclinic' ); ?></p>
                            </div>
                        </div>
                        <div class="about-num-item">
                            <span class="a-num">03</span>
                            <div class="a-num-text">
                                <strong><?php esc_html_e( 'Comprehensive Consultations (£40)', 'adivasclinic' ); ?></strong>
                                <p><?php esc_html_e( 'Your facial structure, goals, and safety come before any needle.', 'adivasclinic' ); ?></p>
                            </div>
                        </div>
                        <div class="about-num-item">
                            <span class="a-num">04</span>
                            <div class="a-num-text">
                                <strong><?php esc_html_e( 'Windsor Clinical Studio With Parking', 'adivasclinic' ); ?></strong>
                                <p><?php esc_html_e( 'Serene private treatment suite with dedicated on-site parking.', 'adivasclinic' ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Text -->
                <div class="about-page-text">
                    <div class="dollhouse-badge">
                        <span class="heart-icon">♥</span>
                        <span class="badge-text"><?php esc_html_e( 'MEET ADIVA', 'adivasclinic' ); ?></span>
                    </div>
                    <h2 class="section-title"><?php esc_html_e( 'Redefining Aesthetics Through Subtle Harmony', 'adivasclinic' ); ?></h2>
                    <div class="section-divider" style="margin:0 0 24px;"></div>
                    <p class="about-page-body">
                        <?php esc_html_e( "At Adiva’s Clinic, we believe the greatest aesthetic work is undetectable. We do not subscribe to exaggerated trends or 'one-size-fits-all' injections. Every face possesses unique proportions, muscle dynamics, and beauty.", 'adivasclinic' ); ?>
                    </p>
                    <p class="about-page-body">
                        <?php esc_html_e( "Our practitioner, Adiva, holds accredited Level 4 advanced qualifications in cosmetic injectables, dermal filler artistry, and clinical skin rejuvenation. Combining extensive anatomical expertise with an artistic eye, we sculpt subtle, elegant results that elevate your confidence.", 'adivasclinic' ); ?>
                    </p>
                    <p class="about-page-body">
                        <?php esc_html_e( "Operating out of our private Windsor, Berkshire studio, we offer private parking, total medical discretion, and tailored consultations to ensure your aesthetic journey is completely relaxed and enjoyable.", 'adivasclinic' ); ?>
                    </p>

                    <div class="about-qual-grid">
                        <div class="qual-box">♥ <?php esc_html_e( 'Level 4 Certified', 'adivasclinic' ); ?></div>
                        <div class="qual-box">♥ <?php esc_html_e( 'Fully Insured UK Practice', 'adivasclinic' ); ?></div>
                        <div class="qual-box">♥ <?php esc_html_e( 'Allergy Patch Testing', 'adivasclinic' ); ?></div>
                        <div class="qual-box">♥ <?php esc_html_e( 'Emergency Reversal Ready', 'adivasclinic' ); ?></div>
                    </div>

                    <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book">
                        <span><?php esc_html_e( 'BOOK YOUR CONSULTATION', 'adivasclinic' ); ?></span>
                        <span class="sparkle-icon">✦</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="about-values-section">
        <div class="adivas-container">
            <div class="section-header-centered">
                <div class="dollhouse-badge">
                    <span class="heart-icon">♥</span>
                    <span class="badge-text"><?php esc_html_e( 'OUR VALUES', 'adivasclinic' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'The Principles That Guide Every Treatment', 'adivasclinic' ); ?></h2>
                <div class="section-divider"></div>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🛡</div>
                    <h4><?php esc_html_e( 'Safety Without Compromise', 'adivasclinic' ); ?></h4>
                    <p><?php esc_html_e( 'Every procedure is underpinned by sterile clinical protocols. Emergency reversal agents are always in clinic.', 'adivasclinic' ); ?></p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🎨</div>
                    <h4><?php esc_html_e( 'Artistic Balance', 'adivasclinic' ); ?></h4>
                    <p><?php esc_html_e( 'We approach your face as a unique canvas, sculpting subtle natural contouring that complements your features.', 'adivasclinic' ); ?></p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h4><?php esc_html_e( 'Honest Clinical Guidance', 'adivasclinic' ); ?></h4>
                    <p><?php esc_html_e( 'We will always advise you truthfully. If a treatment will not benefit your facial balance, we will say so.', 'adivasclinic' ); ?></p>
                </div>
                <div class="value-card">
                    <div class="value-icon">♥</div>
                    <h4><?php esc_html_e( 'Lasting Client Care', 'adivasclinic' ); ?></h4>
                    <p><?php esc_html_e( 'Our Windsor clients return time and again because they trust Adiva with their confidence and facial aesthetics.', 'adivasclinic' ); ?></p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>

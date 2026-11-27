<?php
/**
 * Template Name: Packages Page
 * Description: 3-Session Packages and Series for Adiva's Clinic Studio.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <div class="dollhouse-badge">
                <span class="heart-icon">♥</span>
                <span class="badge-text"><?php esc_html_e( 'CURATED SERIES & SAVINGS', 'adivasclinic' ); ?></span>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Signature Treatment Packages', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Aesthetic treatments deliver the highest longevity when performed in structured courses. Enjoy exclusive course pricing on our high-demand protocols.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> Packages</p>
        </div>
    </header>

    <section class="packages-page-section">
        <div class="adivas-container">
            <div class="section-header-centered">
                <div class="dollhouse-badge">
                    <span class="heart-icon">♥</span>
                    <span class="badge-text"><?php esc_html_e( 'STRUCTURED PROTOCOLS', 'adivasclinic' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( '3-Session Treatment Courses', 'adivasclinic' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Curated courses designed to maximize collagen remodeling, contour lifting, and cellular radiance.', 'adivasclinic' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <div class="packages-grid">
                <!-- Package 1: Lumi Eyes -->
                <div class="package-card">
                    <div>
                        <span class="package-badge"><?php esc_html_e( 'MOST POPULAR', 'adivasclinic' ); ?></span>
                        <h3 class="package-name"><?php esc_html_e( 'Lumi Eyes Brightening Series', 'adivasclinic' ); ?></h3>
                        <div class="package-price-wrap">
                            <span class="package-price-tag"><?php esc_html_e( 'Course of 3 Sessions', 'adivasclinic' ); ?></span>
                            <span class="package-savings"><?php esc_html_e( 'Save 20% vs single session price', 'adivasclinic' ); ?></span>
                        </div>
                        <p class="package-desc"><?php esc_html_e( 'Full 3-stage cellular regeneration course targeted at completely restoring the under-eye area and permanently banishing fatigue.', 'adivasclinic' ); ?></p>
                        <ul class="package-list">
                            <li><span>♥</span> <?php esc_html_e( '3 × Lumi Eyes / Polynucleotides sessions', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Pre-treatment lymphatic mapping & prep', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Sessions spaced 3–4 weeks apart', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Full post-procedure aftercare kit included', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                    <div class="package-footer">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block">
                            <span><?php esc_html_e( 'Enquire for Course', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>

                <!-- Package 2: Profhilo -->
                <div class="package-card featured-package">
                    <div>
                        <span class="package-badge"><span class="package-badge-pink"><?php esc_html_e( 'ULTIMATE PROTOCOL', 'adivasclinic' ); ?></span></span>
                        <h3 class="package-name"><?php esc_html_e( 'Profhilo® Bioremodeling', 'adivasclinic' ); ?></h3>
                        <div class="package-price-wrap">
                            <span class="package-price-tag"><?php esc_html_e( 'Full 2-Session Protocol', 'adivasclinic' ); ?></span>
                            <span class="package-savings"><?php esc_html_e( '+ Maintenance treatment included', 'adivasclinic' ); ?></span>
                        </div>
                        <p class="package-desc"><?php esc_html_e( 'The gold standard protocol for dermal laxity, deep hydration, and total skin lifting without altering facial geometry.', 'adivasclinic' ); ?></p>
                        <ul class="package-list">
                            <li><span>♥</span> <?php esc_html_e( '2 × Complete 5-Point BAP Profhilo sessions', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( '1 × Maintenance hydration treatment', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Stimulates 4 types of native collagen', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Dedicated follow-up review appointments', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                    <div class="package-footer">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block">
                            <span><?php esc_html_e( 'Book Complete Protocol', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>

                <!-- Package 3: Glass Skin -->
                <div class="package-card">
                    <div>
                        <span class="package-badge"><?php esc_html_e( 'EVENT READY', 'adivasclinic' ); ?></span>
                        <h3 class="package-name"><?php esc_html_e( 'Bridal & Event Glass Skin Series', 'adivasclinic' ); ?></h3>
                        <div class="package-price-wrap">
                            <span class="package-price-tag"><?php esc_html_e( '3-Session Transformation', 'adivasclinic' ); ?></span>
                            <span class="package-savings"><?php esc_html_e( 'HydraFacial + Microneedling combo', 'adivasclinic' ); ?></span>
                        </div>
                        <p class="package-desc"><?php esc_html_e( 'Staged clinical skin transformation over 8 weeks to clear pores, smooth texture, and unlock radiant glass skin for your big event.', 'adivasclinic' ); ?></p>
                        <ul class="package-list">
                            <li><span>♥</span> <?php esc_html_e( '2 × Deep Vortex HydraFacial sessions', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( '1 × Precision Collagen Microneedling', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Medical-grade peptide & hyaluronic infusion', 'adivasclinic' ); ?></li>
                            <li><span>♥</span> <?php esc_html_e( 'Zero downtime — progressive skin refinement', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                    <div class="package-footer">
                        <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block">
                            <span><?php esc_html_e( 'Enquire for Course', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Policy Box -->
            <div style="max-width:760px; margin:50px auto 0; background:#FFFFFF; border:2px solid rgba(255,43,133,0.18); border-radius:var(--radius-card); padding:32px; text-align:center; box-shadow:var(--shadow-card);">
                <p style="font-size:0.92rem; color:var(--plum-mid); line-height:1.65;">
                    <strong style="color:var(--barbie-pink);"><?php esc_html_e( 'Please Note:', 'adivasclinic' ); ?></strong>
                    <?php esc_html_e( ' All series packages require a non-refundable deposit to secure your course dates in Windsor, Berkshire. Package sessions are non-transferable and must be redeemed within 6 months of booking.', 'adivasclinic' ); ?>
                </p>
                <div style="margin-top:20px;">
                    <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book">
                        <span><?php esc_html_e( 'BOOK A CONSULTATION TO GET STARTED', 'adivasclinic' ); ?></span>
                        <span class="sparkle-icon">✦</span>
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>

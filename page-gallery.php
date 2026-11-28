<?php
/**
 * Template Name: Gallery Page
 * Description: Before & After transformations gallery matching Barbie World Studio layout for Adiva's Clinic.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <span class="hero-subheading"><?php esc_html_e( 'REAL TRANSFORMATIONS · WINDSOR, BERKSHIRE', 'adivasclinic' ); ?></span>
            <h1 class="page-title"><?php esc_html_e( 'Before & After Gallery', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Explore our portfolio of authentic client transformations. Subtle, refined, and beautifully natural results performed by Level 4 practitioner Adiva.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> Gallery</p>
        </div>
    </header>

    <section class="gallery-page-section">
        <div class="adivas-container">

            <div class="section-header-centered">
                <div class="dollhouse-badge">
                    <span class="heart-icon">♥</span>
                    <span class="badge-text"><?php esc_html_e( 'PORTFOLIO & CASE STUDIES', 'adivasclinic' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Client Transformations', 'adivasclinic' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Every treatment is bespoke. We focus on enhancing innate facial harmony without ever overfilling.', 'adivasclinic' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <!-- Gallery Filter Pills -->
            <div style="text-align:center; margin-bottom:44px;">
                <div class="treatment-filter-pills" role="tablist">
                    <button class="filter-pill active" data-filter="all"><?php esc_html_e( 'All Work', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="russian-lips"><?php esc_html_e( 'Russian Lips', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="lip-fillers"><?php esc_html_e( 'Classic Volume', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="anti-wrinkle"><?php esc_html_e( 'Anti-Wrinkle', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="skin-boosters"><?php esc_html_e( 'Skin Boosters', 'adivasclinic' ); ?></button>
                </div>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-showcase-grid">

                <!-- Case 1: Russian Lips -->
                <div class="gallery-card" data-category="russian-lips">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-1.jpg' ); ?>" alt="<?php esc_attr_e( 'Heart-Shaped Russian Lip Lift', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Signature Russian Lips', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Heart-Shaped Russian Lip Lift (1.0ml)', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Client requested defined cupid’s bow elevation with a strictly flat side profile. Injected with vertical micro-droplets using FDA-approved hyaluronic acid.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 45 mins</span>
                            <span>✓ Zero duckiness</span>
                            <span>From £90</span>
                        </div>
                    </div>
                </div>

                <!-- Case 2: Classic Lip Filler -->
                <div class="gallery-card" data-category="lip-fillers">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-2.jpg' ); ?>" alt="<?php esc_attr_e( 'Classic Lip Filler Volume Restoration', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Natural Lip Restoration', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Subtle 0.5ml Volume Restoration', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Gentle symmetry balancing and deep hydration for a soft, undetectable everyday natural enhancement.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 30 mins</span>
                            <span>✓ Soft texture</span>
                            <span>From £60</span>
                        </div>
                    </div>
                </div>

                <!-- Case 3: Natural Lip Enhancement -->
                <div class="gallery-card" data-category="lip-fillers">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-3.jpg' ); ?>" alt="<?php esc_attr_e( 'Natural Lip Enhancement', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Lip Perfection', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Natural Lip Enhancement & Border', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Precision vermilion border definition and soft central fullness tailored to preserve natural lip movement.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 30 mins</span>
                            <span>✓ Balanced symmetry</span>
                            <span>From £60</span>
                        </div>
                    </div>
                </div>

                <!-- Case 4: Anti-Wrinkle -->
                <div class="gallery-card" data-category="anti-wrinkle">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/anti-wrinkle.jpg' ); ?>" alt="<?php esc_attr_e( 'Upper Face Anti-Wrinkle Rejuvenation', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Anti-Wrinkle (Botox)', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Upper Face Rejuvenation', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Softened dynamic frown lines and crow’s feet while fully retaining natural eyebrow movement and facial expressions.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 30 mins</span>
                            <span>✓ No frozen look</span>
                            <span>From £120</span>
                        </div>
                    </div>
                </div>

                <!-- Case 5: Profhilo & Skin Boosters -->
                <div class="gallery-card" data-category="skin-boosters">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/skin-booster.jpg' ); ?>" alt="<?php esc_attr_e( 'Profhilo Skin Booster Transformation', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Bioremodeling', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Profhilo® & Skin Booster Glow', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( '5-point BAP technique stimulated collagen and elastin, restoring mid-face firmness without adding artificial filler volume.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 2 Sessions</span>
                            <span>✓ Pore tightening</span>
                            <span>From £150</span>
                        </div>
                    </div>
                </div>

                <!-- Case 6: Clinical Facials -->
                <div class="gallery-card" data-category="skin-boosters">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/facial-skin.jpg' ); ?>" alt="<?php esc_attr_e( 'HydraFacial & Glass Skin Protocol', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Clinical Resurfacing', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'HydraFacial & Microneedling', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Deep vortex extraction and collagen induction for smooth, luminous glass-skin texture with minimal downtime.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 45 mins</span>
                            <span>✓ Glass-skin glow</span>
                            <span>From £80</span>
                        </div>
                    </div>
                </div>

                <!-- Case 7: Russian Lips Artistry -->
                <div class="gallery-card" data-category="russian-lips">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-4.jpg' ); ?>" alt="<?php esc_attr_e( 'Lip Perfection Artistry', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Signature Russian Lips', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Crisp Cupid’s Bow Sculpting', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Refined vertical height and sharp lip border definition tailored to harmonize with the chin and midface.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 45 mins</span>
                            <span>✓ Crisp border</span>
                            <span>From £90</span>
                        </div>
                    </div>
                </div>

                <!-- Case 8: Volume Enhancement -->
                <div class="gallery-card" data-category="lip-fillers">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-5.jpg' ); ?>" alt="<?php esc_attr_e( 'Russian Lips Volume Enhancement', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Volume Enhancement', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Balanced Upper & Lower Lip Volume', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Restored proportion between upper and lower lip pillows for a plump, hydrated, camera-ready finish.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 30 mins</span>
                            <span>✓ Hydrated finish</span>
                            <span>From £60</span>
                        </div>
                    </div>
                </div>

                <!-- Case 9: Lip Showcase -->
                <div class="gallery-card" data-category="russian-lips">
                    <div class="gallery-media-frame">
                        <div class="gallery-photo-wrap">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/lips-6.jpg' ); ?>" alt="<?php esc_attr_e( 'Aesthetic Lip Showcase', 'adivasclinic' ); ?>" class="gallery-photo-img" loading="lazy" />
                            <span class="split-tag tag-after"><?php esc_html_e( 'CLINICAL RESULT', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                    <div class="gallery-card-body">
                        <span class="gallery-cat-badge"><?php esc_html_e( 'Bespoke Contouring', 'adivasclinic' ); ?></span>
                        <h3 class="gallery-item-title"><?php esc_html_e( 'Soft Pillow Lip Contour', 'adivasclinic' ); ?></h3>
                        <p class="gallery-item-desc"><?php esc_html_e( 'Smooth, lump-free hyaluronic acid placement delivering supple softness and natural facial balance.', 'adivasclinic' ); ?></p>
                        <div class="gallery-meta-row">
                            <span>⏱ 45 mins</span>
                            <span>✓ FDA-approved filler</span>
                            <span>From £90</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Booking Banner -->
            <div class="gallery-cta-box">
                <h3><?php esc_html_e( 'Inspired By What You See?', 'adivasclinic' ); ?></h3>
                <p><?php esc_html_e( 'Book a £40 consultation with Adiva in Windsor, Berkshire. We will discuss your goals and formulate your tailored treatment plan.', 'adivasclinic' ); ?></p>
                <div class="gallery-cta-btns">
                    <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book">
                        <span><?php esc_html_e( 'BOOK YOUR CONSULTATION', 'adivasclinic' ); ?></span>
                        <span class="sparkle-icon">✦</span>
                    </a>
                    <a href="https://wa.me/447741877254" class="btn-barbie-outline" target="_blank" rel="noopener noreferrer">
                        <span><?php esc_html_e( 'CHAT ON WHATSAPP', 'adivasclinic' ); ?></span>
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>

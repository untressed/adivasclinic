<?php
/**
 * Template Name: Treatments Page
 * Description: Services and Treatments menu for Adiva's Clinic Studio.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <div class="dollhouse-badge">
                <span class="heart-icon">♥</span>
                <span class="badge-text"><?php esc_html_e( 'CLINICAL SERVICES · WINDSOR, BERKSHIRE', 'adivasclinic' ); ?></span>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Our Aesthetic Treatments', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Level 4 certified precision, authentic FDA-approved medical injectables, and an artistic commitment to natural facial harmony.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> Treatments</p>
        </div>
    </header>

    <section class="treatments-page-section">
        <div class="adivas-container">

            <!-- Treatment Search & Filter Controls (Matches adivasclinic.com/book) -->
            <div class="treatments-control-panel">
                <div class="treatment-search-wrapper">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="treatmentSearchInput" class="treatment-search-input" placeholder="<?php esc_attr_e( 'Search treatments (e.g. Jaw line, Hydrafacial, Botox, Cheek filler)...', 'adivasclinic' ); ?>" aria-label="<?php esc_attr_e( 'Search treatments', 'adivasclinic' ); ?>">
                </div>

                <div class="treatment-filter-pills" role="tablist">
                    <button class="filter-pill active" data-filter="all"><?php esc_html_e( 'All Treatments', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="contour"><?php esc_html_e( 'Facial Contouring', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="lips"><?php esc_html_e( 'Lip Sculpting', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="wrinkle"><?php esc_html_e( 'Anti-Wrinkle (Botox)', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="facials"><?php esc_html_e( 'Hydrafacial & Packages', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="boosters"><?php esc_html_e( 'Skin Boosters', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-filter="consultation"><?php esc_html_e( 'Consultation', 'adivasclinic' ); ?></button>
                </div>
            </div>

            <!-- 01. Facial Contouring & Dermal Fillers -->
            <div class="treatment-category-block" data-category="contour">
                <div class="category-header">
                    <span class="category-num">01</span>
                    <div>
                        <h2><?php esc_html_e( 'Facial Contouring & Dermal Fillers', 'adivasclinic' ); ?></h2>
                        <p class="category-subtitle"><?php esc_html_e( 'Architectural volume restoration and profile balancing using medical-grade hyaluronic acid.', 'adivasclinic' ); ?></p>
                    </div>
                </div>
                <div class="treatment-detailed-grid">
                    <!-- Cheek Filler -->
                    <div class="treatment-detail-card" data-category="contour">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Cheek Filler', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£250.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'High-point cheekbone enhancement and midface structural support, lifting the lower face and defining youthful contours naturally.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Restores natural midface volume & projection', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Subtle lifting effect on nasolabial folds', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Premium cross-linked hyaluronic acid', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Cheek+Filler' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Jaw Line Filler -->
                    <div class="treatment-detail-card" data-category="contour">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Jaw Line Filler', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£250.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Sharp mandibular angle sculpting to sharpen the jawline, camouflage mild jowls, and create a sleek profile transition from chin to ear.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Sculpts and sharpens the mandibular border', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Defines separation between jaw and neck', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Custom structural density placement', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins · 24h Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Jaw+Line+Filler' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Chin Filler -->
                    <div class="treatment-detail-card" data-category="contour">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Chin Filler', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£190.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Elongates and harmonizes the lower facial third, correcting recessed chin profiles and softening the appearance of a double chin.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Corrects weak or recessed chin anatomy', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Balances facial symmetry and side profile', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Long-lasting structural enhancement', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Chin+Filler' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Non-Surgical Rhinoplasty -->
                    <div class="treatment-detail-card" data-category="contour">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Non Surgical Rhinoplasty', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£180.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Precision liquid nose reshaping to straighten dorsal humps, lift droopy nasal tips, and create a smooth, balanced nasal bridge without surgery.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Disguises dorsal humps and bumps', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Lifts and refines nasal tip angle', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Instant visual result with zero surgical downtime', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins · Zero Surgical Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Non+Surgical+Rhinoplasty' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Under Eye Filler -->
                    <div class="treatment-detail-card" data-category="contour">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Under Eye Filler (Tear Trough)', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£300.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Specialized cannula under-eye rejuvenation smoothing deep periorbital hollows, tired shadows, and restoring refreshed vitality to the eye zone.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Blends under-eye tear troughs seamlessly', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Cannula micro-technique for maximum comfort', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Erases permanent tired eyes look', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 30 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Under+Eye+Filler' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 02. Lip Sculpting & Enhancements -->
            <div class="treatment-category-block" data-category="lips">
                <div class="category-header">
                    <span class="category-num">02</span>
                    <div>
                        <h2><?php esc_html_e( 'Lip Contouring & Sculpting', 'adivasclinic' ); ?></h2>
                        <p class="category-subtitle"><?php esc_html_e( 'Signature vertical lifting, delicate shape definition, and gentle top-ups tailored to your lips.', 'adivasclinic' ); ?></p>
                    </div>
                </div>
                <div class="treatment-detailed-grid">
                    <!-- Lip Top Up -->
                    <div class="treatment-detail-card" data-category="lips">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Lip Top Up', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£60.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Quick maintenance top-up to refresh hydration, border crispness, and sustain previously achieved volume and fullness.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Perfect for existing lip filler maintenance', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Quick 15-minute appointment', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Subtle hydration boost & border definition', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 15 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Lip+Top+Up' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Russian Lips -->
                    <div class="treatment-detail-card" data-category="lips">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Russian Lips Enhancement', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £90.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Vertical micro-droplet technique that lifts the lip tissue upward rather than forward. Accentuates cupid’s bow with a completely flat side profile.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Flat side profile with zero duckiness', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Elevated cupid’s bow definition', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'FDA-approved hyaluronic acid', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins · 24–48h Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Russian+Lips' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Classic Lip Filler -->
                    <div class="treatment-detail-card" data-category="lips">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Classic Lip Filler (0.5ml / 1.0ml)', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £60.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Subtle volume restoration correcting asymmetry and adding soft, natural fullness tailored to your unique facial proportions.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( '0.5ml or 1.0ml customized options', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Soft, natural seamless texture', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Post-care review included', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 30 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Classic+Lip+Filler' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Filler Dissolving -->
                    <div class="treatment-detail-card" data-category="lips">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Filler Dissolving Protocol', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £90.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Safe medical Hyaluronidase reversal of migrated or lumpy filler from previous procedures. Compulsory 24h allergy patch test required.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Mandatory in-clinic patch test', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Corrects migrated filler borders', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Resets for fresh Russian lips', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 30 mins · Patch Test Required</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Filler+Dissolving' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 03. Anti-Wrinkle Injections (Botox) -->
            <div class="treatment-category-block" data-category="wrinkle">
                <div class="category-header">
                    <span class="category-num">03</span>
                    <div>
                        <h2><?php esc_html_e( 'Anti-Wrinkle Injections (Botox)', 'adivasclinic' ); ?></h2>
                        <p class="category-subtitle"><?php esc_html_e( 'Precision neurotoxin relaxation to eliminate expression lines while keeping natural movement.', 'adivasclinic' ); ?></p>
                    </div>
                </div>
                <div class="treatment-detailed-grid">
                    <!-- Botox 2 Areas (Matches booking system £240.00) -->
                    <div class="treatment-detail-card" data-category="wrinkle">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Botox 2 Areas', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£240.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Targeted dual-area smoothing: forehead horizontal lines and glabellar frown lines for a refreshed, rested, and naturally youthful expression.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Forehead lines + Frown lines combination', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Preserves natural expression & eyebrow position', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Results appear in 3–14 days, lasting 3–4 months', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 15 mins · Zero Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Botox+2+Areas' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- 1 Area -->
                    <div class="treatment-detail-card" data-category="wrinkle">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Botox 1 Area', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £120.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Targeted smoothing of a single area: crow’s feet or glabellar frown lines with natural motion preserved.', 'adivasclinic' ); ?></p>
                            <span class="detail-time">⏱ 15 mins · Zero Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Botox+1+Area' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- 3 Full Areas -->
                    <div class="treatment-detail-card" data-category="wrinkle">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Botox 3 Full Areas (Complete Upper Face)', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £200.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Comprehensive smoothing across forehead, frown, and crow’s feet. Includes a complimentary 2-week clinical review.', 'adivasclinic' ); ?></p>
                            <span class="detail-time">⏱ 30 mins · Includes 2-Week Review</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Botox+3+Areas' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 04. Hydrafacial, Resurfacing & Packages -->
            <div class="treatment-category-block" data-category="facials">
                <div class="category-header">
                    <span class="category-num">04</span>
                    <div>
                        <h2><?php esc_html_e( 'Hydrafacial, Resurfacing & Course Packages', 'adivasclinic' ); ?></h2>
                        <p class="category-subtitle"><?php esc_html_e( 'Medical deep-pore vortex cleansing, intensive hydration, and multi-session collagen induction.', 'adivasclinic' ); ?></p>
                    </div>
                </div>
                <div class="treatment-detailed-grid">
                    <!-- Hydrafacial (Matches booking system £80.00) -->
                    <div class="treatment-detail-card" data-category="facials">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Hydrafacial', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£80.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Multi-step clinical facial combining vortex extraction, gentle fruit-acid peel, painless blackhead extraction, and hyaluronic infusion for luminous glass-skin glow.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Deep ultrasonic & vortex vacuum cleansing', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Clears congestion, unclogs enlarged pores', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Instant event-ready radiance with zero peeling', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins · Zero Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Hydrafacial' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Microneedling X3 Package (Matches booking system £240.00) -->
                    <div class="treatment-detail-card" data-category="facials">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Microneedling X3 Package', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£240.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Complete 3-session regenerative course stimulating endogenous collagen and elastin. Erases acne scars, refines texture, and shrinks enlarged pores.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Course of 3 intensive clinical sessions', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Clinically proven collagen remodeling', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Includes soothing medical peptide recovery mask', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 45 mins per session · Course of 3</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Microneedling+X3+Package' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment Course', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <!-- Single Session Microneedling -->
                    <div class="treatment-detail-card" data-category="facials">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Clinical Collagen Microneedling (Single)', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£80.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Single session targeted micro-channel collagen induction for skin firming, fine line smoothing, and pigment correction.', 'adivasclinic' ); ?></p>
                            <span class="detail-time">⏱ 45 mins · 24–48h Recovery</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Microneedling+Single' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 05. Bioremodeling & Skin Boosters -->
            <div class="treatment-category-block" data-category="boosters">
                <div class="category-header">
                    <span class="category-num">05</span>
                    <div>
                        <h2><?php esc_html_e( 'Bioremodeling & Skin Boosters', 'adivasclinic' ); ?></h2>
                        <p class="category-subtitle"><?php esc_html_e( 'Cellular regenerative DNA polynucleotides and pure hyaluronic bio-remodeling.', 'adivasclinic' ); ?></p>
                    </div>
                </div>
                <div class="treatment-detailed-grid">
                    <div class="treatment-detail-card" data-category="boosters">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Profhilo® Bioremodeling', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £150.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Ultra-pure hyaluronic acid bio-remodeling injected across 5 anatomical points to stimulate 4 types of collagen and elastin.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( '2-session course protocol recommended', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Deep hydration without volumizing', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Restores skin elasticity and glow', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 30 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Profhilo' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>

                    <div class="treatment-detail-card" data-category="boosters">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'Polynucleotides & Lumi Eyes', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">From £120.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Cellular regenerative DNA fragments targeting dark under-eye circles, fine lines, and periorbital hollows with zero puffiness risk.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'Eliminates stubborn dark circles', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Zero risk of Tyndall effect', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Course of 3 available', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 30 mins · Minimal Downtime</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Lumi+Eyes' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Treatment', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 06. In-Clinic Consultation -->
            <div class="treatment-category-block" data-category="consultation">
                <div class="category-header">
                    <span class="category-num">06</span>
                    <div>
                        <h2><?php esc_html_e( 'In-Clinic Aesthetic Consultation', 'adivasclinic' ); ?></h2>
                        <p class="category-subtitle"><?php esc_html_e( 'Comprehensive 1-on-1 facial anatomical evaluation and bespoke treatment prescription.', 'adivasclinic' ); ?></p>
                    </div>
                </div>
                <div class="treatment-detailed-grid">
                    <!-- Consultation (Matches booking system £40.00 / 15 mins) -->
                    <div class="treatment-detail-card" data-category="consultation">
                        <div>
                            <div class="detail-top">
                                <h3><?php esc_html_e( 'In-Clinic Aesthetic Consultation', 'adivasclinic' ); ?></h3>
                                <span class="detail-price">£40.00</span>
                            </div>
                            <p class="detail-desc"><?php esc_html_e( 'Dedicated in-clinic consultation with Level 4 practitioner Adiva in Windsor. We analyze your facial symmetry, discuss your aesthetic goals, review medical history, and map out your custom treatment blueprint.', 'adivasclinic' ); ?></p>
                            <ul class="detail-features">
                                <li><?php esc_html_e( 'In-depth anatomical facial proportions check', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Tailored treatment roadmap with transparent pricing', 'adivasclinic' ); ?></li>
                                <li><?php esc_html_e( 'Located in Windsor, short walk from Windsor & Eton Central Station', 'adivasclinic' ); ?></li>
                            </ul>
                            <span class="detail-time">⏱ 15 mins · Redeemable against treatment</span>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/book-consultation?treatment=Consultation' ) ); ?>" class="btn-barbie-book btn-sm">
                            <span><?php esc_html_e( 'Book Consultation', 'adivasclinic' ); ?></span>
                            <span class="sparkle-icon">✦</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="barbie-cta-banner">
        <div class="adivas-container">
            <div class="dollhouse-badge" style="background:#fff; margin-bottom:16px;">
                <span class="heart-icon">♥</span>
                <span class="badge-text" style="color:#FF2B85;"><?php esc_html_e( 'BESPOKE FACIAL ANALYSIS', 'adivasclinic' ); ?></span>
            </div>
            <h2 class="cta-banner-title"><?php esc_html_e( 'Not Sure Which Treatment Is Right For You?', 'adivasclinic' ); ?></h2>
            <p class="cta-banner-subtitle"><?php esc_html_e( 'Book a £30 consultation in Windsor, Berkshire. We will examine your features and build your custom plan.', 'adivasclinic' ); ?></p>
            <div class="cta-banner-buttons">
                <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-white btn-hero-lg">
                    <span><?php esc_html_e( 'BOOK A CONSULTATION', 'adivasclinic' ); ?></span>
                    <span class="sparkle-icon">✦</span>
                </a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>

<?php
/**
 * Template Name: Book Consultation Page
 * Description: VIP Booking suite for Adiva's Clinic Studio in Windsor, Berkshire.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <div class="dollhouse-badge">
                <span class="heart-icon">♥</span>
                <span class="badge-text"><?php esc_html_e( 'START YOUR JOURNEY · WINDSOR, BERKSHIRE', 'adivasclinic' ); ?></span>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Book Your Consultation', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Reserve your £40 bespoke facial assessment with Level 4 practitioner Adiva. We will map your facial architecture and design your custom roadmap.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> <?php esc_html_e( 'Book Consultation', 'adivasclinic' ); ?></p>
        </div>
    </header>

    <section class="contact-page-section">
        <div class="adivas-container">
            <div class="contact-page-grid">

                <!-- Left Column: Studio Details & Policy -->
                <div class="contact-info-col">
                    <div class="contact-info-card">
                        <h3><?php esc_html_e( "Adiva's Clinic Studio", 'adivasclinic' ); ?></h3>
                        
                        <div class="contact-detail-row">
                            <span class="contact-detail-label"><?php esc_html_e( 'Direct Telephone', 'adivasclinic' ); ?></span>
                            <span class="contact-detail-value"><a href="tel:+447706125990">+44 7706 125990</a></span>
                        </div>
                        <div class="contact-detail-row">
                            <span class="contact-detail-label"><?php esc_html_e( 'WhatsApp VIP Line', 'adivasclinic' ); ?></span>
                            <span class="contact-detail-value"><a href="https://wa.me/447741877254" target="_blank" rel="noopener">07741877254</a></span>
                        </div>
                        <div class="contact-detail-row">
                            <span class="contact-detail-label"><?php esc_html_e( 'Email', 'adivasclinic' ); ?></span>
                            <span class="contact-detail-value"><a href="mailto:info@adivasclinic.com">info@adivasclinic.com</a></span>
                        </div>
                        <div class="contact-detail-row">
                            <span class="contact-detail-label"><?php esc_html_e( 'Operating Hours', 'adivasclinic' ); ?></span>
                            <span class="contact-detail-value"><strong><?php esc_html_e( 'Mon – Sun: 9:00 AM – 6:00 PM', 'adivasclinic' ); ?></strong></span>
                        </div>
                        <div class="contact-detail-row">
                            <span class="contact-detail-label"><?php esc_html_e( 'Clinical Studio Location', 'adivasclinic' ); ?></span>
                            <span class="contact-detail-value"><?php esc_html_e( 'Windsor, Berkshire, United Kingdom (Free On-site Parking)', 'adivasclinic' ); ?></span>
                        </div>

                        <div class="card-btn-wrap">
                            <a href="https://wa.me/447741877254?text=<?php echo rawurlencode("Hello Adiva's Clinic Studio, I would like to book a consultation."); ?>" class="btn-barbie-white btn-block" target="_blank" rel="noopener noreferrer">
                                <span><?php esc_html_e( 'CHAT NOW ON WHATSAPP', 'adivasclinic' ); ?></span>
                                <span class="sparkle-icon">✦</span>
                            </a>
                        </div>

                        <div class="contact-social-links">
                            <a href="<?php echo esc_url( adivas_get_clinic_info( 'instagram' ) ); ?>" target="_blank" rel="noopener noreferrer" class="contact-social-pill">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                <span><?php esc_html_e( 'Instagram @adivasclinic', 'adivasclinic' ); ?></span>
                            </a>
                            <a href="<?php echo esc_url( adivas_get_clinic_info( 'tiktok' ) ); ?>" target="_blank" rel="noopener noreferrer" class="contact-social-pill">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15.2a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.16z"/></svg>
                                <span><?php esc_html_e( 'TikTok @adivasglam', 'adivasclinic' ); ?></span>
                            </a>
                        </div>
                    </div>

                    <div class="contact-policies-box">
                        <h4><?php esc_html_e( 'Booking & Clinic Policies', 'adivasclinic' ); ?></h4>
                        <ul>
                            <li><?php esc_html_e( 'A non-refundable deposit is required to secure every appointment.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Cancellations or reschedules require a minimum 48 hours notice.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'No-shows will be charged the full treatment amount.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Compulsory allergy patch testing for Hyaluronidase filler dissolving.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Out-of-hours appointments available with a £10 surcharge.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Right Column: Interactive Consultation Form -->
                <div>
                    <div class="booking-form-wrapper">
                        <div class="dollhouse-badge" style="margin-bottom:12px;">
                            <span class="heart-icon">♥</span>
                            <span class="badge-text"><?php esc_html_e( 'CONSULTATION REQUEST', 'adivasclinic' ); ?></span>
                        </div>
                        <h2 class="form-heading"><?php esc_html_e( 'Reserve Your Assessment (£40)', 'adivasclinic' ); ?></h2>
                        <p class="form-subheading"><?php esc_html_e( 'Fill in your details below. We will contact you within 2 hours to confirm your appointment.', 'adivasclinic' ); ?></p>

                        <form id="adivasBookingForm" class="luxe-booking-form" action="#" method="post">
                            <div class="form-group">
                                <label for="client_name"><?php esc_html_e( 'Full Name *', 'adivasclinic' ); ?></label>
                                <input type="text" id="client_name" name="client_name" class="form-input" placeholder="e.g. Jessica Davies" required>
                            </div>
                            
                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="client_phone"><?php esc_html_e( 'Phone / WhatsApp *', 'adivasclinic' ); ?></label>
                                    <input type="tel" id="client_phone" name="client_phone" class="form-input" placeholder="+44 7..." required>
                                </div>
                                <div class="form-group">
                                    <label for="client_email"><?php esc_html_e( 'Email Address', 'adivasclinic' ); ?></label>
                                    <input type="email" id="client_email" name="client_email" class="form-input" placeholder="name@email.com">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="treatment_choice"><?php esc_html_e( 'Select Treatments *', 'adivasclinic' ); ?></label>
                                <div class="treatment-dropdown-row">
                                    <div class="custom-treatment-select" id="customTreatmentSelect">
                                        <button type="button" class="form-select custom-select-trigger" id="customSelectTrigger" aria-expanded="false" aria-haspopup="listbox">
                                            <span id="customSelectLabel"><?php esc_html_e( 'Select a treatment...', 'adivasclinic' ); ?></span>
                                            <span class="custom-select-arrow" aria-hidden="true">▾</span>
                                        </button>
                                        <div class="custom-select-menu" id="customSelectMenu" role="listbox" hidden></div>
                                    </div>
                                    <select id="treatment_choice" name="treatment_choice" class="form-select" hidden aria-hidden="true">
                                        <option value="" selected><?php esc_html_e( 'Select a treatment...', 'adivasclinic' ); ?></option>
                                        <optgroup label="<?php esc_attr_e( 'Consultation', 'adivasclinic' ); ?>">
                                            <option value="Consultation" data-price="40" data-mins="15"><?php esc_html_e( 'Consultation (£40.00 · 15 mins)', 'adivasclinic' ); ?></option>
                                        </optgroup>
                                        <optgroup label="<?php esc_attr_e( 'Facial Contouring Fillers', 'adivasclinic' ); ?>">
                                            <option value="Under Eye Filler" data-price="300" data-mins="30"><?php esc_html_e( 'Under Eye Filler (£300.00 · 30 mins)', 'adivasclinic' ); ?></option>
                                            <option value="Cheek Filler" data-price="250" data-mins="45"><?php esc_html_e( 'Cheek Filler (£250.00 · 45 mins)', 'adivasclinic' ); ?></option>
                                            <option value="Jaw Line Filler" data-price="250" data-mins="45"><?php esc_html_e( 'Jaw Line Filler (£250.00 · 45 mins)', 'adivasclinic' ); ?></option>
                                            <option value="Chin Filler" data-price="190" data-mins="45"><?php esc_html_e( 'Chin Filler (£190.00 · 45 mins)', 'adivasclinic' ); ?></option>
                                            <option value="Non Surgical Rhinoplasty" data-price="180" data-mins="45"><?php esc_html_e( 'Non Surgical Rhinoplasty (£180.00 · 45 mins)', 'adivasclinic' ); ?></option>
                                        </optgroup>
                                        <optgroup label="<?php esc_attr_e( 'Lip & Anti-Wrinkle', 'adivasclinic' ); ?>">
                                            <option value="Lip Top Up" data-price="60" data-mins="15"><?php esc_html_e( 'Lip Top Up (£60.00 · 15 mins)', 'adivasclinic' ); ?></option>
                                            <option value="Botox 2 Areas" data-price="240" data-mins="15"><?php esc_html_e( 'Botox 2 Areas (£240.00 · 15 mins)', 'adivasclinic' ); ?></option>
                                        </optgroup>
                                        <optgroup label="<?php esc_attr_e( 'Facials & Packages', 'adivasclinic' ); ?>">
                                            <option value="Hydrafacial" data-price="80" data-mins="45"><?php esc_html_e( 'Hydrafacial (£80.00 · 45 mins)', 'adivasclinic' ); ?></option>
                                            <option value="Microneedling X3 Package" data-price="240" data-mins="45"><?php esc_html_e( 'Microneedling X3 Package (£240.00 · 45 mins)', 'adivasclinic' ); ?></option>
                                        </optgroup>
                                    </select>
                                    <button type="button" id="addMoreTreatmentBtn" class="btn-add-treatment">
                                        <span>+ <?php esc_html_e( 'Add More', 'adivasclinic' ); ?></span>
                                    </button>
                                </div>

                                <div id="selectedTreatmentsSummary" class="selected-summary-box" hidden>
                                    <div class="selected-tags-row" id="selectedTreatmentTags"></div>
                                    <div class="selected-totals-row">
                                        <span id="selectedTreatmentCount">0 treatments</span>
                                        <span id="selectedTreatmentTotal">£0.00 · 0 mins</span>
                                    </div>
                                </div>
                                <p id="treatmentErrorMsg" class="treatment-error-msg" hidden><?php esc_html_e( 'Please select at least one treatment to continue.', 'adivasclinic' ); ?></p>
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="pref_date"><?php esc_html_e( 'Preferred Date', 'adivasclinic' ); ?></label>
                                    <input type="date" id="pref_date" name="pref_date" class="form-input">
                                </div>
                                <div class="form-group">
                                    <label for="pref_time"><?php esc_html_e( 'Preferred Time Window', 'adivasclinic' ); ?></label>
                                    <select id="pref_time" name="pref_time" class="form-select">
                                        <option value=""><?php esc_html_e( 'Any time window', 'adivasclinic' ); ?></option>
                                        <option><?php esc_html_e( 'Morning: 9:00 AM – 12:00 PM', 'adivasclinic' ); ?></option>
                                        <option><?php esc_html_e( 'Afternoon: 12:00 PM – 3:00 PM', 'adivasclinic' ); ?></option>
                                        <option><?php esc_html_e( 'Late Afternoon: 3:00 PM – 6:00 PM', 'adivasclinic' ); ?></option>
                                        <option><?php esc_html_e( 'Out-of-Hours (+£10 fee)', 'adivasclinic' ); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="client_notes"><?php esc_html_e( 'Notes or Questions for Practitioner Adiva', 'adivasclinic' ); ?></label>
                                <textarea id="client_notes" name="client_notes" class="form-textarea" rows="3" placeholder="<?php esc_attr_e( 'e.g. First time getting Russian lips, looking for subtle natural volume.', 'adivasclinic' ); ?>"></textarea>
                            </div>

                            <button type="submit" class="btn-barbie-book btn-block">
                                <span><?php esc_html_e( 'REQUEST CONSULTATION BOOKING', 'adivasclinic' ); ?></span>
                                <span class="sparkle-icon">✦</span>
                            </button>

                            <p class="form-privacy-note"><?php esc_html_e( 'By submitting, you agree to our 48h cancellation & deposit policy. All medical information is kept strictly confidential.', 'adivasclinic' ); ?></p>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Scan to Connect & Review QR Codes -->
            <div class="qr-connect-section">
                <div class="section-header-centered">
                    <div class="dollhouse-badge">
                        <span class="heart-icon">♥</span>
                        <span class="badge-text"><?php esc_html_e( 'SCAN & CONNECT', 'adivasclinic' ); ?></span>
                    </div>
                    <h2 class="section-title"><?php esc_html_e( 'Follow Our Work & Client Reviews', 'adivasclinic' ); ?></h2>
                    <p class="section-subtitle"><?php esc_html_e( 'Scan any QR code below or tap to follow our transformations and read 5.0 ★ verified client reviews.', 'adivasclinic' ); ?></p>
                </div>

                <div class="qr-grid">
                    <a href="<?php echo esc_url( adivas_get_clinic_info( 'instagram' ) ); ?>" target="_blank" rel="noopener noreferrer" class="qr-card">
                        <div class="qr-img-box">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/qr-instagram.png' ); ?>" alt="<?php esc_attr_e( 'Instagram QR Code', 'adivasclinic' ); ?>" class="qr-img" loading="lazy" />
                        </div>
                        <h3><?php esc_html_e( 'Instagram', 'adivasclinic' ); ?></h3>
                        <span class="qr-handle-pill">@adivasclinic</span>
                        <span class="qr-scan-hint"><?php esc_html_e( 'Scan or Tap to Follow', 'adivasclinic' ); ?> &rarr;</span>
                    </a>
                    <a href="<?php echo esc_url( adivas_get_clinic_info( 'tiktok' ) ); ?>" target="_blank" rel="noopener noreferrer" class="qr-card">
                        <div class="qr-img-box">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/qr-tiktok.png' ); ?>" alt="<?php esc_attr_e( 'TikTok QR Code', 'adivasclinic' ); ?>" class="qr-img" loading="lazy" />
                        </div>
                        <h3><?php esc_html_e( 'TikTok', 'adivasclinic' ); ?></h3>
                        <span class="qr-handle-pill">@adivasglam</span>
                        <span class="qr-scan-hint"><?php esc_html_e( 'Scan or Tap to Watch', 'adivasclinic' ); ?> &rarr;</span>
                    </a>
                    <div class="qr-card">
                        <div class="qr-img-box">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/clinic/qr-google-reviews.png' ); ?>" alt="<?php esc_attr_e( 'Google Reviews QR Code', 'adivasclinic' ); ?>" class="qr-img" loading="lazy" />
                        </div>
                        <h3><?php esc_html_e( 'Google Reviews', 'adivasclinic' ); ?></h3>
                        <span class="qr-handle-pill">5.0 ★ Rated Clinic</span>
                        <span class="qr-scan-hint"><?php esc_html_e( 'Scan to Leave a Review', 'adivasclinic' ); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>

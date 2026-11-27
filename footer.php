<?php
/**
 * The template for displaying the footer (Adiva's Clinic Studio)
 *
 * @package AdivasClinic
 */
?>
    <!-- Premium Barbie Style Footer -->
    <footer id="colophon" class="site-footer">
        <!-- Top Footer Trust Banner -->
        <div class="footer-trust-banner">
            <div class="adivas-container trust-grid">
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <div class="trust-text">
                        <h4><?php esc_html_e( 'Level 4 Certified Practitioner', 'adivasclinic' ); ?></h4>
                        <p><?php esc_html_e( 'Advanced clinical training & fully insured', 'adivasclinic' ); ?></p>
                    </div>
                </div>

                <div class="trust-item">
                    <div class="trust-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="m12 6 2 4 4.5.5-3.5 3 1 4.5-4-2.5-4 2.5 1-4.5-3.5-3 4.5-.5z"/></svg>
                    </div>
                    <div class="trust-text">
                        <h4><?php esc_html_e( 'FDA-Approved Medical Grade', 'adivasclinic' ); ?></h4>
                        <p><?php esc_html_e( 'Premium pharmaceutical-grade injectables', 'adivasclinic' ); ?></p>
                    </div>
                </div>

                <div class="trust-item">
                    <div class="trust-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="trust-text">
                        <h4><?php esc_html_e( 'Windsor, Berkshire Studio', 'adivasclinic' ); ?></h4>
                        <p><?php esc_html_e( 'Modern clinical suite with dedicated parking', 'adivasclinic' ); ?></p>
                    </div>
                </div>

                <div class="trust-item">
                    <div class="trust-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="trust-text">
                        <h4><?php esc_html_e( '5.0 ★ Google Rating', 'adivasclinic' ); ?></h4>
                        <p><?php esc_html_e( 'Top rated for natural aesthetic results', 'adivasclinic' ); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Footer Columns -->
        <div class="adivas-container footer-main-content">
            <div class="footer-grid">
                <!-- Column 1: Brand & Philosophy -->
                <div class="footer-col footer-col-brand">
                    <div class="footer-logo">
                        <span class="footer-brand-title">ADIVA’S</span>
                        <span class="footer-brand-subtitle">CLINIC STUDIO &bull; WINDSOR, BERKSHIRE</span>
                    </div>
                    <p class="footer-desc">
                        <?php esc_html_e( "Premier luxury aesthetic clinic in Windsor, Berkshire. Led by Level 4 practitioner Adiva, specializing in subtle Russian lips, Botox, Profhilo bioremodeling, and bespoke facial architecture.", 'adivasclinic' ); ?>
                    </p>
                    <div class="footer-badges">
                        <span class="pill-badge"><?php esc_html_e( 'Level 4 Certified', 'adivasclinic' ); ?></span>
                        <span class="pill-badge"><?php esc_html_e( 'Fully Insured', 'adivasclinic' ); ?></span>
                        <span class="pill-badge"><?php esc_html_e( 'Private Parking', 'adivasclinic' ); ?></span>
                    </div>
                    <div class="footer-social-links">
                        <a href="<?php echo esc_url( adivas_get_clinic_info( 'instagram' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-pill" aria-label="<?php esc_attr_e( 'Follow on Instagram', 'adivasclinic' ); ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            <span>@adivasclinic</span>
                        </a>
                        <a href="<?php echo esc_url( adivas_get_clinic_info( 'tiktok' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-pill" aria-label="<?php esc_attr_e( 'Follow on TikTok', 'adivasclinic' ); ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15.2a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.16z"/></svg>
                            <span>@adivasglam</span>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Signature Treatments -->
                <div class="footer-col">
                    <h3 class="footer-col-title"><?php esc_html_e( 'Services Menu', 'adivasclinic' ); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'Russian Lips (From £90)', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'Classic Lip Filler (From £60)', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'Anti-Wrinkle (1-3 Areas From £120)', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'Profhilo® Bioremodeling (£150)', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'Polynucleotides & Lumi Eyes (£120)', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'HydraFacial & Microneedling (From £40)', 'adivasclinic' ); ?></a></li>
                    </ul>
                </div>

                <!-- Column 3: Quick Navigation -->
                <div class="footer-col">
                    <h3 class="footer-col-title"><?php esc_html_e( 'Explore Studio', 'adivasclinic' ); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>"><?php esc_html_e( 'Before & After Gallery', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/packages' ) ); ?>"><?php esc_html_e( '3-Session Series Packages', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Practitioner Adiva', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>"><?php esc_html_e( 'Frequently Asked Questions', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/policies' ) ); ?>"><?php esc_html_e( 'Clinic Terms & Cancellation Policy', 'adivasclinic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>"><?php esc_html_e( 'Book Consultation (£30)', 'adivasclinic' ); ?></a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact & Hours -->
                <div class="footer-col footer-col-contact">
                    <h3 class="footer-col-title"><?php esc_html_e( 'Clinic & Location', 'adivasclinic' ); ?></h3>
                    <div class="clinic-contact-card">
                        <div class="contact-row">
                            <span class="contact-label"><?php esc_html_e( 'Operating Hours:', 'adivasclinic' ); ?></span>
                            <span class="contact-val"><strong>Mon – Sun: 9:00 AM – 6:00 PM</strong></span>
                        </div>
                        <p class="out-of-hours-note"><?php esc_html_e( '*Out-of-hours appointments available (+£10 surcharge)', 'adivasclinic' ); ?></p>

                        <div class="contact-row" style="margin-top:12px;">
                            <span class="contact-label"><?php esc_html_e( 'Direct Telephone:', 'adivasclinic' ); ?></span>
                            <a href="tel:+447706125990" class="contact-val contact-link">+44 7706 125990</a>
                        </div>

                        <div class="contact-row">
                            <span class="contact-label"><?php esc_html_e( 'Location:', 'adivasclinic' ); ?></span>
                            <span class="contact-val"><?php esc_html_e( 'Windsor, Berkshire, UK (Free On-site Parking)', 'adivasclinic' ); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom-bar">
            <div class="adivas-container footer-bottom-inner">
                <p class="copyright-text">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?> Adiva's Clinic Studio. <?php esc_html_e( 'All Rights Reserved. Luxury Aesthetic Medicine, Windsor, Berkshire.', 'adivasclinic' ); ?>
                </p>
                <div class="footer-bottom-links">
                    <a href="<?php echo esc_url( home_url( '/policies' ) ); ?>"><?php esc_html_e( 'Booking Policies', 'adivasclinic' ); ?></a>
                    <span>&bull;</span>
                    <a href="<?php echo esc_url( home_url( '/faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'adivasclinic' ); ?></a>
                    <span>&bull;</span>
                    <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>"><?php esc_html_e( 'Consultations', 'adivasclinic' ); ?></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Action Bar -->
    <div class="floating-action-bar" aria-label="<?php esc_attr_e( 'Quick WhatsApp Action', 'adivasclinic' ); ?>">
        <a href="https://wa.me/447706125990?text=<?php echo rawurlencode( "Hello Adiva's Clinic Studio, I would like to book a consultation." ); ?>" target="_blank" rel="noopener noreferrer" class="floating-whatsapp-pill" title="<?php esc_attr_e( 'Chat with us on WhatsApp', 'adivasclinic' ); ?>">
            <span class="whatsapp-icon-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.23 8.23 0 0 1 2.41 5.82c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.25-.75-.67-1.25-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.38-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.71 4.3 3.8.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.11-.22-.18-.47-.3z"/></svg>
            </span>
            <span><?php esc_html_e( 'WhatsApp Enquiries', 'adivasclinic' ); ?></span>
        </a>
    </div>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>

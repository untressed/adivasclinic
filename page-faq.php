<?php
/**
 * Template Name: FAQ Page
 * Description: Interactive FAQ page for Adiva's Clinic Studio.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <div class="dollhouse-badge">
                <span class="heart-icon">♥</span>
                <span class="badge-text"><?php esc_html_e( 'PATIENT INFORMATION · WINDSOR, BERKSHIRE', 'adivasclinic' ); ?></span>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Frequently Asked Questions', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Transparent answers about our clinical treatments, £30 consultation fee, deposit policy, Russian lips, and aftercare expectations.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> FAQ</p>
        </div>
    </header>

    <section class="faq-page-section">
        <div class="adivas-container">

            <div class="faq-filter-container">
                <div class="treatment-filter-pills" role="tablist">
                    <button class="filter-pill active" data-faq-cat="all"><?php esc_html_e( 'All Questions', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-faq-cat="lips"><?php esc_html_e( 'Lips & Fillers', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-faq-cat="wrinkle"><?php esc_html_e( 'Botox & Anti-Wrinkle', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-faq-cat="skin"><?php esc_html_e( 'Skin Boosters', 'adivasclinic' ); ?></button>
                    <button class="filter-pill" data-faq-cat="policies"><?php esc_html_e( 'Bookings & Policies', 'adivasclinic' ); ?></button>
                </div>
            </div>

            <div class="faq-accordion-wrapper faq-page-accordion">

                <div class="faq-item" data-category="lips">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'What makes Russian Lips different from standard lip fillers?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Russian lips involve injecting tiny vertical droplets of hyaluronic acid starting at the base of the lip, drawing the tissue upward rather than outward. This creates a sharply defined cupid's bow and a completely flat side profile — avoiding any duck-bill forward projection.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="lips">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'How long do lip fillers last?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "FDA-approved hyaluronic acid lip fillers typically last 6–12 months depending on metabolism and lifestyle. Regular maintenance sessions at 6–9 month intervals keep your results looking fresh without requiring full reinjection.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="lips">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'Can you dissolve previous filler done elsewhere?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Yes. We use medical Hyaluronidase to safely dissolve migrated or uneven hyaluronic acid. A compulsory 24–48h allergy patch test must be performed in our Windsor studio first. After dissolving, we recommend waiting 2 weeks before injecting a fresh set of Russian lips.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="wrinkle">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'Which areas do you treat with Anti-Wrinkle injections?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Standard areas: forehead horizontal lines, glabellar frown lines (the '11s'), and crow's feet. Advanced areas upon consultation include gummy smile, bunny lines, masseter jaw slimming, and lip flip.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="wrinkle">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'Will anti-wrinkle injections make my face look frozen?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Never at Adiva's Clinic. Our clinical philosophy focuses on subtle muscle relaxation that preserves your natural expressions, eyebrow movement, and animation. You will look refreshed and youthful, never stiff.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="skin">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'How does Profhilo differ from dermal fillers?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Dermal fillers use cross-linked hyaluronic acid to physically plump and volumize areas. Profhilo is un-crosslinked, ultra-pure HA that spreads beneath the skin to bioremodel tissue, triggering collagen and elastin production without adding volume or altering facial structure.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="skin">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'What are Polynucleotides and Lumi Eyes best for?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Polynucleotides are biological DNA fragments that repair cellular damage, stimulate new blood vessel formation, and thicken thin crepey skin. Lumi Eyes is formulated specifically for the delicate peri-orbital zone to brighten dark circles and smooth hollows without the swelling risk associated with tear-trough fillers.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="policies">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'What is your deposit and cancellation policy?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "A non-refundable deposit is required to secure every appointment, with the balance due on the day. Appointments may be rescheduled with at least 48 hours notice. Cancellations within 48 hours forfeit the deposit. No-shows are charged the full treatment amount.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="policies">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'What are your clinic hours and can I book out of hours?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "We are open every day, Monday to Sunday, 9:00 AM to 6:00 PM in Windsor, Berkshire. Out-of-hours evening and early morning appointments can be arranged upon private request for a £10 surcharge.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

                <div class="faq-item" data-category="policies">
                    <button class="faq-question" aria-expanded="false">
                        <span><?php esc_html_e( 'What does the initial £40 consultation include?', 'adivasclinic' ); ?></span>
                        <span class="faq-chevron">+</span>
                    </button>
                    <div class="faq-answer"><div class="faq-answer-inner">
                        <p><?php esc_html_e( "Your £40 consultation includes a comprehensive facial symmetry analysis, medical review, honest treatment advice, and a bespoke roadmap. The £40 fee is fully redeemable against treatment courses booked on the same day.", 'adivasclinic' ); ?></p>
                    </div></div>
                </div>

            </div>

            <!-- Contact Box -->
            <div class="faq-contact-card">
                <div class="faq-contact-icon">💬</div>
                <h3><?php esc_html_e( 'Still Have a Question?', 'adivasclinic' ); ?></h3>
                <p><?php esc_html_e( 'Practitioner Adiva is available directly on our VIP WhatsApp line to answer any clinical or booking questions.', 'adivasclinic' ); ?></p>
                <div class="faq-contact-buttons">
                    <a href="https://wa.me/447741877254" class="btn-barbie-book" target="_blank" rel="noopener noreferrer">
                        <span><?php esc_html_e( 'MESSAGE ON WHATSAPP', 'adivasclinic' ); ?></span>
                        <span class="sparkle-icon">✦</span>
                    </a>
                    <a href="tel:+447706125990" class="btn-barbie-outline">
                        <span><?php esc_html_e( 'CALL +44 7706 125990', 'adivasclinic' ); ?></span>
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>

<?php
/**
 * Template Name: Policies Page
 * Description: Clinic Terms, Deposit Policy, and Clinical Safety Protocols for Adiva's Clinic.
 *
 * @package AdivasClinic
 */
get_header(); ?>

<main id="primary" class="site-main">

    <header class="page-hero-header">
        <div class="adivas-container">
            <span class="hero-subheading"><?php esc_html_e( 'CLINIC PROTOCOLS & PATIENT CHARTER', 'adivasclinic' ); ?></span>
            <h1 class="page-title"><?php esc_html_e( 'Clinic Policies & Terms', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Clear, transparent terms regarding appointments, booking deposits, cancellations, and safety guidelines at Adiva’s Clinic in Windsor, Berkshire.', 'adivasclinic' ); ?></p>
            <p class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>›</span> Policies</p>
        </div>
    </header>

    <section class="policies-page-section">
        <div class="adivas-container">

            <div class="policies-content-grid">

                <!-- Policy Card 1 -->
                <div class="policy-card-detailed">
                    <div class="p-card-header">
                        <span class="p-icon">💳</span>
                        <h3><?php esc_html_e( '1. Booking Deposits', 'adivasclinic' ); ?></h3>
                    </div>
                    <div class="p-card-body">
                        <p><?php esc_html_e( 'To ensure fair scheduling and protect practitioner preparation time, a non-refundable deposit is required at the time of booking for every appointment.', 'adivasclinic' ); ?></p>
                        <ul>
                            <li><?php esc_html_e( 'The deposit is deducted from your final treatment balance on the day.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'The remaining balance must be settled in full on the appointment day.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'We accept major card payments, bank transfer, and cash.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Policy Card 2 -->
                <div class="policy-card-detailed">
                    <div class="p-card-header">
                        <span class="p-icon">⏱</span>
                        <h3><?php esc_html_e( '2. 48-Hour Cancellation & Rescheduling', 'adivasclinic' ); ?></h3>
                    </div>
                    <div class="p-card-body">
                        <p><?php esc_html_e( 'We understand that emergencies occur; however, our practitioner blocks out dedicated clinical suites and equipment for your slot.', 'adivasclinic' ); ?></p>
                        <ul>
                            <li><?php esc_html_e( 'A minimum of 48 hours notice is required to reschedule or cancel an appointment.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Cancellations made within 48 hours will result in the forfeiture of your booking deposit.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Failure to attend (No-Shows) will result in the full treatment amount being charged.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Policy Card 3 -->
                <div class="policy-card-detailed">
                    <div class="p-card-header">
                        <span class="p-icon">🔬</span>
                        <h3><?php esc_html_e( '3. Allergy Patch Testing Protocol', 'adivasclinic' ); ?></h3>
                    </div>
                    <div class="p-card-body">
                        <p><?php esc_html_e( 'Patient safety is our primary clinical priority. Select procedures require compulsory patch testing before any clinical injection.', 'adivasclinic' ); ?></p>
                        <ul>
                            <li><?php esc_html_e( 'Hyaluronidase filler dissolving requires an in-person patch test 24–48 hours in advance.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Select chemical peels and clinical skin protocols may also require preliminary patch assessments.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'No procedure will be carried out if an adverse allergic response is observed.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Policy Card 4 -->
                <div class="policy-card-detailed">
                    <div class="p-card-header">
                        <span class="p-icon">🌙</span>
                        <h3><?php esc_html_e( '4. Out-of-Hours Appointments', 'adivasclinic' ); ?></h3>
                    </div>
                    <div class="p-card-body">
                        <p><?php esc_html_e( 'Our standard clinic hours are 9:00 AM – 6:00 PM, Monday through Sunday. For clients requiring appointments outside these hours:', 'adivasclinic' ); ?></p>
                        <ul>
                            <li><?php esc_html_e( 'Evening and early morning slots can be arranged upon private request.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'A £10 out-of-hours surcharge applies to appointments scheduled outside regular operating hours.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'All out-of-hours requests must be confirmed directly via WhatsApp or phone.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Policy Card 5 -->
                <div class="policy-card-detailed">
                    <div class="p-card-header">
                        <span class="p-icon">📋</span>
                        <h3><?php esc_html_e( '5. Comprehensive Consultations (£30)', 'adivasclinic' ); ?></h3>
                    </div>
                    <div class="p-card-body">
                        <p><?php esc_html_e( 'A £30 comprehensive medical and facial analysis is conducted prior to every new treatment.', 'adivasclinic' ); ?></p>
                        <ul>
                            <li><?php esc_html_e( 'We map your facial anatomy, review medical suitability, and agree on precise outcomes.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'The £30 consultation fee is fully redeemable against treatment courses booked on the day.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'We provide honest clinical guidance and will never recommend treatments unsuitable for your features.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Policy Card 6 -->
                <div class="policy-card-detailed">
                    <div class="p-card-header">
                        <span class="p-icon">🏥</span>
                        <h3><?php esc_html_e( '6. Clinical Studio & Dedicated Parking', 'adivasclinic' ); ?></h3>
                    </div>
                    <div class="p-card-body">
                        <p><?php esc_html_e( 'Our clinical studio is situated in Windsor, Berkshire, designed to offer maximum client comfort and strict sterile medical hygiene.', 'adivasclinic' ); ?></p>
                        <ul>
                            <li><?php esc_html_e( 'Private parking is available directly outside the clinic for ease of access.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Only the patient is permitted in the treatment room during sterile injectables.', 'adivasclinic' ); ?></li>
                            <li><?php esc_html_e( 'Comprehensive digital aftercare instructions and WhatsApp support follow every treatment.', 'adivasclinic' ); ?></li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- Booking Strip -->
            <div style="text-align:center; margin-top:50px;">
                <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book">
                    <span><?php esc_html_e( 'BOOK A CONSULTATION (£30)', 'adivasclinic' ); ?></span>
                    <span class="sparkle-icon">✦</span>
                </a>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>

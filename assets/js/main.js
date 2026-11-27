/**
 * Adiva's Clinic - Interactive Client Scripts
 * Handles mobile drawer, FAQ accordion, treatment filters, and WhatsApp booking.
 */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 0. Pink Butterfly Preloader: Show on first visit OR page refresh, fly bottom-to-top & reveal slowly
    const preloader = document.getElementById('adivas-preloader');
    const navEntries = window.performance && performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    const isReload = (navEntries.length > 0 && navEntries[0].type === 'reload') || (window.performance && performance.navigation && performance.navigation.type === 1);

    if (preloader && (!sessionStorage.getItem('adivasLoaderShown') || isReload)) {
        sessionStorage.setItem('adivasLoaderShown', '1');
        document.body.classList.add('adivas-preloading');
        const hidePreloader = function () {
            if (!preloader.classList.contains('preloader-hidden')) {
                preloader.classList.add('preloader-hidden');
                document.body.classList.remove('adivas-preloading');
                document.body.classList.add('adivas-loaded');
            }
        };
        setTimeout(hidePreloader, 2000);
    } else if (preloader) {
        preloader.style.display = 'none';
    }

    // 1. Mobile Drawer Navigation
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');

    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function () {
            const isOpen = mobileDrawer.classList.toggle('open');
            mobileToggle.setAttribute('aria-expanded', isOpen);
            mobileDrawer.setAttribute('aria-hidden', !isOpen);
        });

        // Close drawer when clicking any link inside
        mobileDrawer.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                mobileDrawer.classList.remove('open');
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileDrawer.setAttribute('aria-hidden', 'true');
            });
        });
    }

    // 2. Interactive FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const questionBtn = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        if (questionBtn && answer) {
            questionBtn.addEventListener('click', function () {
                const isActive = item.classList.contains('active');

                // Close other open accordions in the same list
                faqItems.forEach(other => {
                    if (other !== item) {
                        other.classList.remove('active');
                        const otherBtn = other.querySelector('.faq-question');
                        const otherAnswer = other.querySelector('.faq-answer');
                        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                        if (otherAnswer) otherAnswer.style.maxHeight = null;
                    }
                });

                // Toggle current
                if (isActive) {
                    item.classList.remove('active');
                    questionBtn.setAttribute('aria-expanded', 'false');
                    answer.style.maxHeight = null;
                } else {
                    item.classList.add('active');
                    questionBtn.setAttribute('aria-expanded', 'true');
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                }
            });
        }
    });

    // 3. Treatments Search & Category Filter (Treatments Page & Homepage)
    const filterPills = document.querySelectorAll('.treatment-filter-pills .filter-pill[data-filter]');
    const categoryBlocks = document.querySelectorAll('.treatment-category-block');
    const searchInput = document.getElementById('treatmentSearchInput');

    function applyTreatmentFilters() {
        const activePill = document.querySelector('.treatment-filter-pills .filter-pill.active');
        const activeFilter = activePill ? activePill.getAttribute('data-filter') : 'all';
        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';

        categoryBlocks.forEach(block => {
            const blockCat = block.getAttribute('data-category');
            const matchesCat = (activeFilter === 'all' || blockCat === activeFilter);
            let hasVisibleCard = false;

            const cards = block.querySelectorAll('.treatment-detail-card');
            cards.forEach(card => {
                const cardText = card.textContent.toLowerCase();
                const matchesSearch = !searchTerm || cardText.includes(searchTerm);

                if (matchesCat && matchesSearch) {
                    card.style.display = 'flex';
                    hasVisibleCard = true;
                } else {
                    card.style.display = 'none';
                }
            });

            if (matchesCat && hasVisibleCard) {
                block.style.display = 'block';
            } else {
                block.style.display = 'none';
            }
        });
    }

    if (filterPills.length > 0) {
        filterPills.forEach(pill => {
            pill.addEventListener('click', function () {
                filterPills.forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                applyTreatmentFilters();
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            applyTreatmentFilters();
        });
    }

    // Preselect treatment from URL query param if present
    const urlParams = new URLSearchParams(window.location.search);
    const treatmentParam = urlParams.get('treatment');
    const treatmentSelect = document.getElementById('treatment_choice');
    if (treatmentParam && treatmentSelect) {
        for (let i = 0; i < treatmentSelect.options.length; i++) {
            if (treatmentSelect.options[i].value.toLowerCase() === treatmentParam.toLowerCase() ||
                treatmentSelect.options[i].text.toLowerCase().includes(treatmentParam.toLowerCase())) {
                treatmentSelect.selectedIndex = i;
                break;
            }
        }
    }

    // 4. FAQ Page Category Filter
    const faqCatPills = document.querySelectorAll('[data-faq-cat]');
    const faqPageItems = document.querySelectorAll('.faq-page-accordion .faq-item');

    if (faqCatPills.length > 0 && faqPageItems.length > 0) {
        faqCatPills.forEach(pill => {
            pill.addEventListener('click', function () {
                faqCatPills.forEach(p => p.classList.remove('active'));
                this.classList.add('active');

                const cat = this.getAttribute('data-faq-cat');

                faqPageItems.forEach(item => {
                    const itemCat = item.getAttribute('data-category');
                    if (cat === 'all' || itemCat === cat) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    // 5. Sticky Header Scroll Effect
    const masthead = document.getElementById('masthead');
    if (masthead) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 40) {
                masthead.classList.add('header-scrolled');
            } else {
                masthead.classList.remove('header-scrolled');
            }
        });
    }

    // 6. VIP Consultation Booking Form Handler
    const bookingForm = document.getElementById('adivasBookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const name = document.getElementById('client_name')?.value || '';
            const phone = document.getElementById('client_phone')?.value || '';
            const treatment = document.getElementById('treatment_choice')?.value || '';
            const notes = document.getElementById('client_notes')?.value || '';

            // Construct WhatsApp direct consultation message
            const msg = `Hello Adiva's Clinic,\n\nI would like to book a consultation:\n• Name: ${name}\n• Phone: ${phone}\n• Treatment: ${treatment}\n• Notes: ${notes || 'N/A'}`;
            const waUrl = `https://wa.me/447706125990?text=${encodeURIComponent(msg)}`;

            // Confirmation message in UI
            const formContainer = bookingForm.parentElement;
            formContainer.innerHTML = `
                <div style="text-align:center; padding: 40px 20px;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#25D366; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:28px;">✓</div>
                    <h3 style="font-family:'Cormorant Garamond', Georgia, serif; font-size:2rem; margin-bottom:10px;">Consultation Request Received</h3>
                    <p style="color:#666; margin-bottom:24px;">Thank you, ${name}. We have prepared your consultation request details.</p>
                    <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn-luxe btn-luxe-gold btn-block" style="display:inline-block; max-width:320px;">
                        Confirm Instantly on WhatsApp &rarr;
                    </a>
                </div>
            `;

            // Open WhatsApp window
            window.open(waUrl, '_blank');
        });
    }
});

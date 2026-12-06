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

    // Multi-Treatment Scrollable Dropdown + Add More (removes selected options from dropdown)
    const treatmentSelect = document.getElementById('treatment_choice');
    const customSelectWrap = document.getElementById('customTreatmentSelect');
    const customTrigger = document.getElementById('customSelectTrigger');
    const customLabel = document.getElementById('customSelectLabel');
    const customMenu = document.getElementById('customSelectMenu');
    const addMoreBtn = document.getElementById('addMoreTreatmentBtn');
    const summaryBox = document.getElementById('selectedTreatmentsSummary');
    const tagsContainer = document.getElementById('selectedTreatmentTags');
    const countLabel = document.getElementById('selectedTreatmentCount');
    const totalLabel = document.getElementById('selectedTreatmentTotal');
    const errorMsg = document.getElementById('treatmentErrorMsg');

    const selectedTreatments = [];
    const allTreatmentOptions = treatmentSelect
        ? Array.from(treatmentSelect.options)
              .filter(opt => opt.value !== '')
              .map(opt => ({
                  value: opt.value,
                  text: opt.text,
                  category: opt.parentElement && opt.parentElement.tagName === 'OPTGROUP' ? opt.parentElement.label : '',
                  price: parseFloat(opt.getAttribute('data-price') || '0'),
                  mins: parseInt(opt.getAttribute('data-mins') || '0', 10),
              }))
        : [];

    function closeCustomMenu() {
        if (customMenu && customTrigger) {
            customMenu.hidden = true;
            customTrigger.setAttribute('aria-expanded', 'false');
        }
    }

    function rebuildDropdownOptions() {
        if (!treatmentSelect) return;
        const selectedNames = new Set(selectedTreatments.map(t => t.value));
        const remaining = allTreatmentOptions.filter(o => !selectedNames.has(o.value));

        const defaultPlaceholder = remaining.length === 0
            ? 'All treatments added'
            : (selectedTreatments.length > 0 ? 'Select another treatment...' : 'Select a treatment...');

        treatmentSelect.innerHTML = '';
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.selected = true;
        placeholder.textContent = defaultPlaceholder;
        treatmentSelect.appendChild(placeholder);

        if (customLabel) {
            customLabel.textContent = defaultPlaceholder;
        }
        if (customMenu) {
            customMenu.innerHTML = '';
        }

        const groups = {};
        remaining.forEach(item => {
            const cat = item.category || '';
            if (!groups[cat]) {
                groups[cat] = [];
            }
            groups[cat].push(item);
        });

        Object.keys(groups).forEach(cat => {
            const container = cat ? document.createElement('optgroup') : treatmentSelect;
            if (cat) {
                container.label = cat;
            }
            if (customMenu && cat) {
                const catHeader = document.createElement('div');
                catHeader.className = 'custom-optgroup-label';
                catHeader.textContent = cat;
                customMenu.appendChild(catHeader);
            }

            groups[cat].forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.value;
                opt.textContent = item.text;
                opt.setAttribute('data-price', item.price);
                opt.setAttribute('data-mins', item.mins);
                container.appendChild(opt);

                if (customMenu) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'custom-option-btn';
                    btn.setAttribute('role', 'option');
                    btn.innerHTML = `<span class="custom-option-name">${item.value}</span><span class="custom-option-meta">£${item.price.toFixed(2)} · ${item.mins} mins</span>`;
                    btn.addEventListener('click', function () {
                        treatmentSelect.value = item.value;
                        if (customLabel) {
                            customLabel.textContent = item.text;
                        }
                        customMenu.querySelectorAll('.custom-option-btn').forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        closeCustomMenu();
                    });
                    customMenu.appendChild(btn);
                }
            });
            if (cat) {
                treatmentSelect.appendChild(container);
            }
        });

        treatmentSelect.disabled = remaining.length === 0;
        if (customTrigger) {
            customTrigger.disabled = remaining.length === 0;
        }
        if (addMoreBtn) {
            addMoreBtn.disabled = remaining.length === 0;
        }
        closeCustomMenu();
    }

    if (customTrigger && customMenu) {
        rebuildDropdownOptions();
        customTrigger.addEventListener('click', function () {
            if (customTrigger.disabled) return;
            const willOpen = customMenu.hidden;
            customMenu.hidden = !willOpen;
            customTrigger.setAttribute('aria-expanded', String(willOpen));
        });

        document.addEventListener('click', function (e) {
            if (customSelectWrap && !customSelectWrap.contains(e.target)) {
                closeCustomMenu();
            }
        });
    }

    function renderSelectedSummary() {
        if (!summaryBox || !tagsContainer) return;
        if (selectedTreatments.length === 0) {
            summaryBox.hidden = true;
            tagsContainer.innerHTML = '';
            return;
        }

        if (errorMsg) errorMsg.hidden = true;
        summaryBox.hidden = false;
        tagsContainer.innerHTML = '';

        let totalPrice = 0;
        let totalMins = 0;

        selectedTreatments.forEach((item, index) => {
            totalPrice += item.price;
            totalMins += item.mins;

            const tag = document.createElement('button');
            tag.type = 'button';
            tag.className = 'selected-treatment-tag';
            tag.innerHTML = `<span>${item.value} (£${item.price.toFixed(2)})</span><span class="tag-remove" aria-label="Remove">×</span>`;
            tag.addEventListener('click', function () {
                selectedTreatments.splice(index, 1);
                rebuildDropdownOptions();
                renderSelectedSummary();
            });
            tagsContainer.appendChild(tag);
        });

        countLabel.textContent = selectedTreatments.length === 1
            ? '1 treatment selected'
            : `${selectedTreatments.length} treatments selected`;
        totalLabel.textContent = `Total: £${totalPrice.toFixed(2)} · ${totalMins} mins`;
    }

    function addTreatmentByValue(val) {
        if (!val) return false;
        if (selectedTreatments.some(t => t.value === val)) return false;
        const found = allTreatmentOptions.find(o => o.value === val);
        if (!found) return false;
        selectedTreatments.push(found);
        rebuildDropdownOptions();
        renderSelectedSummary();
        return true;
    }

    if (addMoreBtn && treatmentSelect) {
        addMoreBtn.addEventListener('click', function () {
            if (!treatmentSelect.value) {
                treatmentSelect.focus();
                return;
            }
            addTreatmentByValue(treatmentSelect.value);
        });
    }

    // Preselect treatment from URL query param if present
    const urlParams = new URLSearchParams(window.location.search);
    const treatmentParam = urlParams.get('treatment');
    if (treatmentParam && treatmentSelect) {
        const needle = treatmentParam.toLowerCase();
        const match = allTreatmentOptions.find(o =>
            o.value.toLowerCase() === needle || o.value.toLowerCase().includes(needle)
        );
        if (match) {
            addTreatmentByValue(match.value);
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
            const email = document.getElementById('client_email')?.value || '';
            const prefDate = document.getElementById('pref_date')?.value || '';
            const prefTime = document.getElementById('pref_time')?.value || '';
            const notes = document.getElementById('client_notes')?.value || '';

            // If user picked one in dropdown without clicking Add More yet, include it automatically
            if (treatmentSelect && treatmentSelect.value) {
                addTreatmentByValue(treatmentSelect.value);
            }

            if (selectedTreatments.length === 0) {
                if (errorMsg) {
                    errorMsg.hidden = false;
                    errorMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            let totalPrice = 0;
            let totalMins = 0;
            const treatmentLines = selectedTreatments.map(item => {
                totalPrice += item.price;
                totalMins += item.mins;
                return `  - ${item.value} (£${item.price.toFixed(2)} · ${item.mins} mins)`;
            });

            // Construct WhatsApp direct consultation message
            const msg = `Hello Adiva's Clinic,\n\nI would like to book the following treatments:\n${treatmentLines.join('\n')}\n• Estimated Total: £${totalPrice.toFixed(2)} (${totalMins} mins)\n• Name: ${name}\n• Phone: ${phone}${email ? `\n• Email: ${email}` : ''}${prefDate ? `\n• Preferred Date: ${prefDate}` : ''}${prefTime ? `\n• Preferred Time: ${prefTime}` : ''}\n• Notes: ${notes || 'N/A'}`;
            const waUrl = `https://wa.me/447741877254?text=${encodeURIComponent(msg)}`;

            // Confirmation message in UI
            const formContainer = bookingForm.parentElement;
            formContainer.innerHTML = `
                <div style="text-align:center; padding: 36px 20px;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#25D366; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:28px;">✓</div>
                    <h3 style="font-size:1.8rem; font-weight:900; color:#300D20; margin-bottom:10px;">Booking Request Prepared</h3>
                    <p style="color:#664255; margin-bottom:14px;">Thank you, ${name}. Selected ${selectedTreatments.length} treatment(s) — Total £${totalPrice.toFixed(2)} (${totalMins} mins).</p>
                    <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn-barbie-book btn-block" style="display:inline-flex; max-width:340px;">
                        <span>Confirm Instantly on WhatsApp</span>
                        <span class="sparkle-icon">✦</span>
                    </a>
                </div>
            `;

            // Open WhatsApp window
            window.open(waUrl, '_blank');
        });
    }
});

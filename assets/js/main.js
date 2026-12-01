/**
 * JS Grand Inn - Core Frontend Interactivity, Booking Enquiry AJAX, Gallery & Analytics Tracking
 */
(function () {
    'use strict';

    const config = window.JSG_CONFIG || { whatsappNumber: '919800000000', baseUrl: '', ga4Enabled: false };

    // GA4 Conversion Event Helper
    function trackConversion(eventName, params) {
        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, params || {});
        }
    }

    // Track WhatsApp & Phone clicks across the website
    document.addEventListener('click', function (e) {
        const waBtn = e.target.closest('.jsg-track-whatsapp');
        if (waBtn) {
            trackConversion('whatsapp_click', {
                event_category: 'engagement',
                event_label: waBtn.getAttribute('href') || 'whatsapp'
            });
        }
        const callBtn = e.target.closest('.jsg-track-call');
        if (callBtn) {
            trackConversion('phone_call_click', {
                event_category: 'engagement',
                event_label: callBtn.getAttribute('href') || 'phone'
            });
        }
    });

    // Sticky Header Shadow on Scroll
    const siteHeader = document.getElementById('siteHeader');
    if (siteHeader) {
        window.addEventListener('scroll', function () {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 24);
        }, { passive: true });
    }

    // Smooth Reveal Animation using IntersectionObserver
    const revealEls = document.querySelectorAll('.reveal-up');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    // Enforce Check-in / Check-out Date Rules on Booking Forms
    function bindDateValidation(form) {
        const checkIn = form.querySelector('input[name="check_in_date"]');
        const checkOut = form.querySelector('input[name="check_out_date"]');
        if (!checkIn || !checkOut) return;

        const today = new Date().toISOString().split('T')[0];
        checkIn.min = today;

        function syncCheckOutMin() {
            if (!checkIn.value) return;
            const inDate = new Date(checkIn.value + 'T00:00:00');
            inDate.setDate(inDate.getDate() + 1);
            const minOut = inDate.toISOString().split('T')[0];
            checkOut.min = minOut;
            if (checkOut.value && checkOut.value <= checkIn.value) {
                checkOut.value = minOut;
            }
        }

        checkIn.addEventListener('change', syncCheckOutMin);
        syncCheckOutMin();
    }

    // AJAX Booking Enquiry Forms (Homepage + Dedicated Booking Page)
    document.querySelectorAll('.jsg-booking-form').forEach(function (form) {
        bindDateValidation(form);

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            const alertBox = form.querySelector('.jsg-form-feedback');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';

            if (alertBox) {
                alertBox.innerHTML = '';
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting Enquiry...';
            }

            try {
                const formData = new FormData(form);
                const endpoint = (config.baseUrl || '') + '/api/submit-booking.php';
                const response = await fetch(endpoint, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const result = await response.json();

                if (!response.ok || !result.ok) {
                    throw new Error(result.message || 'Please check your booking enquiry details and try again.');
                }

                trackConversion('booking_enquiry_submit', {
                    room_category: formData.get('room_category') || '',
                    enquiry_code: result.enquiry_code || ''
                });

                if (alertBox) {
                    alertBox.innerHTML =
                        '<div class="alert alert-success border-0 shadow-sm mt-3">' +
                        '<h6 class="fw-bold mb-1"><i class="fa-solid fa-circle-check me-2"></i>Booking Enquiry Received (Ref: ' + escapeHtml(result.enquiry_code) + ')</h6>' +
                        '<p class="mb-2 small">' + escapeHtml(result.message) + '</p>' +
                        '<a href="' + escapeHtml(result.whatsapp_url) + '" target="_blank" rel="noopener" class="btn btn-sm btn-success jsg-track-whatsapp">' +
                        '<i class="fa-brands fa-whatsapp me-1"></i>Send Enquiry Details on WhatsApp Now</a>' +
                        '</div>';
                }
                form.reset();
                bindDateValidation(form);
            } catch (err) {
                if (alertBox) {
                    alertBox.innerHTML =
                        '<div class="alert alert-danger border-0 shadow-sm mt-3 small">' +
                        '<i class="fa-solid fa-triangle-exclamation me-2"></i>' + escapeHtml(err.message) +
                        '</div>';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            }
        });
    });

    // AJAX Contact Enquiry Form
    const contactForm = document.getElementById('jsgContactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const feedback = document.getElementById('jsgContactFeedback');
            const orig = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
            if (feedback) feedback.innerHTML = '';

            try {
                const res = await fetch((config.baseUrl || '') + '/api/submit-contact.php', {
                    method: 'POST',
                    body: new FormData(contactForm),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Unable to send message.');
                }
                trackConversion('contact_enquiry_submit', {});
                if (feedback) {
                    feedback.innerHTML = '<div class="alert alert-success mt-3 small"><i class="fa-solid fa-circle-check me-2"></i>' + escapeHtml(data.message) + '</div>';
                }
                contactForm.reset();
            } catch (err) {
                if (feedback) {
                    feedback.innerHTML = '<div class="alert alert-danger mt-3 small"><i class="fa-solid fa-triangle-exclamation me-2"></i>' + escapeHtml(err.message) + '</div>';
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = orig;
            }
        });
    }

    // Gallery Category Filter + Lightbox Modal
    const galleryFilters = document.querySelectorAll('.jsg-gallery-filter');
    const galleryItems = document.querySelectorAll('.jsg-gallery-item');
    if (galleryFilters.length && galleryItems.length) {
        galleryFilters.forEach(function (btn) {
            btn.addEventListener('click', function () {
                galleryFilters.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                const cat = btn.dataset.category;
                galleryItems.forEach(function (item) {
                    item.style.display = (cat === 'all' || item.dataset.category === cat) ? '' : 'none';
                });
            });
        });
    }

    const lightboxModalEl = document.getElementById('galleryLightboxModal');
    if (lightboxModalEl && typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(lightboxModalEl);
        const modalImg = document.getElementById('lightboxImage');
        const modalTitle = document.getElementById('lightboxTitle');
        document.querySelectorAll('.jsg-lightbox-trigger').forEach(function (el) {
            el.addEventListener('click', function () {
                if (modalImg) {
                    modalImg.src = el.dataset.src || '';
                    modalImg.alt = el.dataset.title || 'JS Grand Inn Photo';
                }
                if (modalTitle) modalTitle.textContent = el.dataset.title || '';
                modal.show();
            });
        });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = String(str || '');
        return div.innerHTML;
    }
})();

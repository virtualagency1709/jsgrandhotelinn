/**
 * JS Grand Inn - Restaurant Menu Filtering, Food Order Cart & WhatsApp Order Generator
 */
(function () {
    'use strict';

    const config = window.JSG_CONFIG || { currency: '₹', baseUrl: '', whatsappNumber: '919800000000' };
    const cart = new Map();

    const menuCards = document.querySelectorAll('.jsg-food-card');
    const filterButtons = document.querySelectorAll('.jsg-menu-filter');
    const searchInput = document.getElementById('menuSearchInput');
    const emptyMenuState = document.getElementById('emptyMenuState');

    const cartItemsContainer = document.getElementById('foodCartItems');
    const cartSubtotalEl = document.getElementById('foodCartSubtotal');
    const cartCountBadge = document.getElementById('foodCartCountBadge');
    const mobileCartCount = document.getElementById('mobileCartCount');
    const orderForm = document.getElementById('foodOrderForm');
    const orderFeedback = document.getElementById('foodOrderFeedback');

    let activeFilter = 'all';

    function applyMenuFilters() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visible = 0;

        menuCards.forEach(function (card) {
            const cat = card.dataset.category || '';
            const diet = card.dataset.diet || '';
            const title = (card.dataset.name || '').toLowerCase();
            const desc = (card.dataset.desc || '').toLowerCase();

            let matchFilter = false;
            if (activeFilter === 'all') matchFilter = true;
            else if (activeFilter === 'veg') matchFilter = diet === 'Veg';
            else if (activeFilter === 'non-veg') matchFilter = diet === 'Non-Veg';
            else matchFilter = cat === activeFilter;

            const matchSearch = query === '' || title.includes(query) || desc.includes(query);
            const show = matchFilter && matchSearch;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (emptyMenuState) {
            emptyMenuState.classList.toggle('d-none', visible > 0);
        }
    }

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterButtons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeFilter = btn.dataset.filter || 'all';
            applyMenuFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyMenuFilters);
    }

    // Add to Order Buttons
    document.querySelectorAll('.jsg-add-to-order').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const price = parseFloat(btn.dataset.price || '0');
            const diet = btn.dataset.diet || 'Veg';

            if (cart.has(id)) {
                cart.get(id).qty += 1;
            } else {
                cart.set(id, { id: id, name: name, price: price, diet: diet, qty: 1 });
            }
            renderCart();

            // Subtle feedback
            const prev = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Added';
            btn.classList.replace('btn-gold', 'btn-navy');
            setTimeout(function () {
                btn.innerHTML = prev;
                btn.classList.replace('btn-navy', 'btn-gold');
            }, 650);
        });
    });

    function renderCart() {
        if (!cartItemsContainer) return;

        let totalQty = 0;
        let totalAmount = 0;

        if (cart.size === 0) {
            cartItemsContainer.innerHTML =
                '<div class="text-center py-4 text-muted small">' +
                '<i class="fa-solid fa-utensils fs-3 text-gold mb-2 d-block"></i>' +
                'Your order tray is empty. Select dishes from the menu to place an order.' +
                '</div>';
        } else {
            let html = '<div class="list-group list-group-flush">';
            cart.forEach(function (item) {
                const lineTotal = item.price * item.qty;
                totalQty += item.qty;
                totalAmount += lineTotal;
                const badgeClass = item.diet === 'Veg' ? 'text-success' : 'text-danger';

                html +=
                    '<div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center gap-2">' +
                    '  <div class="flex-grow-1">' +
                    '    <div class="fw-semibold small text-navy"><i class="fa-solid fa-circle me-1 ' + badgeClass + '" style="font-size:0.55rem;"></i>' + escapeHtml(item.name) + '</div>' +
                    '    <div class="text-muted" style="font-size:0.78rem;">' + config.currency + item.price.toFixed(0) + ' x ' + item.qty + ' = <strong>' + config.currency + lineTotal.toFixed(0) + '</strong></div>' +
                    '  </div>' +
                    '  <div class="btn-group btn-group-sm" role="group">' +
                    '    <button type="button" class="btn btn-outline-secondary jsg-qty-dec" data-id="' + escapeHtml(item.id) + '" aria-label="Decrease quantity">-</button>' +
                    '    <span class="btn btn-light disabled text-dark fw-semibold px-2">' + item.qty + '</span>' +
                    '    <button type="button" class="btn btn-outline-secondary jsg-qty-inc" data-id="' + escapeHtml(item.id) + '" aria-label="Increase quantity">+</button>' +
                    '    <button type="button" class="btn btn-outline-danger jsg-qty-rem" data-id="' + escapeHtml(item.id) + '" aria-label="Remove item"><i class="fa-solid fa-trash"></i></button>' +
                    '  </div>' +
                    '</div>';
            });
            html += '</div>';
            cartItemsContainer.innerHTML = html;
        }

        if (cartSubtotalEl) cartSubtotalEl.textContent = config.currency + totalAmount.toFixed(0);
        if (cartCountBadge) cartCountBadge.textContent = String(totalQty);
        if (mobileCartCount) mobileCartCount.textContent = String(totalQty);
    }

    if (cartItemsContainer) {
        cartItemsContainer.addEventListener('click', function (e) {
            const dec = e.target.closest('.jsg-qty-dec');
            const inc = e.target.closest('.jsg-qty-inc');
            const rem = e.target.closest('.jsg-qty-rem');
            if (dec) {
                const item = cart.get(dec.dataset.id);
                if (item) {
                    item.qty -= 1;
                    if (item.qty <= 0) cart.delete(dec.dataset.id);
                    renderCart();
                }
            } else if (inc) {
                const item = cart.get(inc.dataset.id);
                if (item) {
                    item.qty += 1;
                    renderCart();
                }
            } else if (rem) {
                cart.delete(rem.dataset.id);
                renderCart();
            }
        });
    }

    if (orderForm) {
        orderForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (orderFeedback) orderFeedback.innerHTML = '';

            if (cart.size === 0) {
                if (orderFeedback) {
                    orderFeedback.innerHTML = '<div class="alert alert-warning small mt-3">Please add at least one menu item before submitting your order.</div>';
                }
                return;
            }

            const submitBtn = orderForm.querySelector('button[type="submit"]');
            const orig = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Preparing Order...';

            try {
                const formData = new FormData(orderForm);
                const itemsPayload = Array.from(cart.values()).map(function (it) {
                    return { id: parseInt(it.id, 10), quantity: it.qty };
                });
                formData.append('items_json', JSON.stringify(itemsPayload));

                const res = await fetch((config.baseUrl || '') + '/api/submit-food-order.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Unable to place food order.');
                }

                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'food_order_submit', {
                        order_code: data.order_code,
                        value: data.total_amount
                    });
                }

                if (orderFeedback) {
                    orderFeedback.innerHTML =
                        '<div class="alert alert-success border-0 shadow-sm mt-3">' +
                        '<h6 class="fw-bold mb-1"><i class="fa-solid fa-circle-check me-2"></i>Order Submitted (' + escapeHtml(data.order_code) + ')</h6>' +
                        '<p class="small mb-2">' + escapeHtml(data.message) + '</p>' +
                        '<a href="' + escapeHtml(data.whatsapp_url) + '" target="_blank" rel="noopener" class="btn btn-sm btn-success w-100 fw-semibold jsg-track-whatsapp">' +
                        '<i class="fa-brands fa-whatsapp me-1"></i>Send Complete Order on WhatsApp</a>' +
                        '</div>';
                }

                cart.clear();
                renderCart();
                orderForm.reset();

                // Open WhatsApp automatically in new tab if browser allows
                if (data.whatsapp_url) {
                    window.open(data.whatsapp_url, '_blank', 'noopener');
                }
            } catch (err) {
                if (orderFeedback) {
                    orderFeedback.innerHTML = '<div class="alert alert-danger small mt-3">' + escapeHtml(err.message) + '</div>';
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = orig;
            }
        });
    }

    renderCart();

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = String(str || '');
        return div.innerHTML;
    }
})();

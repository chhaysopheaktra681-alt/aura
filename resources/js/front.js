/**
 * AURA HAUTE PARFUMERIE - FRONTEND JAVASCRIPT
 * Interactive Cart, Wishlist, Quick View, Scent Finder, and UI micro-interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    initNavbarScroll();
    initWishlist();
    initCart();
    initQuickView();
    initScentFinder();
    initProductGallery();
    initNewsletter();
});

/* ==========================================================================
   1. NAVBAR SCROLL EFFECT
   ========================================================================== */
function initNavbarScroll() {
    const navbar = document.querySelector('.luxe-navbar');
    if (!navbar) return;

    const onScroll = () => {
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

/* ==========================================================================
   2. TOAST NOTIFICATIONS
   ========================================================================== */
function showToast(message, icon = 'bi-check-circle-fill text-gold') {
    let toast = document.getElementById('luxeToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'luxeToast';
        toast.className = 'luxe-toast';
        document.body.appendChild(toast);
    }

    toast.innerHTML = `
        <i class="bi ${icon} fs-5"></i>
        <div>
            <div class="fw-semibold small">${message}</div>
        </div>
    `;

    toast.classList.add('show');
    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(() => {
        toast.classList.remove('show');
    }, 3200);
}

/* ==========================================================================
   3. WISHLIST MANAGEMENT
   ========================================================================== */
function initWishlist() {
    const getWishlist = () => {
        try {
            return JSON.parse(localStorage.getItem('aura_wishlist') || '[]');
        } catch (e) {
            return [];
        }
    };

    const saveWishlist = (list) => {
        localStorage.setItem('aura_wishlist', JSON.stringify(list));
        updateWishlistBadge();
    };

    const updateWishlistBadge = () => {
        const list = getWishlist();
        const badges = document.querySelectorAll('.wishlist-count-badge');
        badges.forEach(b => {
            b.textContent = list.length;
            b.style.display = list.length > 0 ? 'inline-block' : 'none';
        });
    };

    // Toggle button clicks
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.wishlist-btn');
        if (!btn) return;

        e.preventDefault();
        const id = btn.getAttribute('data-id') || '1';
        const name = btn.getAttribute('data-name') || 'Perfume';
        let list = getWishlist();

        if (list.includes(id)) {
            list = list.filter(item => item !== id);
            btn.classList.remove('active');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = 'bi bi-heart';
            }
            saveWishlist(list);
            showToast(`Removed "${name}" from Wishlist`, 'bi-heartbreak text-muted');
        } else {
            list.push(id);
            btn.classList.add('active');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = 'bi bi-heart-fill text-danger';
            }
            saveWishlist(list);
            showToast(`Added "${name}" to Wishlist`, 'bi-heart-fill text-danger');
        }
    });

    // Mark active buttons on page load
    const list = getWishlist();
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        const id = btn.getAttribute('data-id');
        if (list.includes(id)) {
            btn.classList.add('active');
            const icon = btn.querySelector('i');
            if (icon) icon.className = 'bi bi-heart-fill text-danger';
        }
    });

    updateWishlistBadge();
}

/* ==========================================================================
   4. SHOPPING CART & OFFCANVAS DRAWER
   ========================================================================== */
/* ==========================================================================
   4. SHOPPING CART & OFFCANVAS DRAWER (SERVER-SYNCHRONIZED)
   ========================================================================== */
function initCart() {
    // Clean up any legacy default mock cart in localStorage
    try {
        const stored = localStorage.getItem('aura_cart');
        if (stored && stored.includes('Oud Royale Extrait')) {
            localStorage.removeItem('aura_cart');
        }
    } catch (e) {}

    const getCsrfToken = () => {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    };

    const updateCartBadge = (count) => {
        const badges = document.querySelectorAll('.cart-count-badge');
        badges.forEach(b => {
            b.textContent = count;
            b.style.display = count > 0 ? 'inline-block' : 'none';
        });
    };

    const renderCartDrawerWithData = (data) => {
        const container = document.getElementById('cartDrawerItems');
        const subtotalEl = document.getElementById('cartDrawerSubtotal');
        const shippingBar = document.getElementById('cartShippingBar');
        const shippingText = document.getElementById('cartShippingText');

        if (!container) return;

        const items = data.items || [];
        const subtotal = parseFloat(data.subtotal || 0);

        if (items.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bag-x fs-1 d-block mb-3 text-gold"></i>
                    <p class="mb-3 text-white-50">Your fragrance sanctuary is empty</p>
                    <a href="/products" class="btn btn-sm btn-luxe-gold">Explore Fragrances</a>
                </div>
            `;
            if (subtotalEl) subtotalEl.textContent = '$0.00';
            if (shippingBar) shippingBar.style.width = '0%';
            if (shippingText) shippingText.textContent = 'Add $150.00 more for Complimentary Express Shipping';
            return;
        }

        let html = '';
        items.forEach((item) => {
            html += `
                <div class="cart-item-row py-3 d-flex align-items-center gap-3 border-bottom border-dark-subtle" data-key="${item.key}">
                    <img src="${item.image}" alt="${item.name}" class="cart-item-thumb rounded" style="width: 60px; height: 75px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1 text-white small font-serif">${item.name}</h6>
                                <div class="text-white-50" style="font-size:0.75rem;">${item.size || '100ml'}</div>
                            </div>
                            <button class="btn btn-link text-white-50 p-0 remove-drawer-item-btn" data-key="${item.key}" title="Remove item" style="font-size:0.9rem;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="qty-control d-flex align-items-center gap-1">
                                <button type="button" class="qty-btn drawer-qty-minus" data-key="${item.key}" data-qty="${item.quantity}">-</button>
                                <span class="qty-input px-2 text-white small fw-bold">${item.quantity}</span>
                                <button type="button" class="qty-btn drawer-qty-plus" data-key="${item.key}" data-qty="${item.quantity}">+</button>
                            </div>
                            <span class="text-gold fw-semibold small">$${parseFloat(item.line_total).toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        if (subtotalEl) subtotalEl.textContent = `$${subtotal.toFixed(2)}`;

        // Free shipping calculation (threshold: $150)
        const threshold = 150.00;
        if (shippingBar && shippingText) {
            if (subtotal >= threshold) {
                shippingBar.style.width = '100%';
                shippingText.innerHTML = '<span class="text-gold"><i class="bi bi-check-circle-fill me-1"></i> Complimentary Express Shipping unlocked!</span>';
            } else {
                const diff = (threshold - subtotal).toFixed(2);
                const percent = Math.min(100, Math.round((subtotal / threshold) * 100));
                shippingBar.style.width = `${percent}%`;
                shippingText.textContent = `Add $${diff} more for Complimentary Express Shipping`;
            }
        }
    };

    const fetchServerCart = async () => {
        try {
            const res = await fetch('/cart/data', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });
            if (res.ok) {
                const data = await res.json();
                renderCartDrawerWithData(data);
                updateCartBadge(data.cart_count);
            }
        } catch (e) {
            // fail gracefully
        }
    };

    // Add to Cart event handler with real active process
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.add-to-cart-btn');
        if (!btn) return;

        e.preventDefault();

        const id = btn.getAttribute('data-id');
        const size = btn.getAttribute('data-size') || document.querySelector('input[name="selected_size"]:checked')?.value || '100ml / 3.4 FL. OZ.';
        const qtyInput = document.getElementById('productQtyInput');
        const qty = parseInt(qtyInput?.value || '1', 10);

        if (!id) return;

        // Visual process feedback on button
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...`;

        try {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    product_id: id,
                    size: size,
                    quantity: qty
                })
            });

            if (res.ok) {
                const result = await res.json();

                btn.classList.add('btn-success');
                btn.innerHTML = `<i class="bi bi-check2 me-1"></i> Added!`;

                updateCartBadge(result.cart_count);
                showToast(result.message || 'Added to your fragrance bag', 'bi-bag-check-fill text-gold');

                // Refresh drawer
                await fetchServerCart();

                // Open offcanvas drawer
                const cartDrawerEl = document.getElementById('cartOffcanvas');
                if (cartDrawerEl && window.bootstrap) {
                    const bsOffcanvas = bootstrap.Offcanvas.getOrCreateInstance(cartDrawerEl);
                    bsOffcanvas.show();
                }

                setTimeout(() => {
                    btn.disabled = false;
                    btn.classList.remove('btn-success');
                    btn.innerHTML = originalHtml;
                }, 1400);
            } else {
                const errData = await res.json().catch(() => ({}));
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                showToast(errData.message || 'Could not add to bag. Please try again.', 'bi-exclamation-triangle text-danger');
            }
        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            showToast('Network issue while adding to bag', 'bi-exclamation-triangle text-danger');
        }
    });

    // Quantity buttons inside offcanvas drawer
    document.addEventListener('click', async (e) => {
        const plus = e.target.closest('.drawer-qty-plus');
        const minus = e.target.closest('.drawer-qty-minus');
        const remove = e.target.closest('.remove-drawer-item-btn');

        if (plus) {
            e.preventDefault();
            const key = plus.getAttribute('data-key');
            const currentQty = parseInt(plus.getAttribute('data-qty') || '1', 10);
            try {
                const res = await fetch('/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ cart_key: key, quantity: currentQty + 1 })
                });
                if (res.ok) {
                    await fetchServerCart();
                }
            } catch (err) {}
        } else if (minus) {
            e.preventDefault();
            const key = minus.getAttribute('data-key');
            const currentQty = parseInt(minus.getAttribute('data-qty') || '1', 10);
            try {
                const res = await fetch('/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ cart_key: key, quantity: Math.max(0, currentQty - 1) })
                });
                if (res.ok) {
                    await fetchServerCart();
                }
            } catch (err) {}
        } else if (remove) {
            e.preventDefault();
            const key = remove.getAttribute('data-key');
            try {
                const res = await fetch(`/cart/remove/${encodeURIComponent(key)}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (res.ok) {
                    await fetchServerCart();
                    showToast('Item removed from bag', 'bi-trash3 text-muted');
                }
            } catch (err) {}
        }
    });

    // Initial server fetch
    fetchServerCart();
}

/* ==========================================================================
   5. QUICK VIEW MODAL
   ========================================================================== */
function initQuickView() {
    const modal = document.getElementById('quickViewModal');
    if (!modal) return;

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.quick-view-btn');
        if (!btn) return;

        e.preventDefault();
        const name = btn.getAttribute('data-name');
        const brand = btn.getAttribute('data-brand');
        const price = btn.getAttribute('data-price');
        const image = btn.getAttribute('data-image');
        const desc = btn.getAttribute('data-desc');
        const notes = btn.getAttribute('data-notes');
        const id = btn.getAttribute('data-id');

        const titleEl = modal.querySelector('.qv-name');
        const brandEl = modal.querySelector('.qv-brand');
        const priceEl = modal.querySelector('.qv-price');
        const imgEl = modal.querySelector('.qv-image');
        const descEl = modal.querySelector('.qv-desc');
        const notesEl = modal.querySelector('.qv-notes');
        const linkEl = modal.querySelector('.qv-detail-link');
        const addBtn = modal.querySelector('.qv-add-cart');

        if (titleEl) titleEl.textContent = name;
        if (brandEl) brandEl.textContent = brand;
        if (priceEl) priceEl.textContent = `$${parseFloat(price).toFixed(2)}`;
        if (imgEl) imgEl.src = image;
        if (descEl) descEl.textContent = desc;
        if (notesEl) notesEl.textContent = notes;
        if (linkEl) linkEl.href = `/product/${id}`;

        if (addBtn) {
            addBtn.setAttribute('data-id', id);
            addBtn.setAttribute('data-name', name);
            addBtn.setAttribute('data-price', price);
            addBtn.setAttribute('data-image', image);
        }

        if (window.bootstrap) {
            const bsModal = bootstrap.Modal.getOrCreateInstance(modal);
            bsModal.show();
        }
    });
}

/* ==========================================================================
   6. SCENT FINDER QUIZ
   ========================================================================== */
function initScentFinder() {
    const quizButtons = document.querySelectorAll('.quiz-option-btn');
    const resultBox = document.getElementById('scentQuizResult');
    if (!quizButtons.length || !resultBox) return;

    const recommendations = {
        'mysterious': {
            name: 'Oud Royale Extrait',
            family: 'Woody Oriental',
            notes: 'Smoked Agarwood, Saffron & Amber',
            price: '$245.00',
            image: 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=400&q=80',
            link: '/product/1'
        },
        'sensual': {
            name: 'Fleur de Soir',
            family: 'Floral Chypree',
            notes: 'Midnight Jasmine, Cashmere & Vanilla',
            price: '$195.00',
            image: 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=400&q=80',
            link: '/product/2'
        },
        'refined': {
            name: 'Santal Céleste',
            family: 'Woody Aromatic',
            notes: 'Mysore Sandalwood, Iris & Papyrus',
            price: '$210.00',
            image: 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=400&q=80',
            link: '/product/3'
        },
        'fresh': {
            name: 'Aqua di Venezia',
            family: 'Citrus Marine',
            notes: 'Calabrian Bergamot, Sea Salt & Myrtle',
            price: '$180.00',
            image: 'https://images.unsplash.com/photo-1616949755610-8c9bbc08f138?auto=format&fit=crop&w=400&q=80',
            link: '/product/5'
        }
    };

    quizButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            quizButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const mood = btn.getAttribute('data-mood') || 'mysterious';
            const rec = recommendations[mood] || recommendations['mysterious'];

            resultBox.innerHTML = `
                <div class="row align-items-center g-4 animate__animated animate__fadeIn">
                    <div class="col-md-4 text-center">
                        <img src="${rec.image}" alt="${rec.name}" class="img-fluid rounded border border-gold-subtle" style="max-height: 200px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <span class="badge badge-gold mb-2">Your Bespoke Match</span>
                        <h4 class="font-serif text-white mb-1">${rec.name}</h4>
                        <p class="text-gold small mb-2">${rec.family} • ${rec.notes}</p>
                        <p class="text-muted small mb-3">Masterfully balanced for your preferred essence profile. Extracted with precision in Grasse.</p>
                        <div class="d-flex align-items-center gap-3">
                            <span class="fs-5 fw-bold text-white">${rec.price}</span>
                            <a href="${rec.link}" class="btn btn-sm btn-luxe-gold">Discover Fragrance</a>
                        </div>
                    </div>
                </div>
            `;
        });
    });
}

/* ==========================================================================
   7. PRODUCT DETAIL GALLERY & SIZE SELECTION
   ========================================================================== */
function initProductGallery() {
    const mainImg = document.getElementById('mainProductImg');
    const thumbs = document.querySelectorAll('.product-thumb');

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {
            thumbs.forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            if (mainImg) {
                mainImg.src = thumb.src;
            }
        });
    });

    // Size selector pills
    const sizePills = document.querySelectorAll('.size-pill');
    sizePills.forEach(pill => {
        pill.addEventListener('click', () => {
            sizePills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            const sizeVal = pill.getAttribute('data-size');
            const mainAddBtn = document.querySelector('.main-add-cart-btn');
            if (mainAddBtn && sizeVal) {
                mainAddBtn.setAttribute('data-size', sizeVal);
            }
        });
    });

    // Detail quantity increment/decrement
    const detailQtyInput = document.getElementById('productQtyInput');
    const detailMinus = document.getElementById('detailQtyMinus');
    const detailPlus = document.getElementById('detailQtyPlus');

    if (detailQtyInput && detailMinus && detailPlus) {
        detailMinus.addEventListener('click', () => {
            let val = parseInt(detailQtyInput.value, 10) || 1;
            if (val > 1) detailQtyInput.value = val - 1;
        });

        detailPlus.addEventListener('click', () => {
            let val = parseInt(detailQtyInput.value, 10) || 1;
            detailQtyInput.value = val + 1;
        });
    }
}

/* ==========================================================================
   8. NEWSLETTER SUBSCRIPTION
   ========================================================================== */
function initNewsletter() {
    const form = document.getElementById('newsletterForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const input = form.querySelector('input[type="email"]');
        if (input && input.value) {
            showToast('Welcome to the Privé Club. Enjoy 15% off with code PRIVELUXE', 'bi-stars text-gold');
            input.value = '';
        }
    });
}

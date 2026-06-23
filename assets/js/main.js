/* assets/js/main.js */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Elemen Dom Modals
    const detailModal = document.getElementById('detail-modal');
    const checkoutModal = document.getElementById('checkout-modal');
    const successModal = document.getElementById('success-modal');
    const modalContainerDetail = document.getElementById('modal-content-detail-target');

    // Close buttons
    const closeBtns = document.querySelectorAll('.modal-close-btn');
    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            closeAllModals();
        });
    });

    // Close modal on click outside
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-overlay')) {
            closeAllModals();
        }
    });

    function closeAllModals() {
        detailModal.classList.remove('active');
        checkoutModal.classList.remove('active');
        successModal.classList.remove('active');
        document.body.style.overflow = ''; // restore scroll
    }

    // 2. Real-time Search & Filter Brand
    const searchInput = document.getElementById('search-input');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    const noProductsMsg = document.getElementById('no-products-message');

    let currentFilter = 'ALL';
    let searchQuery = '';

    function filterProducts() {
        let visibleCount = 0;
        productCards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const brand = card.dataset.brand.toLowerCase();
            const matchesSearch = name.includes(searchQuery) || brand.includes(searchQuery);
            const matchesFilter = currentFilter === 'ALL' || brand === currentFilter.toLowerCase();

            if (matchesSearch && matchesFilter) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noProductsMsg.style.display = 'block';
        } else {
            noProductsMsg.style.display = 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase().trim();
            filterProducts();
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            filterProducts();
        });
    });

    // 3. AJAX Fetch Product Detail
    const openDetailButtons = document.querySelectorAll('.open-detail-btn');
    // We bind to cards too so clicking the card opens detail
    productCards.forEach(card => {
        card.addEventListener('click', (e) => {
            // Avoid triggering when clicking the internal CTA button directly if it handles differently,
            // but they both go to details modal
            const productId = card.dataset.id;
            openProductDetail(productId);
        });
    });

    function openProductDetail(id) {
        modalContainerDetail.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">Memuat detail produk...</div>';
        detailModal.classList.add('active');
        document.body.style.overflow = 'hidden';

        fetch(`get-product.php?id=${id}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    modalContainerDetail.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--danger);">${data.error}</div>`;
                    return;
                }
                renderProductDetail(data);
            })
            .catch(err => {
                modalContainerDetail.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--danger);">Gagal memuat detail produk.</div>`;
                console.error(err);
            });
    }

    function renderProductDetail(product) {
        // split size
        const sizesArr = product.sizes.split(',');
        let sizeOptionsHTML = '';
        sizesArr.forEach(sz => {
            sizeOptionsHTML += `
                <label class="size-option-label">
                    <input type="radio" name="selected_size" value="${sz.trim()}">
                    <div class="size-option-box">${sz.trim()}</div>
                </label>
            `;
        });

        // format IDR
        const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.price);

        modalContainerDetail.innerHTML = `
            <div class="detail-image-box">
                <img src="assets/images/${product.image}" alt="${product.name}" onerror="this.src='https://placehold.co/400x300/121212/ffffff?text=${encodeURIComponent(product.name)}'">
            </div>
            <div class="detail-info-box">
                <span class="detail-brand">${product.brand}</span>
                <h3 class="detail-title">${product.name}</h3>
                <div class="detail-price">${formattedPrice}</div>
                <div class="detail-desc-title">Deskripsi</div>
                <p class="detail-desc">${product.description || 'Tidak ada deskripsi untuk produk ini.'}</p>
                
                <div class="size-selector-title">Pilih Ukuran (EU)</div>
                <div class="size-options">
                    ${sizeOptionsHTML}
                </div>
                
                <button type="button" class="order-btn-primary" id="btn-goto-checkout">Pesan Sekarang</button>
            </div>
        `;

        // Bind button checkout
        document.getElementById('btn-goto-checkout').addEventListener('click', () => {
            const selectedSizeInput = document.querySelector('input[name="selected_size"]:checked');
            if (!selectedSizeInput) {
                alert('Silakan pilih ukuran sepatu terlebih dahulu!');
                return;
            }
            const size = selectedSizeInput.value;
            openCheckoutForm(product, size);
        });
    }

    // 4. Open Checkout Form
    function openCheckoutForm(product, size) {
        // Set values in Checkout Form
        document.getElementById('checkout-product-id').value = product.id;
        document.getElementById('checkout-size').value = size;

        // Set summary in Form
        document.getElementById('checkout-summary-img').src = `assets/images/${product.image}`;
        document.getElementById('checkout-summary-img').onerror = function() {
            this.src = `https://placehold.co/60x60/121212/ffffff?text=${encodeURIComponent(product.name)}`;
        };
        document.getElementById('checkout-summary-title').innerText = product.name;
        
        const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.price);
        document.getElementById('checkout-summary-meta').innerText = `${product.brand} | Size: ${size} | Price: ${formattedPrice}`;

        // Switch Modals
        detailModal.classList.remove('active');
        checkoutModal.classList.add('active');
    }

    // 5. Checkout Form Submit (AJAX)
    const checkoutForm = document.getElementById('form-checkout');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const submitBtn = checkoutForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerText;
            submitBtn.disabled = true;
            submitBtn.innerText = 'Memproses Pesanan...';

            const formData = new FormData(checkoutForm);

            fetch('checkout.php', {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok) throw new Error('Response error');
                return res.json();
            })
            .then(resData => {
                submitBtn.disabled = false;
                submitBtn.innerText = originalBtnText;

                if (resData.success) {
                    // Populate success modal
                    document.getElementById('success-customer-name').innerText = resData.customer_name;
                    document.getElementById('success-product-name').innerText = resData.product_name;
                    document.getElementById('success-size').innerText = resData.selected_size;
                    document.getElementById('success-address').innerText = resData.customer_address;
                    
                    // Bind WA Button link
                    const waBtn = document.getElementById('success-wa-link');
                    waBtn.href = resData.wa_url;

                    // Switch modal
                    checkoutModal.classList.remove('remove');
                    checkoutModal.classList.remove('active');
                    successModal.classList.add('active');

                    // Reset form
                    checkoutForm.reset();
                } else {
                    alert('Gagal memproses pesanan: ' + (resData.error || 'Terjadi kesalahan.'));
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerText = originalBtnText;
                alert('Terjadi kesalahan koneksi saat memproses checkout.');
                console.error(err);
            });
        });
    }
});

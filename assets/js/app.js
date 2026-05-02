// assets/js/app.js

document.addEventListener('DOMContentLoaded', () => {
    const cartIcon = document.getElementById('cart-icon');
    const cartSidebar = document.getElementById('cart-sidebar');
    const closeCartBtn = document.getElementById('close-cart');
    const overlay = document.getElementById('overlay');
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalAmount = document.getElementById('cart-total-amount');
    const cartCount = document.getElementById('cart-count');

    // Toggle cart
    if (cartIcon) {
        cartIcon.addEventListener('click', (e) => {
            e.preventDefault();
            cartSidebar.classList.add('open');
            overlay.classList.add('active');
            updateCartSidebar();
        });
    }

    if (closeCartBtn) {
        closeCartBtn.addEventListener('click', () => {
            cartSidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', () => {
            cartSidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // Add to cart buttons
    const addToCartBtns = document.querySelectorAll('.add-to-cart');
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const price = this.dataset.price;
            const image = this.dataset.image;
            const max = this.dataset.max;

            addToCart(id, name, price, image, max);
        });
    });

    function addToCart(id, name, price, image, max) {
        fetch('cart_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=add&id=${id}&name=${encodeURIComponent(name)}&price=${price}&image=${encodeURIComponent(image)}&max=${max}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartSidebar();
                cartSidebar.classList.add('open');
                overlay.classList.add('active');
            } else {
                alert(data.message || 'Error adding to cart');
            }
        });
    }

    // Expose update functions to global scope for inline onclicks in generated HTML
    window.updateCartQty = function(id, qty) {
        fetch('cart_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update&id=${id}&qty=${qty}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartSidebar();
            } else {
                alert(data.message);
                updateCartSidebar(); // revert
            }
        });
    };

    window.removeCartItem = function(id) {
        fetch('cart_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=remove&id=${id}`
        })
        .then(res => res.json())
        .then(data => {
            updateCartSidebar();
        });
    };

    function updateCartSidebar() {
        fetch('cart_action.php?action=get')
        .then(res => res.json())
        .then(data => {
            if (cartCount) cartCount.innerText = data.total_items;
            
            if (cartItemsContainer) {
                cartItemsContainer.innerHTML = '';
                if (data.items.length === 0) {
                    cartItemsContainer.innerHTML = '<p>Your cart is empty.</p>';
                    cartTotalAmount.innerText = '0.00';
                    return;
                }

                let html = '';
                data.items.forEach(item => {
                    html += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-details">
                            <div class="cart-item-title">${item.name}</div>
                            <div style="color: var(--primary); font-weight: 600;">₹${item.price}</div>
                            <div class="cart-item-controls">
                                <button onclick="updateCartQty(${item.id}, ${item.qty - 1})">-</button>
                                <span>${item.qty}</span>
                                <button onclick="updateCartQty(${item.id}, ${item.qty + 1})">+</button>
                                <button style="margin-left:auto; color:var(--danger); border:none; background:none; cursor:pointer;" onclick="removeCartItem(${item.id})">Remove</button>
                            </div>
                        </div>
                    </div>`;
                });
                cartItemsContainer.innerHTML = html;
                cartTotalAmount.innerText = parseFloat(data.total_price).toFixed(2);
            }
        });
    }

    // Initial cart load
    if (cartCount) {
        fetch('cart_action.php?action=get')
        .then(res => res.json())
        .then(data => {
            cartCount.innerText = data.total_items;
        });
    }

    // Checkout payment toggle logic
    const paymentMethodSelect = document.getElementById('payment_method');
    const onlinePaymentDetails = document.getElementById('online-payment-details');

    if (paymentMethodSelect && onlinePaymentDetails) {
        paymentMethodSelect.addEventListener('change', function() {
            if (this.value === 'Online') {
                onlinePaymentDetails.style.display = 'block';
                // ensure transaction id is required
                document.getElementById('transaction_id').required = true;
            } else {
                onlinePaymentDetails.style.display = 'none';
                document.getElementById('transaction_id').required = false;
            }
        });
    }
});

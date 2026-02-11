let cart = [];

const cartBtn = document.getElementById('cart-btn');
const cartPanel = document.getElementById('cart-panel');
const overlay = document.getElementById('cart-overlay');
const closeCart = document.getElementById('close-cart');
const cartItems = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const cartTotal = document.getElementById('cart-total');
const emptyCart = document.getElementById('empty-cart');
const orderBtn = document.getElementById('order-btn');

/* OPEN / CLOSE CART */
cartBtn.onclick = () => {
    cartPanel.classList.add('active');
    overlay.style.display = "block";
};

closeCart.onclick = closeCartPanel;
overlay.onclick = closeCartPanel;

function closeCartPanel() {
    cartPanel.classList.remove('active');
    overlay.style.display = "none";
}

/* PROFILE IMAGE UPLOAD */
const profilePic = document.getElementById('profile-pic');
const profileUpload = document.getElementById('profile-upload');

profilePic.onclick = () => profileUpload.click();

profileUpload.onchange = function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            profilePic.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

/* ADD TO CART */
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', function() {
        const name = this.dataset.name;
        const price = parseFloat(this.dataset.price);
        const image = this.dataset.image;

        const existing = cart.find(item => item.name === name);

        if (existing) {
            existing.qty++;
        } else {
            cart.push({ name, price, image, qty: 1 });
        }

        updateCart();
    });
});

/* UPDATE CART */
function updateCart() {
    cartItems.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        emptyCart.style.display = "block";
    } else {
        emptyCart.style.display = "none";

        cart.forEach((item, index) => {
            total += item.price * item.qty;

            const div = document.createElement('div');
            div.className = "cart-item";
            div.innerHTML = `
                <img src="${item.image}">
                <div>
                    <strong>${item.name}</strong>
                    <p>$${item.price}</p>
                    <div class="qty-control">
                        <button onclick="changeQty(${index}, -1)">-</button>
                        <span>${item.qty}</span>
                        <button onclick="changeQty(${index}, 1)">+</button>
                    </div>
                    <button onclick="removeItem(${index})">Remove</button>
                </div>
            `;
            cartItems.appendChild(div);
        });
    }

    cartCount.textContent = cart.reduce((sum, i) => sum + i.qty, 0);
    cartTotal.textContent = total.toFixed(2);
}

/* CHANGE QUANTITY */
function changeQty(index, delta) {
    cart[index].qty += delta;
    if (cart[index].qty <= 0) {
        cart.splice(index, 1);
    }
    updateCart();
}

/* REMOVE ITEM */
function removeItem(index) {
    cart.splice(index, 1);
    updateCart();
}

/* ORDER */
orderBtn.onclick = function() {
    if (cart.length === 0) {
        alert("Nothing in cart");
        return;
    }

    alert("You have successfully ordered your food package!");
    cart = [];
    updateCart();
    closeCartPanel();
};

const paymentModal = document.getElementById("payment-modal");
const closePayment = document.getElementById("close-payment");
const paymentAmount = document.getElementById("payment-amount");
const paymentForm = document.getElementById("payment-form");
const paymentSuccess = document.getElementById("payment-success");

/* OPEN PAYMENT MODAL */
orderBtn.onclick = function() {
    if (cart.length === 0) {
        alert("Nothing in cart");
        return;
    }

    paymentAmount.textContent = cartTotal.textContent;
    paymentModal.style.display = "flex";
};

/* CLOSE PAYMENT */
closePayment.onclick = () => {
    paymentModal.style.display = "none";
};

window.onclick = function(e) {
    if (e.target === paymentModal) {
        paymentModal.style.display = "none";
    }
};

/* PAYMENT METHOD SWITCH */
document.querySelectorAll(".method").forEach(btn => {
    btn.addEventListener("click", function() {
        document.querySelectorAll(".method").forEach(b => b.classList.remove("active"));
        this.classList.add("active");
    });
});

/* SIMULATE PAYMENT */
paymentForm.addEventListener("submit", function(e) {
    e.preventDefault();

    const payBtn = document.querySelector(".pay-btn");
    payBtn.textContent = "Processing...";
    payBtn.disabled = true;

    setTimeout(() => {
        payBtn.style.display = "none";
        paymentSuccess.style.display = "block";

        setTimeout(() => {
            paymentModal.style.display = "none";
            paymentSuccess.style.display = "none";
            payBtn.style.display = "block";
            payBtn.disabled = false;
            payBtn.textContent = "Pay $" + cartTotal.textContent;

            cart = [];
            updateCart();
            closeCartPanel();

        }, 2000);

    }, 2000);
});


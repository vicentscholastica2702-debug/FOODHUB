// Modal functionality
const loginBtn = document.getElementById('login-btn');
const registerBtn = document.getElementById('register-btn');
const loginModal = document.getElementById('login-modal');
const registerModal = document.getElementById('register-modal');
const closeBtns = document.querySelectorAll('.close');
const switchToRegister = document.getElementById('switch-to-register');
const orderBtns = document.querySelectorAll('.order-btn');

// Open modals
loginBtn.addEventListener('click', () => {
    loginModal.style.display = 'block';
});

registerBtn.addEventListener('click', () => {
    registerModal.style.display = 'block';
});

// Close modals
closeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        loginModal.style.display = 'none';
        registerModal.style.display = 'none';
    });
});

// Close modal when clicking outside
window.addEventListener('click', (e) => {
    if (e.target === loginModal) {
        loginModal.style.display = 'none';
    }
    if (e.target === registerModal) {
        registerModal.style.display = 'none';
    }
});

// Switch to register modal
switchToRegister.addEventListener('click', (e) => {
    e.preventDefault();
    loginModal.style.display = 'none';
    registerModal.style.display = 'block';
});

// Order buttons open login modal
orderBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        loginModal.style.display = 'block';
    });
});

// Form handling
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');
/*
loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    // Basic validation
    const email = loginForm.querySelector('input[type="email"]').value;
    const password = loginForm.querySelector('input[type="password"]').value;
    if (email && password) {
        alert('Login successful!');
        loginModal.style.display = 'none';
    } else {
        alert('Please fill in all fields.');
    }
});

registerForm.addEventListener('submit', (e) => {
    e.preventDefault();
    // Basic validation
    const email = registerForm.querySelector('input[type="email"]').value;
    const password = registerForm.querySelector('input[type="password"]').value;
    const confirmPassword = registerForm.querySelectorAll('input[type="password"]')[1].value;
    if (email && password && confirmPassword && password === confirmPassword) {
        alert('Registration successful!');
        registerModal.style.display = 'none';
    } else {
        alert('Please fill in all fields and ensure passwords match.');
    }
});
*/

// Slider functionality
const slides = document.querySelector('.slides');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');
let currentIndex = 0;
const totalSlides = 7;
let autoSlideInterval;

function updateSlide() {
    slides.style.transform = `translateX(-${currentIndex * (100 / totalSlides)}%)`;
}

function nextSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    updateSlide();
}

function prevSlide() {
    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
    updateSlide();
}

/*function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, 10000);
}*/

function startAutoSlide() {
    clearInterval(autoSlideInterval); // always clear first
    autoSlideInterval = setInterval(nextSlide, 5000);
}


function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

nextBtn.addEventListener('click', () => {
    stopAutoSlide();
    nextSlide();
    startAutoSlide();
});

prevBtn.addEventListener('click', () => {
    stopAutoSlide();
    prevSlide();
    startAutoSlide();
});

// Start auto slide on load
startAutoSlide();

// Pause auto slide on hover (optional enhancement)
const slider = document.querySelector('.slider');
if (slider) {
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);
}

/* ===== DASHBOARD FUNCTIONALITY ===== */

let cart = [];

const cartBtn = document.getElementById('cart-btn');
const cartModal = document.getElementById('cart-modal');
const closeCart = document.getElementById('close-cart');
const cartItems = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const totalPrice = document.getElementById('total-price');
const emptyMessage = document.getElementById('empty-message');
const orderBtn = document.getElementById('order-btn');
const successMessage = document.getElementById('success-message');

document.querySelectorAll('.add-btn').forEach(button => {
    button.addEventListener('click', function() {
        const name = this.dataset.name;
        const price = parseFloat(this.dataset.price);

        cart.push({ name, price });
        updateCart();
    });
});

cartBtn.onclick = () => cartModal.style.display = "flex";
closeCart.onclick = () => cartModal.style.display = "none";

window.onclick = function(e) {
    if (e.target === cartModal) {
        cartModal.style.display = "none";
    }
};

function updateCart() {
    cartItems.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        emptyMessage.style.display = "block";
    } else {
        emptyMessage.style.display = "none";

        cart.forEach((item, index) => {
            total += item.price;

            const div = document.createElement('div');
            div.className = "cart-item";
            div.innerHTML = `
                ${item.name} - $${item.price.toFixed(2)}
                <button class="remove-btn" onclick="removeItem(${index})">X</button>
            `;
            cartItems.appendChild(div);
        });
    }

    cartCount.textContent = cart.length;
    totalPrice.textContent = total.toFixed(2);
}

function removeItem(index) {
    cart.splice(index, 1);
    updateCart();
}

orderBtn.addEventListener('click', function() {
    if (cart.length === 0) return;

    successMessage.style.display = "block";

    setTimeout(() => {
        successMessage.style.display = "none";
    }, 3000);

    cart = [];
    updateCart();
    cartModal.style.display = "none";
});

// ================= ADMIN DASHBOARD LOGIC =================

// Admin dashboard data management
let users = [];
let orders = [];

// Initialize admin dashboard
function initializeAdminDashboard() {
    console.log('Initializing admin dashboard...');

    // Load data from localStorage
    loadAdminData();

    // Update summary cards
    updateSummaryCards();

    // Render tables
    renderOrdersTable();
    renderUsersTable();

    // Setup event listeners
    setupAdminEventListeners();
}

function loadAdminData() {
    // Load users (simulate user registration data)
    const savedUsers = localStorage.getItem('users');
    if (savedUsers) {
        users = JSON.parse(savedUsers);
    } else {
        // Initialize with default admin user
        users = [{
            email: 'admin@foodhub.com',
            profileImage: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=50&h=50&fit=crop&crop=face',
            registeredAt: new Date().toISOString()
        }];
        localStorage.setItem('users', JSON.stringify(users));
    }

    // Load orders (from completed orders)
    const savedOrders = localStorage.getItem('orders');
    if (savedOrders) {
        orders = JSON.parse(savedOrders);
    } else {
        orders = [];
    }
}

function updateSummaryCards() {
    const totalOrders = orders.length;
    const totalUsers = users.length;
    const totalRevenue = orders.reduce((sum, order) => sum + order.total, 0);

    document.getElementById('total-orders').textContent = totalOrders;
    document.getElementById('total-users').textContent = totalUsers;
    document.getElementById('total-revenue').textContent = `$${totalRevenue.toFixed(2)}`;
}

function renderOrdersTable() {
    const tbody = document.getElementById('orders-tbody');
    const noOrders = document.getElementById('no-orders');

    if (orders.length === 0) {
        tbody.innerHTML = '';
        noOrders.style.display = 'block';
        return;
    }

    noOrders.style.display = 'none';
    tbody.innerHTML = '';

    orders.forEach((order, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${order.id}</td>
            <td>${order.userEmail}</td>
            <td>${order.items.join(', ')}</td>
            <td>${order.address}</td>
            <td>$${order.total.toFixed(2)}</td>
            <td>${new Date(order.date).toLocaleDateString()}</td>
            <td><span class="status-${order.status.toLowerCase()}">${order.status}</span></td>
            <td>
                ${order.status === 'Pending' ? `<button class="action-btn complete-btn" onclick="completeOrder(${index})">Complete</button>` : ''}
                <button class="action-btn delete-btn" onclick="deleteOrder(${index})">Delete</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function renderUsersTable() {
    const tbody = document.getElementById('users-tbody');
    const noUsers = document.getElementById('no-users');

    if (users.length === 0) {
        tbody.innerHTML = '';
        noUsers.style.display = 'block';
        return;
    }

    noUsers.style.display = 'none';
    tbody.innerHTML = '';

    users.forEach((user, index) => {
        const userOrders = orders.filter(order => order.userEmail === user.email);
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><img src="${user.profileImage}" alt="Profile" class="user-avatar"></td>
            <td>${user.email}</td>
            <td>${new Date(user.registeredAt).toLocaleDateString()}</td>
            <td>${userOrders.length}</td>
            <td>
                <button class="action-btn remove-user-btn" onclick="removeUser(${index})">Remove User</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function setupAdminEventListeners() {
    // Logout functionality
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            localStorage.removeItem('adminLoggedIn');
            window.location.href = 'index.html';
        });
    }

    // Confirmation modal
    const confirmModal = document.getElementById('confirm-modal');
    const confirmClose = document.querySelector('.confirm-close');
    const confirmYes = document.getElementById('confirm-yes');
    const confirmNo = document.getElementById('confirm-no');

    let currentAction = null;

    if (confirmClose) {
        confirmClose.addEventListener('click', () => {
            confirmModal.style.display = 'none';
        });
    }

    if (confirmNo) {
        confirmNo.addEventListener('click', () => {
            confirmModal.style.display = 'none';
            currentAction = null;
        });
    }

    if (confirmYes) {
        confirmYes.addEventListener('click', () => {
            if (currentAction) {
                currentAction();
            }
            confirmModal.style.display = 'none';
            currentAction = null;
        });
    }

    // Close modal when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === confirmModal) {
            confirmModal.style.display = 'none';
            currentAction = null;
        }
    });

    // Global functions for inline event handlers
    window.completeOrder = function(index) {
        orders[index].status = 'Completed';
        localStorage.setItem('orders', JSON.stringify(orders));
        updateSummaryCards();
        renderOrdersTable();
    };

    window.deleteOrder = function(index) {
        currentAction = () => {
            orders.splice(index, 1);
            localStorage.setItem('orders', JSON.stringify(orders));
            updateSummaryCards();
            renderOrdersTable();
        };

        document.getElementById('confirm-message').textContent = 'Are you sure you want to delete this order?';
        confirmModal.style.display = 'block';
    };

    window.removeUser = function(index) {
        currentAction = () => {
            const userEmail = users[index].email;
            users.splice(index, 1);
            // Remove user's orders
            orders = orders.filter(order => order.userEmail !== userEmail);
            localStorage.setItem('users', JSON.stringify(users));
            localStorage.setItem('orders', JSON.stringify(orders));
            updateSummaryCards();
            renderUsersTable();
            renderOrdersTable();
        };

        document.getElementById('confirm-message').textContent = 'Are you sure you want to remove this user? This will also delete all their orders.';
        confirmModal.style.display = 'block';
    };
}

// Simulate order completion from user dashboard
function addCompletedOrder(orderData) {
    const order = {
        id: 'ORD-' + Date.now(),
        userEmail: orderData.userEmail || 'user@example.com',
        items: orderData.items || [],
        address: orderData.address || '',
        total: orderData.total || 0,
        date: new Date().toISOString(),
        status: 'Pending'
    };

    orders.push(order);
    localStorage.setItem('orders', JSON.stringify(orders));
}

// Initialize dashboard features
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, checking for dashboard elements...');

    // Only run dashboard code if we're on the dashboard page
    if (document.getElementById('dashboard-header')) {
        console.log('Dashboard page detected, initializing features...');
        initializeDashboardFeatures();
    } else if (document.getElementById('admin-header')) {
        console.log('Admin dashboard page detected, initializing admin features...');
        initializeAdminDashboard();
    } else {
        console.log('Not dashboard page, skipping dashboard initialization');
    }
});
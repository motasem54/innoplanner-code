// Cart Functions

// Add product to cart
function addToCart(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);

    fetch('api/add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            updateCartCount(data.cart_count);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('حدث خطأ أثناء إضافة المنتج', 'error');
    });
}

// Add product to cart with custom quantity
function addToCartWithQuantity(productId) {
    const quantityInput = document.getElementById('quantity');
    const quantity = quantityInput ? parseInt(quantityInput.value) : 1;

    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch('api/add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            updateCartCount(data.cart_count);
            // Optionally redirect to cart
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 1000);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('حدث خطأ أثناء إضافة المنتج', 'error');
    });
}

// Update cart count in header
function updateCartCount(count) {
    const cartLinks = document.querySelectorAll('.nav a[href="cart.php"]');
    cartLinks.forEach(link => {
        link.textContent = `السلة (${count})`;
    });
}

// Quantity selector functions
function increaseQuantity(maxStock) {
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        let currentValue = parseInt(quantityInput.value);
        if (currentValue < maxStock) {
            quantityInput.value = currentValue + 1;
        }
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        let currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
        }
    }
}

// Notification system
function showNotification(message, type = 'success') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notif => notif.remove());

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;

    // Style the notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        padding: 1rem 2rem;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: bold;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideDown 0.3s ease-out;
    `;

    if (type === 'success') {
        notification.style.backgroundColor = '#27ae60';
        notification.style.color = 'white';
    } else {
        notification.style.backgroundColor = '#e74c3c';
        notification.style.color = 'white';
    }

    // Add to page
    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideUp 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            top: -100px;
            opacity: 0;
        }
        to {
            top: 20px;
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            top: 20px;
            opacity: 1;
        }
        to {
            top: -100px;
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Validate checkout form
    const checkoutForm = document.querySelector('form[action="checkout.php"]');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();

            if (!name || !email || !phone || !address) {
                e.preventDefault();
                showNotification('الرجاء ملء جميع الحقول المطلوبة', 'error');
                return false;
            }

            // Simple email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                showNotification('البريد الإلكتروني غير صحيح', 'error');
                return false;
            }
        });
    }

    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Confirm delete actions
    const deleteForms = document.querySelectorAll('form[action*="delete"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('هل أنت متأكد من الحذف؟')) {
                e.preventDefault();
                return false;
            }
        });
    });
});

// Search functionality
function handleSearch(event) {
    event.preventDefault();
    const searchInput = document.querySelector('.search-input');
    if (searchInput && searchInput.value.trim()) {
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('search', searchInput.value.trim());
        window.location.href = currentUrl.toString();
    }
}

// Clear search
function clearSearch() {
    const currentUrl = new URL(window.location.href);
    currentUrl.searchParams.delete('search');
    window.location.href = currentUrl.toString();
}

// Mobile menu toggle (if needed in future)
function toggleMobileMenu() {
    const sidebar = document.querySelector('.admin-sidebar');
    if (sidebar) {
        const currentLeft = sidebar.style.left;
        sidebar.style.left = currentLeft === '0px' ? '-250px' : '0px';
    }
}

// Image error handling
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'images/no-image.jpg';
        });
    });
});

// Print order function
function printOrder() {
    window.print();
}

// Export order to PDF (placeholder function)
function exportOrderToPDF(orderId) {
    showNotification('جاري تصدير الطلب...', 'success');
    // This would require a backend implementation
}

// Product quick view (can be implemented later)
function quickView(productId) {
    // Show modal with product details
    console.log('Quick view for product:', productId);
}

// Add to wishlist (can be implemented later)
function addToWishlist(productId) {
    showNotification('تمت الإضافة إلى قائمة الأمنيات', 'success');
    // This would require database implementation
}

// Compare products (can be implemented later)
function addToCompare(productId) {
    showNotification('تمت الإضافة للمقارنة', 'success');
    // This would require session storage implementation
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('تم النسخ', 'success');
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}

// Smooth scroll to top
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Add scroll to top button when scrolling
window.addEventListener('scroll', function() {
    const scrollButton = document.getElementById('scrollToTop');
    if (scrollButton) {
        if (window.pageYOffset > 300) {
            scrollButton.style.display = 'block';
        } else {
            scrollButton.style.display = 'none';
        }
    }
});

// Format currency
function formatCurrency(amount) {
    return amount.toFixed(2) + ' ر.س';
}

// Calculate cart total
function calculateCartTotal() {
    let total = 0;
    const cartItems = document.querySelectorAll('.cart-item');

    cartItems.forEach(item => {
        const priceElement = item.querySelector('.cart-item-price');
        const quantityElement = item.querySelector('.quantity-input-cart');

        if (priceElement && quantityElement) {
            const price = parseFloat(priceElement.textContent.replace(/[^\d.]/g, ''));
            const quantity = parseInt(quantityElement.value);
            total += price * quantity;
        }
    });

    return total;
}

// Local storage helpers
function saveToLocalStorage(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
        console.error('Error saving to localStorage:', e);
    }
}

function getFromLocalStorage(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('Error reading from localStorage:', e);
        return null;
    }
}

// Dark mode toggle (can be implemented)
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    const isDarkMode = document.body.classList.contains('dark-mode');
    saveToLocalStorage('darkMode', isDarkMode);
}

// Load dark mode preference
document.addEventListener('DOMContentLoaded', function() {
    const darkMode = getFromLocalStorage('darkMode');
    if (darkMode) {
        document.body.classList.add('dark-mode');
    }
});

// Debounce function for search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Live search (can be implemented)
const liveSearch = debounce(function(searchTerm) {
    if (searchTerm.length >= 3) {
        // Perform AJAX search
        console.log('Searching for:', searchTerm);
    }
}, 300);

// Initialize tooltips (if using a tooltip library)
function initTooltips() {
    // Tooltip initialization code
}

// Console welcome message
console.log('%c مرحباً بك في متجر الاكسسوارات! ', 'background: #667eea; color: white; font-size: 20px; padding: 10px;');
console.log('تم تطوير هذا الموقع باستخدام PHP و MySQL');

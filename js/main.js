// GRAKO Website JavaScript

document.addEventListener('DOMContentLoaded', function() {

    //portada hero
    const slides = document.querySelectorAll('.hero-slider .slide');
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');

    let current = 0;

    function showSlide(index) {

        slides.forEach(slide => {
            slide.classList.remove('active');
        });

        slides[index].classList.add('active');
    }

    function nextSlide() {
        current++;

        if(current >= slides.length){
            current = 0;
        }

        showSlide(current);
    }

    function prevSlide() {
        current--;

        if(current < 0){
            current = slides.length - 1;
        }

        showSlide(current);
    }

    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);

    // Automático cada 5 segundos
    setInterval(nextSlide, 5000);

    
    // Mobile Menu Toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
    /* navbar mantener estatico al scroll*/ 
    const nav = document.querySelector('.main-nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            nav.classList.add('fixed');
        } else {
            nav.classList.remove('fixed');
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (navMenu && !navMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
            navMenu.classList.remove('active');
            if (mobileMenuBtn) mobileMenuBtn.classList.remove('active');
        }
    });

    // Search form
    const searchForm = document.querySelector('.search-bar');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = this.querySelector('input').value.trim();
            if (query) {
                window.location.href = 'tienda.php?search=' + encodeURIComponent(query);
            }
        });
    }

    // Add to cart functionality
    const addToCartButtons = document.querySelectorAll('.btn-add-cart, .product-quick-add');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const productCard = this.closest('.product-card');
            const productName = productCard ? productCard.querySelector('.product-title a').textContent : 'Producto';

            // Animate button
            this.classList.add('adding');
            this.textContent = 'Agregando...';

            setTimeout(() => {
                this.classList.remove('adding');
                this.textContent = 'Agregado!';

                // Update cart count
                const cartCount = document.querySelector('.cart-count');
                if (cartCount) {
                    let count = parseInt(cartCount.textContent) || 0;
                    cartCount.textContent = count + 1;
                }

                // Show notification
                showNotification(`${productName} agregado al carrito`);

                setTimeout(() => {
                    this.textContent = 'Añadir al carrito';
                }, 2000);
            }, 800);
        });
    });

    // Notification function
    function showNotification(message) {
        // Remove existing notification
        const existing = document.querySelector('.notification');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.innerHTML = `
            <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
            <span>${message}</span>
        `;

        // Add styles
        notification.style.cssText = `
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: #2f374c;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 9999;
            animation: slideIn 0.3s ease;
        `;

        notification.querySelector('svg').style.cssText = `
            width: 20px;
            height: 20px;
            fill: #25D366;
        `;

        document.body.appendChild(notification);

        // Add animation keyframes
        if (!document.querySelector('#notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
                @keyframes slideIn {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
            `;
            document.head.appendChild(style);
        }

        setTimeout(() => {
            notification.style.animation = 'slideIn 0.3s ease reverse';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Contact form submission
    const contactForm = document.querySelector('.contact-form form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.textContent = 'Enviando...';
            submitBtn.disabled = true;

            // Simulate form submission
            setTimeout(() => {
                showNotification('Mensaje enviado correctamente');
                this.reset();
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 1500);
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // Header scroll effect
    let lastScroll = 0;
    const header = document.querySelector('.header');
    const mainNav = document.querySelector('.main-nav');

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 100) {
            if (header) header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
        } else {
            if (header) header.style.boxShadow = 'none';
        }

        lastScroll = currentScroll;
    });

    // Lazy load images
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Product card hover effects
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Category dropdown on mobile
    const categoriesBtn = document.querySelector('.categories-btn');
    const categoriesMenu = document.querySelector('.categories-menu');

    if (window.innerWidth <= 768 && categoriesBtn && categoriesMenu) {
        categoriesBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            categoriesMenu.classList.toggle('mobile-open');
        });
    }

    console.log('GRAKO Website loaded successfully!');
});

// Utility function to format currency
function formatCurrency(amount) {
    return 'S/ ' + parseFloat(amount).toFixed(2);
}

// Cart management (simple implementation)
const Cart = {
    items: [],

    add: function(product) {
        const existing = this.items.find(item => item.id === product.id);
        if (existing) {
            existing.quantity++;
        } else {
            this.items.push({ ...product, quantity: 1 });
        }
        this.updateUI();
        this.save();
    },

    remove: function(productId) {
        this.items = this.items.filter(item => item.id !== productId);
        this.updateUI();
        this.save();
    },

    getTotal: function() {
        return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    },

    getCount: function() {
        return this.items.reduce((count, item) => count + item.quantity, 0);
    },

    updateUI: function() {
        const countEl = document.querySelector('.cart-count');
        if (countEl) {
            countEl.textContent = this.getCount();
        }
    },

    save: function() {
        localStorage.setItem('grako_cart', JSON.stringify(this.items));
    },

    load: function() {
        const saved = localStorage.getItem('grako_cart');
        if (saved) {
            this.items = JSON.parse(saved);
            this.updateUI();
        }
    }
};

// Load cart on page load
Cart.load();

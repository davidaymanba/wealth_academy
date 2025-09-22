// Enhanced JavaScript for Wealth Academy Landing Page

document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS (Animate On Scroll)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    }

    // Initialize tooltips
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Enhanced Email Subscription Form
    const emailForm = document.getElementById('email-subscription-form');
    const emailInput = document.getElementById('email-input');
    const submitBtn = document.getElementById('submit-btn');
    const loadingSpinner = document.getElementById('loading-spinner');
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');

    if (emailForm) {
        emailForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = emailInput.value.trim();

            if (!email) {
                showError('يرجى إدخال البريد الإلكتروني');
                return;
            }

            if (!isValidEmail(email)) {
                showError('يرجى إدخال بريد إلكتروني صحيح');
                return;
            }

            showLoading();

            try {
                const response = await fetch('/subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email: email })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess(data.message || 'تم الاشتراك بنجاح! تفقد بريدك الإلكتروني لتحميل هديتك المجانية.');
                    emailInput.value = '';

                    // Track conversion
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'conversion', {
                            event_category: 'engagement',
                            event_label: 'email_subscription'
                        });
                    }
                } else {
                    const errorMsg = data.errors ?
                        Object.values(data.errors).flat().join(', ') :
                        (data.message || 'حدث خطأ، يرجى المحاولة مرة أخرى');
                    showError(errorMsg);
                }
            } catch (error) {
                console.error('Subscription error:', error);
                showError('حدث خطأ في الاتصال، يرجى المحاولة مرة أخرى');
            }

            hideLoading();
        });

        // Real-time email validation
        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            const isValid = email === '' || isValidEmail(email);

            this.classList.toggle('is-invalid', !isValid && email !== '');
            this.classList.toggle('is-valid', isValid && email !== '');
        });
    }

    // PayPal Payment Integration
    const paypalButtons = document.getElementById('paypal-button-container');

    if (paypalButtons && typeof paypal !== 'undefined') {
        paypal.Buttons({
            style: {
                shape: 'rect',
                color: 'gold',
                layout: 'vertical',
                label: 'paypal',
                height: 55
            },

            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '29.99',
                            currency_code: 'USD'
                        },
                        description: 'كتاب اصنع ثروتك الرقمية من الإنستجرام'
                    }]
                });
            },

            onApprove: function(data, actions) {
                showPaymentLoading();

                return actions.order.capture().then(function(details) {
                    // Send order details to server
                    return fetch('/process-payment', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            orderID: data.orderID,
                            payerID: data.payerID,
                            details: details
                        })
                    });
                })
                .then(response => response.json())
                .then(data => {
                    hidePaymentLoading();

                    if (data.success) {
                        showPaymentSuccess(data.message);

                        // Track purchase conversion
                        if (typeof gtag !== 'undefined') {
                            gtag('event', 'purchase', {
                                transaction_id: data.orderID,
                                value: 29.99,
                                currency: 'USD',
                                items: [{
                                    item_id: 'wealth-book',
                                    item_name: 'كتاب اصنع ثروتك الرقمية',
                                    category: 'ebook',
                                    quantity: 1,
                                    price: 29.99
                                }]
                            });
                        }
                    } else {
                        showPaymentError(data.message || 'حدث خطأ في معالجة الدفع');
                    }
                })
                .catch(error => {
                    hidePaymentLoading();
                    console.error('Payment processing error:', error);
                    showPaymentError('حدث خطأ في معالجة الدفع، يرجى المحاولة مرة أخرى');
                });
            },

            onError: function(err) {
                console.error('PayPal error:', err);
                showPaymentError('حدث خطأ في نظام الدفع، يرجى المحاولة مرة أخرى');
            },

            onCancel: function(data) {
                console.log('Payment cancelled:', data);
                showPaymentInfo('تم إلغاء عملية الدفع');
            }
        }).render('#paypal-button-container');
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Countdown timer for limited offers
    function startCountdown(endTime) {
        const countdownElement = document.getElementById('countdown-timer');
        if (!countdownElement) return;

        const timer = setInterval(function() {
            const now = new Date().getTime();
            const distance = endTime - now;

            if (distance < 0) {
                clearInterval(timer);
                countdownElement.innerHTML = "انتهت المدة";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            countdownElement.innerHTML = `
                <span class="countdown-item">
                    <span class="countdown-number">${days}</span>
                    <span class="countdown-label">يوم</span>
                </span>
                <span class="countdown-item">
                    <span class="countdown-number">${hours}</span>
                    <span class="countdown-label">ساعة</span>
                </span>
                <span class="countdown-item">
                    <span class="countdown-number">${minutes}</span>
                    <span class="countdown-label">دقيقة</span>
                </span>
                <span class="countdown-item">
                    <span class="countdown-number">${seconds}</span>
                    <span class="countdown-label">ثانية</span>
                </span>
            `;
        }, 1000);
    }

    // Start countdown (48 hours from now)
    const offerEndTime = new Date().getTime() + (48 * 60 * 60 * 1000);
    startCountdown(offerEndTime);

    // Helper Functions
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function showLoading() {
        if (loadingSpinner) loadingSpinner.classList.remove('d-none');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
        }
    }

    function hideLoading() {
        if (loadingSpinner) loadingSpinner.classList.add('d-none');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-gift"></i> احصل على هديتك المجانية';
        }
    }

    function showSuccess(message) {
        if (successMessage) {
            successMessage.textContent = message;
            successMessage.classList.remove('d-none');
        }
        if (errorMessage) errorMessage.classList.add('d-none');

        // Auto-hide after 5 seconds
        setTimeout(() => {
            if (successMessage) successMessage.classList.add('d-none');
        }, 5000);
    }

    function showError(message) {
        if (errorMessage) {
            errorMessage.textContent = message;
            errorMessage.classList.remove('d-none');
        }
        if (successMessage) successMessage.classList.add('d-none');

        // Auto-hide after 5 seconds
        setTimeout(() => {
            if (errorMessage) errorMessage.classList.add('d-none');
        }, 5000);
    }

    function showPaymentLoading() {
        const overlay = document.createElement('div');
        overlay.id = 'payment-loading';
        overlay.innerHTML = `
            <div class="loading-content">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-3">جاري معالجة الدفع...</p>
            </div>
        `;
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            color: white;
            text-align: center;
        `;
        document.body.appendChild(overlay);
    }

    function hidePaymentLoading() {
        const overlay = document.getElementById('payment-loading');
        if (overlay) overlay.remove();
    }

    function showPaymentSuccess(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'تم الدفع بنجاح!',
                text: message,
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#28a745'
            });
        } else {
            alert('تم الدفع بنجاح! ' + message);
        }
    }

    function showPaymentError(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'خطأ في الدفع',
                text: message,
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#dc3545'
            });
        } else {
            alert('خطأ في الدفع: ' + message);
        }
    }

    function showPaymentInfo(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'معلومات',
                text: message,
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#007bff'
            });
        } else {
            alert(message);
        }
    }

    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);

    // Observe all elements with animation classes
    document.querySelectorAll('[data-aos]').forEach(el => {
        observer.observe(el);
    });

    // Track page views and engagement
    if (typeof gtag !== 'undefined') {
        gtag('config', 'GA_MEASUREMENT_ID', {
            page_title: 'أكاديمية الثراء الرقمي - صفحة الهبوط',
            page_location: window.location.href
        });

        // Track scroll depth
        let maxScroll = 0;
        window.addEventListener('scroll', function() {
            const scrollPercent = Math.round((window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100);
            if (scrollPercent > maxScroll && scrollPercent % 25 === 0) {
                maxScroll = scrollPercent;
                gtag('event', 'scroll', {
                    event_category: 'engagement',
                    event_label: `${scrollPercent}%`,
                    value: scrollPercent
                });
            }
        });
    }

    // Add floating action button for mobile
    if (window.innerWidth <= 768) {
        const floatingBtn = document.createElement('div');
        floatingBtn.innerHTML = `
            <button class="btn btn-success btn-lg floating-btn" onclick="document.getElementById('email-subscription-form').scrollIntoView({behavior: 'smooth'})">
                <i class="fas fa-gift"></i> هديتك المجانية
            </button>
        `;
        floatingBtn.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        `;
        document.body.appendChild(floatingBtn);
    }
});

// Service Worker for offline functionality (Progressive Web App)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('SW registered: ', registration);
            })
            .catch(function(registrationError) {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

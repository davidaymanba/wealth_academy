// Enhanced user experience and analytics tracking
document.addEventListener('DOMContentLoaded', function() {

    // Smooth scrolling for all anchor links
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

    // Enhanced form submission with better UX
    const subscribeForm = document.getElementById('subscribeForm');
    if (subscribeForm) {
        subscribeForm.addEventListener('submit', handleFormSubmission);
    }

    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Page scroll animations
    handleScrollAnimations();

    // Exit intent detection for additional conversion opportunity
    if (!isMobile()) {
        detectExitIntent();
    }

    // Track user engagement
    trackUserEngagement();
});

function handleFormSubmission(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const email = formData.get('email');
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    // Validate email format
    if (!isValidEmail(email)) {
        showAlert('يرجى إدخال بريد إلكتروني صحيح', 'error');
        return;
    }

    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الإرسال...';
    submitBtn.disabled = true;

    // Track form submission attempt
    gtag && gtag('event', 'form_submission_attempt', {
        'event_category': 'engagement',
        'event_label': 'email_signup'
    });

    // Send AJAX request
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide form and show success message
            form.style.display = 'none';
            document.getElementById('successMessage').classList.add('show');

            // Track successful subscription
            gtag && gtag('event', 'conversion', {
                'send_to': 'AW-CONVERSION_ID/CONVERSION_LABEL', // Replace with your conversion ID
                'event_category': 'lead_generation',
                'event_label': 'email_signup_success'
            });

            // Facebook Pixel tracking
            fbq && fbq('track', 'Lead');

            // Show upsell section after 2 seconds
            setTimeout(() => {
                const upsellSection = document.getElementById('upsellSection');
                upsellSection.classList.add('show');
                upsellSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                // Track upsell view
                gtag && gtag('event', 'upsell_view', {
                    'event_category': 'engagement',
                    'event_label': 'book_offer'
                });
            }, 2000);

            // Store email for retargeting
            localStorage.setItem('subscriber_email', email);
            localStorage.setItem('subscription_date', new Date().toISOString());

        } else {
            showAlert(data.message || 'حدث خطأ، يرجى المحاولة مرة أخرى', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('حدث خطأ في الاتصال، يرجى المحاولة مرة أخرى', 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Insert at the top of the form container
    const formContainer = document.querySelector('.lead-form');
    formContainer.insertBefore(alertDiv, formContainer.firstChild);

    // Auto-hide after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

function handleScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);

    // Observe elements that should animate
    document.querySelectorAll('.stats-card, .lead-form, .book-mockup, .pdf-mockup').forEach(el => {
        observer.observe(el);
    });
}

function detectExitIntent() {
    let hasTriggered = false;

    document.addEventListener('mouseleave', function(e) {
        if (e.clientY <= 0 && !hasTriggered) {
            hasTriggered = true;

            // Track exit intent
            gtag && gtag('event', 'exit_intent', {
                'event_category': 'engagement',
                'event_label': 'mouse_leave'
            });

            // Show exit intent popup (you can customize this)
            if (!localStorage.getItem('subscriber_email')) {
                showExitIntentPopup();
            }
        }
    });
}

function showExitIntentPopup() {
    // Create a simple exit intent modal
    const modal = document.createElement('div');
    modal.className = 'exit-intent-modal';
    modal.innerHTML = `
        <div class="exit-intent-content">
            <div class="exit-intent-close">&times;</div>
            <h3>⏰ انتظر! لا تفوت هذه الفرصة</h3>
            <p>احصل على هديتك المجانية قبل المغادرة</p>
            <p><strong>خارطة طريق الربح من انستجرام</strong></p>
            <div class="exit-intent-actions">
                <button class="btn btn-primary" onclick="scrollToForm()">أريد الهدية المجانية</button>
                <button class="btn btn-outline-secondary" onclick="closeExitIntent()">لا، شكراً</button>
            </div>
        </div>
    `;

    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .exit-intent-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        }
        .exit-intent-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            max-width: 500px;
            position: relative;
            animation: slideIn 0.3s ease;
        }
        .exit-intent-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
            color: #999;
        }
        .exit-intent-actions {
            margin-top: 20px;
        }
        .exit-intent-actions .btn {
            margin: 0 10px;
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideIn { from { transform: translateY(-50px); } to { transform: translateY(0); } }
    `;

    document.head.appendChild(style);
    document.body.appendChild(modal);

    // Close on click outside or close button
    modal.addEventListener('click', function(e) {
        if (e.target === modal || e.target.classList.contains('exit-intent-close')) {
            closeExitIntent();
        }
    });
}

function scrollToForm() {
    closeExitIntent();
    document.querySelector('.lead-form').scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}

function closeExitIntent() {
    const modal = document.querySelector('.exit-intent-modal');
    if (modal) {
        modal.remove();
    }
}

function trackUserEngagement() {
    let startTime = Date.now();
    let maxScroll = 0;

    // Track scroll depth
    window.addEventListener('scroll', function() {
        const scrollPercent = Math.round((window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100);
        maxScroll = Math.max(maxScroll, scrollPercent);

        // Track milestone scrolls
        if (scrollPercent >= 50 && !window.scroll50Tracked) {
            window.scroll50Tracked = true;
            gtag && gtag('event', 'scroll_depth', {
                'event_category': 'engagement',
                'event_label': '50_percent'
            });
        }

        if (scrollPercent >= 75 && !window.scroll75Tracked) {
            window.scroll75Tracked = true;
            gtag && gtag('event', 'scroll_depth', {
                'event_category': 'engagement',
                'event_label': '75_percent'
            });
        }
    });

    // Track time on page when user leaves
    window.addEventListener('beforeunload', function() {
        const timeSpent = Math.round((Date.now() - startTime) / 1000);

        gtag && gtag('event', 'page_engagement', {
            'event_category': 'engagement',
            'custom_parameter_1': timeSpent,
            'custom_parameter_2': maxScroll
        });
    });

    // Track clicks on important elements
    document.addEventListener('click', function(e) {
        const element = e.target.closest('[data-track]');
        if (element) {
            const trackingData = element.dataset.track;
            gtag && gtag('event', 'element_click', {
                'event_category': 'interaction',
                'event_label': trackingData
            });
        }
    });
}

function isMobile() {
    return window.innerWidth <= 768;
}

// Utility function for formatting numbers
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Add CSS animations
const animationCSS = `
    <style>
        .animate-in {
            animation: slideInUp 0.6s ease forwards;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .lazy {
            opacity: 0;
            transition: opacity 0.3s;
        }

        .lazy.loaded {
            opacity: 1;
        }
    </style>
`;

document.head.insertAdjacentHTML('beforeend', animationCSS);

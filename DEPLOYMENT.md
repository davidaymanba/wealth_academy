# Production Deployment Checklist

## 🔧 Pre-Deployment Setup

### 1. Environment Configuration

```bash
# Copy and configure environment
cp .env.example .env.production

# Update these values in .env.production:
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# PayPal Configuration
PAYPAL_CLIENT_ID=your_live_paypal_client_id
PAYPAL_CLIENT_SECRET=your_live_paypal_client_secret
PAYPAL_MODE=live

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="أكاديمية الثراء الرقمي"
```

### 2. Security Setup

```bash
# Generate application key
php artisan key:generate

# Create storage link
php artisan storage:link

# Set proper permissions
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### 3. Database Migration

```bash
# Run migrations
php artisan migrate --force

# Seed initial data if needed
php artisan db:seed
```

### 4. Cache Optimization

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Clear all cache
php artisan optimize
```

## 📊 Analytics Setup

### Google Analytics 4

```html
<!-- Add to landing.blade.php head section -->
<script
    async
    src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"
></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() {
        dataLayer.push(arguments);
    }
    gtag("js", new Date());
    gtag("config", "GA_MEASUREMENT_ID");
</script>
```

### Facebook Pixel

```html
<!-- Add to landing.blade.php head section -->
<script>
    !(function (f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function () {
            n.callMethod
                ? n.callMethod.apply(n, arguments)
                : n.queue.push(arguments);
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = "2.0";
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s);
    })(
        window,
        document,
        "script",
        "https://connect.facebook.net/en_US/fbevents.js"
    );
    fbq("init", "YOUR_PIXEL_ID");
    fbq("track", "PageView");
</script>
```

## 🔐 SSL Certificate

```bash
# Install SSL certificate (Let's Encrypt example)
certbot --nginx -d your-domain.com -d www.your-domain.com
```

## 📱 PWA Configuration

### Manifest File

Create `public/manifest.json`:

```json
{
    "name": "أكاديمية الثراء الرقمي",
    "short_name": "WealthAcademy",
    "description": "طريقك نحو الثراء الرقمي من الإنستجرام",
    "start_url": "/",
    "display": "standalone",
    "background_color": "#ffffff",
    "theme_color": "#667eea",
    "icons": [
        {
            "src": "/images/icon-192x192.png",
            "sizes": "192x192",
            "type": "image/png"
        },
        {
            "src": "/images/icon-512x512.png",
            "sizes": "512x512",
            "type": "image/png"
        }
    ]
}
```

### Service Worker

Create `public/sw.js`:

```javascript
const CACHE_NAME = "wealth-academy-v1";
const urlsToCache = [
    "/",
    "/css/enhancements.css",
    "/js/app-enhanced-new.js",
    "/images/logo.png",
];

self.addEventListener("install", function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME).then(function (cache) {
            return cache.addAll(urlsToCache);
        })
    );
});

self.addEventListener("fetch", function (event) {
    event.respondWith(
        caches.match(event.request).then(function (response) {
            if (response) {
                return response;
            }
            return fetch(event.request);
        })
    );
});
```

## ⚡ Performance Optimization

### Image Optimization

```bash
# Optimize images
# - Use WebP format when possible
# - Compress images to reduce file size
# - Implement lazy loading
```

### CDN Setup

```html
<!-- Use CDN for external libraries -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
/>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

## 📈 Monitoring & Backup

### Error Monitoring

```bash
# Install Laravel Telescope for debugging (development only)
composer require laravel/telescope --dev
php artisan telescope:install
```

### Backup Strategy

```bash
# Database backup script
#!/bin/bash
mysqldump -u username -p database_name > backup_$(date +%Y%m%d_%H%M%S).sql

# File backup
tar -czf files_backup_$(date +%Y%m%d_%H%M%S).tar.gz /path/to/project
```

## 🚀 Deployment Commands

### Using Git Deployment

```bash
# Pull latest changes
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart queue workers
php artisan queue:restart
```

## 📋 Post-Deployment Checklist

-   [ ] SSL certificate installed and working
-   [ ] PayPal integration tested with live credentials
-   [ ] Email delivery tested
-   [ ] File downloads working
-   [ ] Analytics tracking confirmed
-   [ ] Mobile responsiveness verified
-   [ ] Page speed optimized (GTMetrix/PageSpeed Insights)
-   [ ] SEO meta tags configured
-   [ ] Error monitoring setup
-   [ ] Backup system configured
-   [ ] Domain and DNS properly configured

## 🎯 Marketing Launch

### Instagram Campaign Setup

1. Create engaging posts with landing page link
2. Use Instagram Stories with swipe-up links
3. Set up Instagram ads targeting digital entrepreneurs
4. Create bio link leading to landing page

### Content Marketing

1. Share valuable tips on Instagram regularly
2. Create carousel posts about digital wealth strategies
3. Use relevant hashtags: #ثراء*رقمي #انستجرام*ماركتنج #ريادة_أعمال

### Email Marketing Follow-up

1. Set up automated email sequences
2. Create value-driven content series
3. Regular newsletters with tips and offers

---

🎉 **Your Instagram marketing funnel is now ready for launch!**

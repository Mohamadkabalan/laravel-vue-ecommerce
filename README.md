# Trendy

A Laravel + Vue e-commerce platform with a storefront, an admin panel, multi-channel and multi-locale catalogues, cart and catalogue price rules, booking products, checkout with PayPal, inventory, GDPR tools, import/export, and AI-assisted content (MagicAI).

> **Developed and Designed By Mohamad Kabalan**.


## Requirements

PHP 8.2+ with `calendar`, `curl`, `intl`, `mbstring`, `openssl`, `pdo_mysql` and `tokenizer`; MySQL 8 or MariaDB; Composer; Node.js for the theme assets.

## Getting started

```bash
composer install
php artisan trendy:install   # creates .env, runs migrations and seeds, creates the admin user
php artisan serve            # http://127.0.0.1:8000, admin at /admin
```

## Packages

`packages/Extensions/` contains one Laravel package per domain:
Admin, Attribute, BookingProduct, CMS, CartRule, CatalogRule, Category, Checkout, Core, Customer, DataGrid, DataTransfer, DebugBar, FPC, GDPR, Installer, Inventory, MagicAI, Marketing, Notification, Payment, Paypal, Product, Rule, Sales, Shipping, Shop, Sitemap, SocialLogin, SocialShare, Tax, Theme and User.

## License

MIT.  © 2010-2025 Software.

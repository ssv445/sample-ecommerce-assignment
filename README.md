# Simple E-commerce Shopping Cart

A Laravel-based e-commerce shopping cart application with user authentication, product browsing, cart management, and order processing.

## Features

- User authentication (registration, login, logout)
- Product browsing with search functionality
- Shopping cart (add, update quantity, remove items)
- Checkout and order placement
- Order history
- Low stock email notifications (via Laravel Queue)
- Daily sales report (scheduled job)

## Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Livewire
- **Styling:** Tailwind CSS
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Authentication:** Laravel Breeze

## Requirements

- PHP 8.2+
- Composer
- Node.js & NPM

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd sample-ecommerce-assignment
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install NPM dependencies and build assets:
```bash
npm install
npm run build
```

4. Copy the environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Run migrations and seed the database:
```bash
php artisan migrate --seed
```

7. Start the development server:
```bash
php artisan serve
```

8. Visit `http://localhost:8000` in your browser.

## Default Credentials

After seeding, you can log in with:
- **Email:** admin@example.com
- **Password:** password

## Queue Configuration

For the low stock notification to work, you need to run the queue worker:

```bash
php artisan queue:work
```

For the daily sales report scheduled job, add this cron entry to your server:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Email Configuration

By default, emails are logged to `storage/logs/laravel.log`. For production, configure your mail settings in the `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
MAIL_ADMIN_ADDRESS=admin@example.com
```

## Project Structure

```
app/
├── Jobs/
│   ├── LowStockNotification.php    # Job for low stock alerts
│   └── SendDailySalesReport.php    # Job for daily sales report
├── Livewire/
│   ├── CartIcon.php                # Cart icon with count
│   ├── Checkout.php                # Checkout page
│   ├── OrderHistory.php            # Order history page
│   ├── ProductList.php             # Product listing
│   └── ShoppingCart.php            # Shopping cart page
├── Mail/
│   ├── DailySalesReport.php        # Daily report email
│   └── LowStockAlert.php           # Low stock alert email
└── Models/
    ├── Cart.php
    ├── CartItem.php
    ├── Order.php
    ├── OrderItem.php
    ├── Product.php
    └── User.php
```

## Testing the Features

1. **Browse Products:** Navigate to `/products` to see all available products
2. **Add to Cart:** Click "Add to Cart" on any product
3. **View Cart:** Click the cart icon in the navigation
4. **Update Quantities:** Use the +/- buttons in the cart
5. **Checkout:** Click "Proceed to Checkout" and place your order
6. **View Orders:** Navigate to `/orders` to see order history

## Low Stock Notification

When a product's stock falls to 5 or below, a notification job is dispatched to alert the admin. The email contains:
- Product name and ID
- Current stock quantity
- Price

## Daily Sales Report

A scheduled job runs every day at 6 PM to send a summary of:
- Total revenue for the day
- Number of orders placed
- Products sold with quantities and revenue

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

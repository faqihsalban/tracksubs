# TrackSubs - Subscription Tracker

A comprehensive Laravel-based subscription management application that helps users track, manage, and estimate the cost of their subscriptions across multiple vendors.

## Features

### 📊 Dashboard
- **Real-time Overview**: See all active subscriptions at a glance
- **Cost Tracking**: Monitor total monthly and yearly subscription costs
- **Annual Cost Estimate**: Get an accurate projection of your total annual subscription expenses
- **Upcoming Renewals**: View subscriptions expiring within the next 30 days
- **Vendor Analysis**: Breakdown of spending by vendor with visual charts

### 💰 Subscription Management
- **Add/Edit/Delete Subscriptions**: Full CRUD operations for managing subscriptions
- **Multiple Billing Periods**: Support for one-time, monthly, and yearly subscriptions
- **Flexible Dates**: Set custom start dates, end dates, and renewal schedules
- **Currency Support**: Track subscriptions in USD or IDR
- **Auto-calculate Annual Costs**: Automatic calculation based on billing period

### 🏢 Vendor Management
- **Vendor Profiles**: Create and manage subscription vendors/services
- **Website Links**: Store vendor website URLs for quick access
- **Subscription Tracking**: See all subscriptions associated with each vendor
- **Vendor Analytics**: Track total spending per vendor

### 🔔 Reminders
- **Renewal Notifications**: Set reminders before subscription renewals
- **Configurable Days**: Choose how many days before renewal to be notified
- **Automatic Tracking**: System tracks notification delivery

### 💵 Currency Converter
- **USD ↔ IDR Conversion**: Convert between US Dollars and Indonesian Rupiah
- **Public API Integration**: Uses public exchange rates for accurate conversions
- **Automatic Caching**: Currency rates are cached for performance
- **Consistent Calculations**: All annual estimates use consistent base currency

### 👤 User Management
- **User Accounts**: Create accounts with email and password
- **Data Isolation**: Each user sees only their own subscriptions
- **Secure Authentication**: Laravel Sanctum authentication system

## Technology Stack

- **Framework**: Laravel 13.0
- **Database**: SQLite (can be changed to MySQL/PostgreSQL)
- **Frontend**: Blade Templates with Tailwind CSS
- **Authentication**: Laravel Sanctum
- **API**: RESTful API ready with Laravel Sanctum tokens
- **PHP**: 8.3+

## Installation & Setup

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js & npm
- SQLite (or another database)

### Quick Start

1. **Clone & Install Dependencies**
```bash
cd /Users/faqihsalban/Project/tracksubs
composer install
npm install
```

2. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Setup**
```bash
php artisan migrate --seed
```

This will:
- Create all necessary database tables
- Seed initial currency rates (USD/IDR)
- Seed 8 popular vendors (Netflix, Spotify, Adobe, GitHub, AWS, Figma, Notion, Microsoft 365)
- Create a test user: `test@example.com` with password `password`

4. **Start Development Server**
```bash
npm run dev          # In one terminal for Vite
php artisan serve    # In another terminal for Laravel
```

The app will be available at `http://localhost:8000`

## Usage Guide

### 1. **Login**
- Visit `http://localhost:8000/login`
- Use test credentials:
  - Email: `test@example.com`
  - Password: `password`
- Or register a new account

### 2. **View Dashboard**
- After login, you'll see the dashboard with:
  - Active subscription count
  - Monthly & yearly costs
  - Estimated annual cost
  - Upcoming renewals
  - Vendor spending breakdown

### 3. **Add a Subscription**
- Click "Add Subscription" button
- Select a vendor (or create a new one first)
- Fill in subscription details:
  - Name
  - Amount
  - Currency (USD/IDR)
  - Billing period (monthly, yearly, one-time)
  - Start date
  - Optional: End date, reminder days
- Submit to add to dashboard

### 4. **Manage Vendors**
- Go to "Vendors" section
- View all vendors with subscription counts
- Create new vendors with name, website, and description
- Edit or delete vendors
- View all subscriptions for a vendor

### 5. **Set Reminders**
- View any subscription details
- Set reminder notifications (e.g., 7 days before renewal)
- System tracks when reminders are sent

### 6. **Currency Conversion**
- All subscriptions automatically convert to USD for annual estimates
- Conversions use live exchange rates from public API
- Rates are cached for performance

## Database Schema

### Users Table
- id, name, email, password, email_verified_at, remember_token, created_at, updated_at

### Vendors Table
- id, name, description, website, created_at, updated_at

### Subscriptions Table
- id, user_id, vendor_id, name, description, amount, currency
- billing_period (one-time, monthly, yearly)
- start_date, end_date, next_billing_date
- is_active, created_at, updated_at

### Subscription Reminders Table
- id, subscription_id, days_before, is_notified, notified_at
- created_at, updated_at

### Currency Rates Table
- id, from_currency, to_currency, rate, last_updated
- created_at, updated_at

## API Routes

All API routes are protected with Sanctum authentication. Available at `/api/`:

- `GET /subscriptions` - List user's subscriptions
- `POST /subscriptions` - Create new subscription
- `GET /subscriptions/{id}` - Get subscription details
- `PUT /subscriptions/{id}` - Update subscription
- `DELETE /subscriptions/{id}` - Delete subscription
- `GET /vendors` - List vendors
- `POST /vendors` - Create vendor
- `GET /vendors/{id}` - Get vendor details
- `PUT /vendors/{id}` - Update vendor
- `DELETE /vendors/{id}` - Delete vendor

## File Structure

```
tracksubs/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php
│   │       ├── SubscriptionController.php
│   │       ├── VendorController.php
│   │       └── SubscriptionReminderController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Subscription.php
│   │   ├── Vendor.php
│   │   ├── SubscriptionReminder.php
│   │   └── CurrencyRate.php
│   └── Services/
│       └── CurrencyConverter.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── VendorSeeder.php
│       └── CurrencyRateSeeder.php
├── resources/
│   ├── views/
│   │   ├── layout.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── subscriptions/
│   │   ├── vendors/
│   │   └── auth/
│   └── js/
│       └── app.js
├── routes/
│   ├── web.php
│   ├── api.php
│   └── auth.php
└── composer.json
```

## Key Classes & Methods

### CurrencyConverter Service
```php
CurrencyConverter::updateRates()          // Fetch latest exchange rates
CurrencyConverter::convert($amount, $from, $to)  // Convert currency
CurrencyConverter::format($amount, $currency)    // Format currency display
```

### Subscription Model
```php
$subscription->getAnnualCost()      // Calculate yearly cost
$subscription->getDaysUntilBilling()  // Days until next renewal
```

## Configuration

### Add More Currencies
Edit `database/seeders/CurrencyRateSeeder.php` to add more currency pairs:

```php
CurrencyRate::create([
    'from_currency' => 'USD',
    'to_currency' => 'EUR',
    'rate' => 0.92,
    'last_updated' => now(),
]);
```

### Update Exchange Rates
```bash
# Manually update currency rates
php artisan tinker
> App\Services\CurrencyConverter::updateRates()
```

## Troubleshooting

### Database Issues
```bash
# Reset database (warning: deletes all data)
php artisan migrate:refresh --seed

# Check migrations status
php artisan migrate:status
```

### Cache Issues
```bash
php artisan cache:clear
php artisan config:cache
```

### View Errors
```bash
php artisan view:clear
```

## Security Notes

- All subscription data is user-specific and protected by authentication
- Passwords are hashed using bcrypt
- CSRF protection enabled on all forms
- SQL injection protection via Eloquent ORM
- XSS protection via Blade escaping

## Future Enhancements

- Email reminders for upcoming renewals
- Bulk import of subscriptions via CSV
- Subscription sharing with family members
- Analytics and spending trends
- Mobile app
- Recurring subscription templates
- Subscription recommendations
- Invoice tracking and export

## Contributing

To contribute to this project:

1. Create a feature branch
2. Make your changes
3. Submit a pull request

## License

This project is open-source and available under the MIT license.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Check Laravel documentation

## Development Commands

```bash
# Start development server
npm run dev                  # Frontend hot reload
php artisan serve          # Backend server

# Run tests
php artisan test

# Generate production build
npm run build
```

## Notes

- All subscription amounts are stored as decimals (10,2) for accuracy
- Dates use ISO format (Y-m-d)
- Currency codes are 3-character ISO 4217 codes
- Billing periods are case-sensitive (lowercase)
- All times are stored in UTC

---

**Version**: 1.0.0  
**Last Updated**: April 2026

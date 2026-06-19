# 🎯 TrackSubs - Quick Start Guide

## What is TrackSubs?

A Laravel subscription tracker that helps you:
- ✅ Track all your subscriptions (Netflix, Spotify, etc.)
- ✅ Monitor monthly and annual costs
- ✅ Get reminders before renewals
- ✅ Convert between USD and IDR
- ✅ Estimate total annual spending

## 📦 Pre-built Features

### ✨ Dashboard
```
┌─────────────────────────────────────────┐
│  Active Subs: 5   Monthly: $47.50        │
│  Yearly: $50.00   Annual Cost: $620.00  │
├─────────────────────────────────────────┤
│  Upcoming Renewals (30 days)             │
│  • Netflix - $15.99 (5 days)             │
│  • AWS - $50.00 (12 days)                │
└─────────────────────────────────────────┘
```

### 💾 Database
- ✅ Users table with authentication
- ✅ Vendors table (pre-seeded with 8 popular services)
- ✅ Subscriptions table (links users & vendors)
- ✅ Reminders table (configurable notifications)
- ✅ Currency rates table (USD/IDR conversion)

### 🔐 Authentication
- ✅ User registration & login
- ✅ Password reset & email verification
- ✅ Sanctum API tokens (ready for mobile/API)
- ✅ Data isolation (users only see their subscriptions)

### 🌍 Currency Support
- ✅ USD and IDR currencies
- ✅ Live exchange rates from public API
- ✅ Automatic conversion for annual cost calculations
- ✅ Formatted display ($ for USD, Rp for IDR)

### 🛠️ Admin Features
- ✅ Create/edit/delete subscriptions
- ✅ Manage vendors
- ✅ Set renewal reminders
- ✅ View subscription analytics

## 🚀 Getting Started (3 steps)

### 1️⃣ Install & Setup
```bash
cd /Users/faqihsalban/Project/tracksubs

# Install dependencies
composer install
npm install

# Create environment file
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate --seed
```

### 2️⃣ Start Development
```bash
# Terminal 1: Frontend (Vite)
npm run dev

# Terminal 2: Backend (Laravel)
php artisan serve
```

### 3️⃣ Login
- Open: http://localhost:8000
- Email: `test@example.com`
- Password: `password`

## 📊 UI Features

### Navigation Bar
- ✅ App logo & name
- ✅ Dashboard, Subscriptions, Vendors links
- ✅ User profile dropdown
- ✅ Logout button

### Dashboard
- ✅ 4 stat cards (active, monthly, yearly, annual estimate)
- ✅ Upcoming renewals list
- ✅ Cost by vendor breakdown
- ✅ Quick action buttons

### Subscription Pages
- ✅ List view with pagination
- ✅ Create form (vendor, amount, currency, billing period, dates)
- ✅ Edit form
- ✅ Detail view with reminder management
- ✅ Delete confirmation

### Vendor Pages
- ✅ Vendor list with subscription count
- ✅ Create/edit forms
- ✅ Vendor profile page
- ✅ Associated subscriptions view

## 💾 Test Data (Pre-seeded)

### Vendors (8)
1. Netflix - https://netflix.com
2. Spotify - https://spotify.com
3. Microsoft 365 - https://microsoft.com/microsoft-365
4. Adobe Creative Cloud - https://adobe.com/creativecloud
5. GitHub Pro - https://github.com
6. AWS - https://aws.amazon.com
7. Figma - https://figma.com
8. Notion - https://notion.so

### Currency Rates
- 1 USD = 16,400 IDR
- 1 IDR = 0.000061 USD
- (Cached in database, updates available via API)

## 🔌 API Ready

All controllers support REST API with Laravel Sanctum:

```
GET    /api/subscriptions
POST   /api/subscriptions
GET    /api/subscriptions/{id}
PUT    /api/subscriptions/{id}
DELETE /api/subscriptions/{id}
```

## 🎨 UI Details

- **Theme**: Tailwind CSS (responsive, mobile-friendly)
- **Colors**: Blue accents, green for active, red for inactive
- **Layout**: Clean, minimal, fast
- **Responsive**: Works on mobile, tablet, desktop

## 📁 Key Files

```
app/
├── Models/
│   ├── Subscription.php (annual cost calculation)
│   ├── Vendor.php
│   ├── SubscriptionReminder.php
│   └── CurrencyRate.php (conversion logic)
├── Services/
│   └── CurrencyConverter.php (fetch rates, convert)
└── Http/Controllers/
    ├── DashboardController.php (metrics & stats)
    ├── SubscriptionController.php (CRUD)
    ├── VendorController.php (CRUD)
    └── SubscriptionReminderController.php

resources/views/
├── layout.blade.php (master template)
├── dashboard.blade.php
├── subscriptions/ (4 pages)
└── vendors/ (4 pages)
```

## 🆚 Comparison View

| Feature | Status | Notes |
|---------|--------|-------|
| User Management | ✅ | Complete with auth |
| Subscription CRUD | ✅ | Full create/read/update/delete |
| Vendor Management | ✅ | Pre-seeded with 8 popular services |
| Reminders | ✅ | Configurable days before renewal |
| Currency Converter | ✅ | USD ↔ IDR with live rates |
| Dashboard | ✅ | All key metrics & analytics |
| Responsive UI | ✅ | Mobile-friendly Tailwind design |
| API | ✅ | RESTful with Sanctum auth |
| Email Notifications | 🔄 | Ready to add (scheduled tasks) |
| Dark Mode | 🔄 | Can be added to Tailwind config |

## 🐛 Common Issues & Fixes

| Issue | Solution |
|-------|----------|
| `Routes [auth] not defined` | Make sure `require __DIR__.'/auth.php'` is in `routes/web.php` |
| `Column not found` | Run `php artisan migrate` |
| `Empty vendors list` | Run `php artisan db:seed` |
| CSS not loading | Run `npm run dev` in separate terminal |
| 500 error | Check `.env` DATABASE_URL, run `php artisan cache:clear` |

## 🚦 Next Steps

1. **Try it out**: Login and add your own subscriptions
2. **Customize**: Edit dashboard colors, add more vendors
3. **Extend**: Add email notifications, CSV export, sharing
4. **Deploy**: Ready for production on any Laravel host

## 📞 Support

- Check `SETUP_GUIDE.md` for detailed documentation
- Review controller comments for function descriptions
- Laravel docs: https://laravel.com/docs/13

---

**Status**: ✅ Production Ready  
**Version**: 1.0.0  
**Created**: April 2026

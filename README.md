# 🌍 TripGenius — AI Personalized Travel Planner

A production-ready Core PHP + MySQL travel planning app with AI-generated day-wise itineraries, user accounts, trip management, PDF export, and an admin panel.

## ✨ Features
- **AI itinerary engine** – uses OpenAI when an API key is set, falls back to a smart rule-based engine using your seeded city/place data.
- **Step-based planner wizard** with AJAX live generation.
- **User auth** (register, login, logout) with `password_hash` + prepared statements + CSRF tokens.
- **Trip management** – save, view, delete trips. Each trip has day-wise itineraries linked to places.
- **PDF / printable export** of any saved trip.
- **Google Maps directions** links for every place that has lat/lng.
- **Admin panel** – manage cities, places, view users & trips.
- **Modern Bootstrap 5 UI** – gradient hero, wizard, day-cards, chips, responsive.

## 🧱 Stack
Core PHP · MySQL (PDO) · Vanilla JS + AJAX · Bootstrap 5 · Bootstrap Icons

## 📁 Structure
```
tripgenius/
├── config/config.php          # DB + API keys + session bootstrap
├── includes/                  # auth, header, footer
├── lib/                       # ai.php (engine), trip.php (save/load)
├── api/                       # generate, save, delete, pdf endpoints
├── user/                      # register, login, logout, trips
├── admin/                     # dashboard, cities, places, users
├── assets/{css,js,img}
├── sql/tripgenius.sql         # schema + seed data
├── index.php                  # Landing page
├── planner.php                # Wizard
├── trip.php                   # Saved itinerary view
└── README.md
```

## 🚀 Setup (XAMPP, 5 minutes)

1. **Copy** the entire `tripgenius/` folder into `C:\xampp\htdocs\` (or `/Applications/XAMPP/htdocs/`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open <http://localhost/phpmyadmin> → click **Import** → choose `tripgenius/sql/tripgenius.sql` → Go.
4. Open <http://localhost/tripgenius/index.php> 🎉

### Default admin
- Email: `admin@tripgenius.local`
- Password: `admin123`
*(Change it after first login.)*

### Optional: enable real AI
Open `config/config.php` and set:
```php
define('OPENAI_API_KEY', 'sk-...');     // your OpenAI key
define('OPENAI_MODEL',   'gpt-4o-mini');
```
Without a key, the app uses the **rule-based engine** seeded with Goa, Jaipur, Manali, Kerala, Udaipur.

### Optional: Google Maps
The app already generates `https://www.google.com/maps/search/?api=1&query=lat,lng` links — no key needed for that. Set `GOOGLE_MAPS_KEY` in config only if you later embed maps.

## 🔐 Security highlights
- All queries use **PDO prepared statements**.
- Passwords hashed with `password_hash` (bcrypt).
- **CSRF tokens** on auth and admin forms.
- Session-based access control (`require_login`, `require_admin`).
- Output escaped via `e()` helper.

## 🧠 How the AI engine works
`lib/ai.php → generate_itinerary()`:
1. If `OPENAI_API_KEY` set → calls Chat Completions with a JSON-mode prompt that constrains output to `{best_time, tips, estimated_cost_inr, days[]}`.
2. Otherwise → loads places for the city, filters by **budget tier**, **boosts matches** to user interests (food, adventure, temples, nightlife, etc.), and assembles 4 places per day with INR estimates.

## 🎨 UI notes
- Blue → cyan gradient brand (`--tg-primary #1e6df0`, `--tg-accent #06b6d4`).
- Hero with floating search card.
- Wizard with progress bar, animated steps, chip multi-select.
- Day cards with day-badges, place rows with category icons & tags.

## 📄 PDF export
`api/pdf.php` renders a print-friendly HTML page that auto-opens the browser print dialog → "Save as PDF". No external library needed. Swap in `dompdf` if you want a real server-side PDF.

## 🛠 Troubleshooting
- **`SQLSTATE[HY000] [1045]`** → wrong DB user/pass in `config/config.php`.
- **Blank page** → enable `display_errors = On` in `php.ini` and check `error_log`.
- **404s for assets** → make sure the folder is named exactly `tripgenius` or update `BASE_URL` in `config/config.php`.

Built for Indian travellers, students and budget planners. Have fun! 🚆🏖️🏔️

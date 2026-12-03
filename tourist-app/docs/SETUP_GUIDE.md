# Step-by-Step Installation, Setup & Testing Guide

This guide provides step-by-step instructions to set up, run, and test the **Tourist Guide & Local Language Translator** application on XAMPP (Apache + MySQL/MariaDB) or via standalone PHP.

---

## System Requirements

- **Operating System**: Windows 10 / 11, Linux, or macOS.
- **Web Server**: Apache (via XAMPP) or PHP built-in CLI server (PHP 7.4+ or 8.0+).
- **Database Server**: MySQL 5.7+ or MariaDB 10.4+ (included with XAMPP).
- **Web Browser**: Google Chrome, Mozilla Firefox, Microsoft Edge, or Safari.

---

## Step 1: Starting Services in XAMPP

1. Open **XAMPP Control Panel** from your Start menu or `C:\xampp\xampp-control.exe`.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.
4. Verify that both Apache and MySQL show a green **Running** status.

---

## Step 2: Database Setup & Import (`tourist_db`)

### Option A: Automatic Database Setup (Recommended)
The application is equipped with an auto-installer inside `db.php`.
When you open the app in your browser or run `db.php`, it automatically:
- Creates database `tourist_db`.
- Creates tables `users`, `places`, `reviews`, `favorites`, and `trips`.
- Seeds 15 tourist destinations covering Tamil Nadu and all of India.

### Option B: Manual Import into phpMyAdmin
If you prefer importing the `.sql` schema manually:

1. Open your browser and navigate to `http://localhost/phpmyadmin`.
2. Click **New** on the left panel to create a new database.
3. Enter database name: `tourist_db` (Collation: `utf8mb4_unicode_ci`) and click **Create**.
4. Select `tourist_db` from the left menu.
5. Click on the **Import** tab in the top navigation bar.
6. Click **Choose File** and select `db.sql` from your project folder:
   `c:\Users\PRIYANKA.K\OneDrive\Documents\tourist-guide-translator-app-1\tourist-app\db.sql`
7. Click **Import** at the bottom of the page. You will see a success message.

---

## Step 3: Database Connection Configuration

Open `db.php` in your code editor and verify database settings:

```php
$host = 'localhost';
$user = 'root';
$pass = '';  // Default XAMPP root password is empty
$dbname = 'tourist_db';
```

---

## Step 4: Launching the Application

### Method A: Running via XAMPP Web Directory
Copy or move the `tourist-app` folder into `C:\xampp\htdocs\tourist-app`.
Open your browser and navigate to:

```
http://localhost/tourist-app/index.php
```

### Method B: Running via PHP Built-in Server
Open PowerShell or Command Prompt inside the project directory:

```powershell
cd "c:\Users\PRIYANKA.K\OneDrive\Documents\tourist-guide-translator-app-1\tourist-app"
C:\xampp\php\php.exe -S localhost:8000
```

Open your browser and navigate to:

```
http://localhost:8000/index.php
```

---

## Step 5: Step-by-Step Module Testing Checklist

Follow this checklist to verify every feature of the application:

### 1. Welcome & Entry Flow
- [ ] Visit `Splash Screen.html` or `splash.php`.
- [ ] Click **Get Started** button → Navigates to `login.html` / `login.php`.

### 2. User Registration Module
- [ ] On `register.html` / `register.php`, enter:
  - **Full Name**: `Priyanka K`
  - **Email**: `priyanka@example.com`
  - **Phone**: `9876543210`
  - **Password**: `Secret123`
  - **Confirm Password**: `Secret123`
- [ ] Click the eye icon next to password fields to toggle visibility.
- [ ] Check the Terms & Conditions box and click **Register**.
- [ ] Verify success message and redirection to `login.html`.

### 3. Login Authentication Module
- [ ] On `login.html` / `login.php`, enter `priyanka@example.com` and `Secret123`.
- [ ] Click **Login** → Navigates to `index.php`.
- [ ] Verify the top avatar displays initial **P** and greeting shows **Hello, Priyanka K! 👋**.
- [ ] Alternatively, click **Continue as Guest** to test guest mode.

### 4. Home Dashboard & Modular Navigation
- [ ] Verify popular destination cards display ratings and reviews from `tourist_db`.
- [ ] Click category pills (**Temples**, **Beaches**, **Hill Stations**) → Navigates to `category.php?cat=...`.
- [ ] Click quick action cards (**Nearby Attractions**, **Language Translator**, **AI Travel Assistant**, **Trip Planner**, **Emergency Contacts**, **Local Transport**) → Navigates to standalone pages.

### 5. Custom Live Translator Module
- [ ] Navigate to `translator.php`.
- [ ] Verify the text input box is completely clean without pre-filled text.
- [ ] Type custom text (e.g. `Where is the nearest restaurant?`).
- [ ] Select source language **English** and target language **Tamil**.
- [ ] Click **Translate Now 🌐** → Verify live translated text (`அருகிலுள்ள உணவகம் எங்கே?`).

### 6. Destination Details & Interactive Rating System
- [ ] Click on **Meenakshi Amman Temple** or any destination card → Navigates to `details.php?id=meenakshi`.
- [ ] Scroll to **User Reviews & Ratings**.
- [ ] Click on 5 stars (★ ★ ★ ★ ★), type a review comment, and click **Submit Review**.
- [ ] Verify that the star rating and total review count update instantly in real-time.
- [ ] Click the Heart icon (`♡`) → Toggles to filled heart (`♥`) and saves to `tourist_db.favorites`.

### 7. AI Assistant & Trip Planner Modules
- [ ] Navigate to `assistant.php` → Type `Ooty trip plan` → Verify instant bot reply.
- [ ] Navigate to `planner.php` → Enter `Ooty`, select `2 Days`, click **Generate Itinerary ✨** → Verify day tabs and timeline schedule.

### 8. Emergency Contacts & Local Transport Guides
- [ ] Navigate to `emergency.php` → Verify direct tap-to-call buttons for 112, 100, 108.
- [ ] Navigate to `transport.php` → Verify TNSTC, IRCTC, Cabs, and Nilgiri Toy Train guide details.

### 9. User Profile & Settings
- [ ] Navigate to `profile.php` → Verify user's Full Name, Email, and Initial display accurately.
- [ ] Toggle **Dark Mode** switch → Verify dark theme activates across the application.
- [ ] Click **Logout** → Session terminates and redirects back to `login.html`.

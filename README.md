
# Tourist Guide & Local Language Translator — Full-Stack Web Application

A full-stack tourist web application featuring modular multi-page navigation, custom live language translation, destination explorer, interactive star rating & review system, AI assistant, trip itinerary planner, and a MySQL backend (`tourist_db`).

---

## 🌟 Key Features

- **Custom UI Pages**: Custom designed Splash Screen, Login, and Register interfaces with password visibility toggles, form validations, and background artwork (`spla im.jpeg`, `log im.jpeg`, `reg im.jpeg`).
- **Dedicated Multi-Page Routing**: Separate standalone PHP pages for every link, feature, category, and destination (`index.php`, `explore.php`, `translator.php`, `assistant.php`, `planner.php`, `favorites.php`, `profile.php`, `settings.php`, `emergency.php`, `transport.php`, `category.php`, `details.php`).
- **Custom Live Text Translator**: Real-time custom text translation engine (`api/translate.php`) converting user-typed input into Tamil, Hindi, Spanish, French, Japanese, and more.
- **Interactive Rating & Review System**: Users can submit 1-5 star ratings and comments on any destination, automatically recalculating destination scores and updating the database in real time.
- **Rich Destinations Dataset**: 15+ curated destinations covering Tamil Nadu (Madurai, Mahabalipuram, Ooty, Thanjavur, Kanyakumari, Dhanushkodi, Kodaikanal) and All-India landmarks (Taj Mahal, Hawa Mahal, Varanasi Ghats, Golden Temple, Pangong Lake, Varkala, Athirapally).
- **Database & Session Management**: Built on MySQL (`tourist_db`) using PHP PDO, password hashing (`PASSWORD_BCRYPT`), session initialization, persistent favorites, and guest mode.
- **Helplines & Transport Guides**: Direct dial emergency contacts (112, 100, 108, 1800-111-363) and local public transit guides (TNSTC, IRCTC, Cabs, Toy Train).

---

## 📂 Project Directory Structure

```
tourist-app/
├── api/
│   ├── login.php         # User authentication API
│   ├── register.php      # User registration API
│   ├── session.php       # Active session query API
│   ├── logout.php        # Session destruction API
│   ├── places.php        # Destination query & filter API
│   ├── reviews.php       # User review & rating submission API
│   ├── favorites.php     # Favorites persistence API
│   └── translate.php     # Live custom text translation API
├── docs/
│   ├── ARCHITECTURE.md   # System design & ER database schema docs
│   └── SETUP_GUIDE.md    # Step-by-step XAMPP & testing guide
├── includes/
│   ├── header.php        # Shared HTML head, CSS & session header
│   └── sidebar.php       # Shared navigation sidebar
├── index.php             # Main Home Dashboard
├── explore.php           # Standalone Explore Destinations Page
├── translator.php        # Standalone Language Translator Page
├── assistant.php         # Standalone AI Travel Assistant Page
├── planner.php           # Standalone Trip Planner Page
├── favorites.php         # Standalone Saved Favorites Page
├── profile.php           # Standalone User Profile Page
├── settings.php          # Standalone Settings Page
├── emergency.php          # Standalone Emergency Contacts Page
├── transport.php          # Standalone Local Transport Guide Page
├── category.php           # Standalone Category View Page
├── details.php            # Standalone Destination Details & Reviews Page
├── Splash Screen.html    # Custom Splash Screen HTML
├── splash.php            # Splash Screen PHP wrapper
├── login.html            # Custom Login Page HTML
├── login.php             # Login Page PHP wrapper
├── register.html         # Custom Register Page HTML
├── register.php          # Register Page PHP wrapper
├── db.php                # PDO Database connection & auto-seeder
├── db.sql                # SQL database schema export for tourist_db
├── data.js               # Tourist places dataset & phrasebook
├── script.js             # Client-side interactivity & API handlers
└── style.css             # Unified CSS styles & Dark Mode themes
```

---

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3 (Flexbox/Grid, Dark Mode), Vanilla JavaScript (ES6+ AJAX Fetch API), FontAwesome 6 Icons.
- **Backend**: PHP 8.0 / 7.4 (PDO MySQL, Session Management, cURL API Integration).
- **Database**: MySQL 5.7+ / MariaDB 10.4+ (`tourist_db`).
- **Server**: Apache (via XAMPP) or PHP Built-in Server.

---

## ⚡ Quick Start Instructions

1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Launch via PHP Server inside `tourist-app` directory:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```
3. Open `http://localhost:8000/index.php` in your browser.
4. For detailed phpMyAdmin import and module testing steps, refer to [docs/SETUP_GUIDE.md](file:///c:/Users/PRIYANKA.K/OneDrive/Documents/tourist-guide-translator-app-1/tourist-app/docs/SETUP_GUIDE.md).

---

## 📚 Detailed Documentation Links

- **[System Architecture & Schema Design](file:///c:/Users/PRIYANKA.K/OneDrive/Documents/tourist-guide-translator-app-1/tourist-app/docs/ARCHITECTURE.md)**: Includes system module breakdown, Mermaid data flow diagrams, and `tourist_db` ER diagrams.
- **[Setup & Testing Guide](file:///c:/Users/PRIYANKA.K/OneDrive/Documents/tourist-guide-translator-app-1/tourist-app/docs/SETUP_GUIDE.md)**: Step-by-step checklist to test registration, login, custom translator, interactive rating system, and navigation.

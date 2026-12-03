# Database & Modular Backend Architecture

**System:** Tourist Guide & Local Language Translator Application  
**Architecture Pattern:** 3-Tier Layered Architecture with Modular REST/JSON Services & Client-Side Local Cache.

---

## 1. High-Level Architecture Diagram

```mermaid
graph TD
    %% Client Tier
    subgraph Client_Tier [Client Presentation Tier]
        WebBrowser["Browser (SPA Shell / Multipage HTML5)"]
        UI_JS["assets/js/script.js (App Controller)"]
        UI_Data["assets/js/data.js (Static Store / Fallbacks)"]
        LocalStorage["Browser LocalStorage Cache"]
    end

    %% Web & Application Tier
    subgraph Application_Tier [PHP Backend Modular API Tier]
        Router["PHP Application Router & Middleware"]
        
        subgraph Backend_APIs [Modular REST APIs]
            AuthAPI["backend/api/login.php & register.php"]
            PlacesAPI["backend/api/places.php"]
            FavAPI["backend/api/favorites.php"]
            AIChatAPI["backend/api/ai_chat.php"]
            PlannerAPI["backend/api/planner.php"]
            TransAPI["backend/api/translate.php"]
            ReviewAPI["backend/api/reviews.php"]
        end
        
        DBWrapper["backend/db.php (PDO Connection & Query Wrapper)"]
        SessionMgr["backend/api/session.php (Session Management)"]
    end

    %% Database Tier
    subgraph Database_Tier [Data Storage Tier]
        MySQL DB[("MySQL / MariaDB Server (tourist_db)")]
        
        subgraph Database_Tables [Relational Tables]
            T_Users["users (ID, Email, Password Hash)"]
            T_Places["places (ID, Name, Location, Img, Category)"]
            T_Reviews["reviews (ID, Place_ID, Rating, Comment)"]
            T_Favs["favorites (ID, User_ID, Place_ID)"]
            T_Routes["routes (ID, User_ID, Stops, Distance)"]
            T_Trips["trips (ID, User_ID, Destination, Budget)"]
        end
    end

    %% External Services Tier
    subgraph External_Services [Third-Party Integrations]
        GoogleMaps["Google Maps Embed API"]
        WebSpeech["Web Speech Synthesis & Recognition API"]
    end

    %% Component Connections
    WebBrowser --> UI_JS
    UI_JS <--> UI_Data
    UI_JS <--> LocalStorage
    UI_JS --> GoogleMaps
    UI_JS --> WebSpeech

    UI_JS <-->|HTTP POST / GET JSON| Router
    Router --> AuthAPI
    Router --> PlacesAPI
    Router --> FavAPI
    Router --> AIChatAPI
    Router --> PlannerAPI
    Router --> TransAPI
    Router --> ReviewAPI

    AuthAPI --> SessionMgr
    AuthAPI --> DBWrapper
    PlacesAPI --> DBWrapper
    FavAPI --> DBWrapper
    AIChatAPI --> DBWrapper
    PlannerAPI --> DBWrapper
    ReviewAPI --> DBWrapper

    DBWrapper <-->|PDO Prepared Statements / SQL| MySQL DB
    MySQL DB --- T_Users
    MySQL DB --- T_Places
    MySQL DB --- T_Reviews
    MySQL DB --- T_Favs
    MySQL DB --- T_Routes
    MySQL DB --- T_Trips
```

---

## 2. Component Layer Breakdown

### 2.1 Presentation & Application Client Tier
* **HTML5/CSS3 Single Page App & Standalone Views:** Features responsive glassmorphism design system (`assets/css/style.css`), handling screens for Home (`index.html`), Category Explorer (`category.php`), Destination Details (`details.php`), AI Travel Assistant (`assistant.php`), Favorites (`favorites.php`), Trip Planner (`planner.php`), and Translator (`translator.php`).
* **Client App Logic (`assets/js/script.js`):** Modular JavaScript handling DOM manipulation, AJAX HTTP requests (`fetch`), state management, fallback error handlers for destination images, dynamic tab switching for Favorites (Places vs. Routes), speech recognition, and map embeds.
* **Offline Data Store (`assets/js/data.js`):** Contains localized pre-rendered JSON models for 70+ authentic places, AI conversational patterns, translation dictionaries, and fallback route itineraries for seamless offline capabilities.

### 2.2 Modular PHP Backend API Tier
The backend follows a micro-controller architectural style, breaking endpoints into lightweight, single-responsibility PHP scripts inside `backend/api/`:
* **Auth Endpoints (`login.php`, `register.php`, `logout.php`, `google_auth.php`):** Handles credential verification, user registration, Google OAuth tokens, and password hashing (`PASSWORD_DEFAULT` / BCRYPT).
* **Places Controller (`places.php`):** Serves query-filtered place records based on categories (Temples, Beaches, Hill Stations), search terms, and unique place IDs.
* **Favorites & Routes API (`favorites.php`):** Endpoints to add, remove, and list user bookmarked places and saved travel route itineraries.
* **AI Travel Assistant API (`ai_chat.php` & `planner.php`):** Processes natural language travel queries, generates multi-day itineraries, and calculates route stops.
* **Translator API (`translate.php`):** Provides instant translation mappings and phonetic transcriptions across multiple languages (Tamil, Hindi, English, Malayalam, Telugu, French, Spanish).
* **Reviews Controller (`reviews.php`):** Manages user ratings and comment submissions for destinations.

### 2.3 Data Access Layer (`backend/db.php`)
* **Singleton PDO Wrapper:** Uses PHP Data Objects (PDO) for secure connection management to MySQL.
* **Prepared SQL Statements:** Enforces parameterized queries across all database read/write operations to completely eliminate SQL Injection risks.
* **Automatic Database Seeding:** Checks table existence upon initial connection and automatically seeds `tourist_db` with default places, sample reviews, and schemas if absent.

### 2.4 Data Storage Tier (`tourist_db`)
Relational MySQL database organized into normalized tables:
1. `users`: Stores user identity, contacts, and authentication hashes.
2. `places`: Catalog of tourist destinations with authentic image references, category indexes, ratings, and location metadata.
3. `reviews`: Foreign-key bound place reviews and star ratings.
4. `favorites`: Junction table linking user IDs with bookmarked place IDs.
5. `routes`: Stores user-customized travel itineraries, duration, distance, and waypoint JSON payload.
6. `trips`: User AI-generated trip parameters (days, budget, travel style).

---

## 3. Database Security & Performance Mechanisms

| Security Feature | Implementation Strategy |
| :--- | :--- |
| **SQL Injection Prevention** | 100% of SQL queries execute via PDO Prepared Statements with bound parameters (`$stmt->bindValue()`). |
| **Password Security** | Passwords stored strictly as cryptographic hashes generated by `password_hash($pass, PASSWORD_BCRYPT)`. |
| **XSS Prevention** | User input fields sanitized using `htmlspecialchars()` and `strip_tags()` before rendering or database insertion. |
| **Session Isolation** | Server-managed PHP Sessions with HTTPS cookie flags (`HttpOnly`, `SameSite=Strict`). |
| **Image Resilience** | Client-side `onerror` fallback triggers automatically swap broken URLs to reliable high-res unsplash fallback images. |
| **Cascading Deletes** | Database Foreign Keys utilize `ON DELETE CASCADE` to guarantee referential integrity when users or places are removed. |

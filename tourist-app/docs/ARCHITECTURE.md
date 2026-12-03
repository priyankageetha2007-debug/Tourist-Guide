# System Architecture & Technical Design Document

## 1. Executive Summary

The **Tourist Guide & Local Language Translator** application is a modular, full-stack web application designed to facilitate seamless travel, exploration, language translation, and interactive reviews for tourists across Tamil Nadu and all of India.

The application combines a multi-page PHP web architecture with a MySQL database (`tourist_db`), dynamic real-time AJAX APIs, responsive CSS design, and an interactive star rating & review system.

---

## 2. High-Level System Architecture

The application follows a 3-Tier Architecture pattern:

1. **Presentation Layer (Client-Side)**:
   - Standalone responsive HTML5/CSS3/JavaScript web pages.
   - Dynamic DOM manipulation, real-time search filtering, and AJAX fetch calls.
   - Custom design assets (`spla im.jpeg`, `log im.jpeg`, `reg im.jpeg`).

2. **Application & Business Logic Layer (PHP Backend)**:
   - Modular PHP routing scripts (`index.php`, `explore.php`, `translator.php`, `assistant.php`, `planner.php`, `favorites.php`, `profile.php`, `settings.php`, `emergency.php`, `transport.php`, `category.php`, `details.php`).
   - RESTful JSON API endpoints (`api/register.php`, `api/login.php`, `api/session.php`, `api/logout.php`, `api/places.php`, `api/reviews.php`, `api/favorites.php`, `api/translate.php`).
   - User authentication using `password_hash()` (`PASSWORD_BCRYPT`) and `password_verify()`.
   - PHP Session Management (`$_SESSION['user']`).

3. **Data Layer (MySQL / MariaDB)**:
   - Relational Database Management System (`tourist_db`).
   - Relational tables with foreign key constraints: `users`, `places`, `reviews`, `favorites`, `trips`.

---

## 3. System Data Flow Diagram

```mermaid
flowchart TD
    User([User / Browser])
    
    subgraph Frontend Pages
        Splash[Splash Screen]
        Auth[Login / Register]
        Home[Home Dashboard]
        Explore[Explore Destinations]
        Details[Destination Details]
        Trans[Language Translator]
        Chat[AI Assistant]
        Planner[Trip Planner]
    end

    subgraph PHP API Layer
        ApiAuth[api/login.php & api/register.php]
        ApiPlaces[api/places.php]
        ApiReviews[api/reviews.php]
        ApiFavs[api/favorites.php]
        ApiTrans[api/translate.php]
    end

    subgraph Database (tourist_db)
        UsersDB[(users)]
        PlacesDB[(places)]
        ReviewsDB[(reviews)]
        FavsDB[(favorites)]
    end

    subgraph External Services
        MyMemoryAPI[MyMemory Translation API]
    end

    User --> Splash
    Splash --> Auth
    Auth -->|POST Credentials| ApiAuth
    ApiAuth <-->|Verify / Insert| UsersDB
    ApiAuth -->|Start Session| Home

    Home --> Explore
    Home --> Details
    Home --> Trans

    Explore <-->|GET Places| ApiPlaces
    ApiPlaces <-->|Query| PlacesDB

    Details <-->|POST Review & Rating| ApiReviews
    ApiReviews <-->|Update Rating & Insert| ReviewsDB
    ApiReviews <-->|Recalculate Score| PlacesDB

    Details <-->|Toggle Bookmark| ApiFavs
    ApiFavs <-->|Insert / Delete| FavsDB

    Trans <-->|POST Custom Text| ApiTrans
    ApiTrans <-->|Live Query| MyMemoryAPI
```

---

## 4. Module Breakdown

### 4.1 Authentication & Session Module
- **Endpoints**: `login.php`, `register.php`, `api/login.php`, `api/register.php`, `api/session.php`, `api/logout.php`
- **Features**: Secure password hashing (`PASSWORD_BCRYPT`), unique email/phone checks, session persistence (`$_SESSION['user']`), and guest access fallback.

### 4.2 Destination & Category Exploration Module
- **Endpoints**: `explore.php`, `category.php`, `api/places.php`
- **Features**: Dynamic querying of destinations, category filtering (Temples, Beaches, Hill Stations, Historical, Waterfalls, Museums, Parks, Wildlife), real-time search filtering on `keyup`.

### 4.3 Interactive Rating & Review Module
- **Endpoints**: `details.php`, `api/reviews.php`
- **Features**: Clickable 1-5 star score selection, user review comment posting, instant database insertion, automated recalculation of destination average rating & total review count, real-time UI refresh.

### 4.4 Custom Live Translation Engine
- **Endpoints**: `translator.php`, `api/translate.php`
- **Features**: Takes any custom text typed by the user, queries the MyMemory translation service, returns translated text in Tamil, Hindi, Spanish, French, Japanese, etc.

### 4.5 AI Travel Assistant & Trip Planner Module
- **Endpoints**: `assistant.php`, `planner.php`
- **Features**: Interactive chat assistant matching keyword triggers, customizable trip planner producing multi-day itinerary timelines.

### 4.6 Emergency & Transport Helplines Module
- **Endpoints**: `emergency.php`, `transport.php`
- **Features**: Quick access to national emergency services (112, 100, 108, 1800-111-363) with tap-to-call links and local public transport guides.

---

## 5. Database Schema Design (`tourist_db`)

### Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ FAVORITES : bookmarks
    USERS ||--o{ TRIPS : plans
    PLACES ||--o{ REVIEWS : receives
    PLACES ||--o{ FAVORITES : saved_in

    USERS {
        int id PK
        string fullname
        string email UK
        string phone
        string password
        timestamp created_at
    }

    PLACES {
        string id PK
        string name
        string location
        string category
        float rating
        int reviews
        string timing
        string fee
        string best
        text about
        string img
        text nearby
        timestamp created_at
    }

    REVIEWS {
        int id PK
        string place_id FK
        string user_name
        int rating
        text comment
        timestamp created_at
    }

    FAVORITES {
        int id PK
        int user_id FK
        string place_id FK
        timestamp created_at
    }

    TRIPS {
        int id PK
        int user_id FK
        string destination
        int days
        string budget
        string travel_type
        timestamp created_at
    }
```

### Table Definitions

#### `users` Table
| Column Name | Data Type | Constraints | Description |
|---|---|---|---|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY | Unique user identifier |
| `fullname` | VARCHAR(100) | NOT NULL | User's full name |
| `email` | VARCHAR(100) | NOT NULL, UNIQUE | User's email address |
| `phone` | VARCHAR(20) | NOT NULL | User's phone number |
| `password` | VARCHAR(255) | NOT NULL | Hashed password (`PASSWORD_BCRYPT`) |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Registration timestamp |

#### `places` Table
| Column Name | Data Type | Constraints | Description |
|---|---|---|---|
| `id` | VARCHAR(50) | PRIMARY KEY | Unique place slug |
| `name` | VARCHAR(150) | NOT NULL | Destination name |
| `location` | VARCHAR(150) | NOT NULL | City & State |
| `category` | VARCHAR(50) | NOT NULL | Category classification |
| `rating` | FLOAT | DEFAULT 4.5 | Calculated average star rating |
| `reviews` | INT | DEFAULT 0 | Total number of reviews submitted |
| `timing` | VARCHAR(100) | | Opening & closing hours |
| `fee` | VARCHAR(50) | | Ticket / entry fee |
| `best` | VARCHAR(50) | | Recommended visiting season |
| `about` | TEXT | | Comprehensive description |
| `img` | VARCHAR(255) | | Featured image URL |
| `nearby` | TEXT | | JSON array of nearby attractions |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Insertion timestamp |

#### `reviews` Table
| Column Name | Data Type | Constraints | Description |
|---|---|---|---|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY | Review ID |
| `place_id` | VARCHAR(50) | FOREIGN KEY → `places.id` | Target destination |
| `user_name` | VARCHAR(100) | NOT NULL | Name of reviewer |
| `rating` | INT | NOT NULL (1 to 5) | Star rating score |
| `comment` | TEXT | NOT NULL | Written review text |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Review timestamp |

#### `favorites` Table
| Column Name | Data Type | Constraints | Description |
|---|---|---|---|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY | Favorite ID |
| `user_id` | INT | FOREIGN KEY → `users.id` | User ID |
| `place_id` | VARCHAR(50) | FOREIGN KEY → `places.id` | Saved place ID |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Bookmark timestamp |

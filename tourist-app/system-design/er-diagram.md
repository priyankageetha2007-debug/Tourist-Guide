# Entity-Relationship (ER) Diagram

**System:** Tourist Guide & Local Language Translator Application  
**Database:** `tourist_db` (MySQL / MariaDB)

---

## 1. Overview
The `tourist_db` database handles persistent state for the Tourist Guide application. It manages user accounts, destination places, user reviews, bookmarks/favorites, saved travel routes, and trip planning itineraries.

---

## 2. Mermaid ER Diagram

```mermaid
erDiagram
    USERS ||--o{ FAVORITES : "saves"
    USERS ||--o{ TRIPS : "plans"
    USERS ||--o{ ROUTES : "creates"
    PLACES ||--o{ REVIEWS : "receives"
    PLACES ||--o{ FAVORITES : "bookmarked_in"
    USERS ||--o{ REVIEWS : "writes"

    USERS {
        int id PK "AUTO_INCREMENT"
        string fullname "VARCHAR(100)"
        string email UK "VARCHAR(100)"
        string phone "VARCHAR(20)"
        string password "VARCHAR(255)"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    PLACES {
        string id PK "VARCHAR(50) - e.g. madurai-meenakshi"
        string name "VARCHAR(150)"
        string location "VARCHAR(150)"
        string category "VARCHAR(50) - e.g. Temples, Beaches"
        float rating "FLOAT DEFAULT 4.5"
        int reviews "INT DEFAULT 10"
        string timing "VARCHAR(100)"
        string fee "VARCHAR(50)"
        string best "VARCHAR(50)"
        text about "TEXT"
        string img "VARCHAR(255) - Authentic URL"
        text nearby "TEXT - JSON or CS list"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    REVIEWS {
        int id PK "AUTO_INCREMENT"
        string place_id FK "VARCHAR(50)"
        string user_name "VARCHAR(100)"
        int rating "INT (1-5 stars)"
        text comment "TEXT"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    FAVORITES {
        int id PK "AUTO_INCREMENT"
        int user_id FK "INT"
        string place_id FK "VARCHAR(50)"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    ROUTES {
        int id PK "AUTO_INCREMENT"
        int user_id FK "INT"
        string title "VARCHAR(150)"
        string start_location "VARCHAR(100)"
        string destination "VARCHAR(100)"
        string duration "VARCHAR(50)"
        string distance "VARCHAR(50)"
        text stops_json "TEXT - JSON array of stops"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    TRIPS {
        int id PK "AUTO_INCREMENT"
        int user_id FK "INT"
        string destination "VARCHAR(100)"
        int days "INT"
        string budget "VARCHAR(50) - Low/Medium/Luxury"
        string travel_type "VARCHAR(50) - Solo/Family/Friends"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }
```

---

## 3. Data Dictionary & Table Specifications

### 3.1 `users` Table
Stores registered tourist accounts and authentication credentials.
* **`id`** (`INT`, PK, Auto Increment): Unique user identifier.
* **`fullname`** (`VARCHAR(100)`): Full legal or display name of the user.
* **`email`** (`VARCHAR(100)`, Unique Index): Unique email address used for login.
* **`phone`** (`VARCHAR(20)`): Contact phone number.
* **`password`** (`VARCHAR(255)`): Password hash generated via `password_hash()`.
* **`created_at`** (`TIMESTAMP`): Account registration timestamp.

### 3.2 `places` Table
Master catalog of tourist destinations, heritage sites, temples, beaches, and hill stations.
* **`id`** (`VARCHAR(50)`, PK): Unique slug string (e.g., `madurai-meenakshi`, `ooty-lake`).
* **`name`** (`VARCHAR(150)`): Official name of the tourist destination.
* **`location`** (`VARCHAR(150)`): City, state, or region (e.g., `Madurai, Tamil Nadu`).
* **`category`** (`VARCHAR(50)`): Destination category (`Temples`, `Beaches`, `Hill Stations`, `Heritage`, `Nature`).
* **`rating`** (`FLOAT`): Average user rating score (1.0 to 5.0).
* **`reviews`** (`INT`): Total review counter.
* **`timing`** (`VARCHAR(100)`): Visiting hours and open days.
* **`fee`** (`VARCHAR(50)`): Entry fee details (e.g., `Free`, `₹20 per person`).
* **`best`** (`VARCHAR(50)`): Best season to visit (e.g., `Oct - Mar`).
* **`about`** (`TEXT`): Detailed history, cultural significance, and tourist guide text.
* **`img`** (`VARCHAR(255)`): Verified high-resolution authentic image URL.
* **`nearby`** (`TEXT`): Nearby attractions list or JSON string.

### 3.3 `reviews` Table
User ratings and feedback for specific places.
* **`id`** (`INT`, PK, Auto Increment): Unique review ID.
* **`place_id`** (`VARCHAR(50)`, FK -> `places.id` ON DELETE CASCADE): Destination being reviewed.
* **`user_name`** (`VARCHAR(100)`): Display name of reviewer.
* **`rating`** (`INT`): Star rating (1 to 5).
* **`comment`** (`TEXT`): Review commentary text.
* **`created_at`** (`TIMESTAMP`): Review posting date and time.

### 3.4 `favorites` Table
User bookmarked destinations for quick offline or web access.
* **`id`** (`INT`, PK, Auto Increment): Unique favorite record ID.
* **`user_id`** (`INT`, FK -> `users.id` ON DELETE CASCADE): User bookmark owner.
* **`place_id`** (`VARCHAR(50)`, FK -> `places.id` ON DELETE CASCADE): Bookmarked place.
* **`created_at`** (`TIMESTAMP`): Bookmark creation timestamp.

### 3.5 `routes` Table
Saved travel itineraries and multi-stop scenic routes.
* **`id`** (`INT`, PK, Auto Increment): Route record ID.
* **`user_id`** (`INT`, FK -> `users.id` ON DELETE CASCADE): Route owner.
* **`title`** (`VARCHAR(150)`): Title of the route itinerary (e.g., `Temple Tour Heritage Drive`).
* **`start_location`** (`VARCHAR(100)`): Route starting location.
* **`destination`** (`VARCHAR(100)`): End destination.
* **`duration`** (`VARCHAR(50)`): Estimated travel time.
* **`distance`** (`VARCHAR(50)`): Total distance in km.
* **`stops_json`** (`TEXT`): JSON encoded array of route waypoints/stops.
* **`created_at`** (`TIMESTAMP`): Creation timestamp.

### 3.6 `trips` Table
Custom AI-generated or user-planned trip itineraries.
* **`id`** (`INT`, PK, Auto Increment): Trip ID.
* **`user_id`** (`INT`, FK -> `users.id` ON DELETE CASCADE): User owner.
* **`destination`** (`VARCHAR(100)`): Target city/region.
* **`days`** (`INT`): Number of travel days.
* **`budget`** (`VARCHAR(50)`): Target budget range (`Economy`, `Moderate`, `Luxury`).
* **`travel_type`** (`VARCHAR(50)`): Style of travel (`Solo`, `Couple`, `Family`, `Friends`).
* **`created_at`** (`TIMESTAMP`): Trip creation date.

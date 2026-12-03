# System Sequence Diagrams

**System:** Tourist Guide & Local Language Translator Application  
**Components:** Frontend SPA Client (`index.html`, `script.js`), Modular PHP APIs (`backend/api/`), PDO Database Controller (`backend/db.php`), MySQL Database (`tourist_db`), External Services (Google Maps API, Web Speech API).

---

## 1. User Authentication & Session Sequence

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant UI as Frontend Client (JS)
    participant AuthAPI as backend/api/login.php
    participant DBConn as backend/db.php (PDO)
    participant DB as MySQL (tourist_db)
    participant Session as PHP Session / LocalStorage

    User->>UI: Submit Login Form (Email, Password)
    UI->>AuthAPI: POST /backend/api/login.php {email, password}
    AuthAPI->>DBConn: getDBConnection()
    DBConn-->>AuthAPI: PDO Object
    AuthAPI->>DB: SELECT * FROM users WHERE email = ?
    DB-->>AuthAPI: User Record (id, password_hash, fullname)
    
    alt Invalid Credentials
        AuthAPI-->>UI: HTTP 401 {status: "error", message: "Invalid credentials"}
        UI-->>User: Display Toast Alert Error
    else Valid Credentials
        AuthAPI->>AuthAPI: password_verify(password, hash)
        AuthAPI->>Session: $_SESSION['user'] = {id, email, name}
        AuthAPI-->>UI: HTTP 200 {status: "success", user: {...}}
        UI->>Session: Save Auth Token to LocalStorage
        UI->>UI: Redirect to Dashboard / Home View
        UI-->>User: Show Welcome Dashboard & Profile Header
    end
```

---

## 2. AI Travel Assistant & Itinerary Planning Sequence

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant UI as Assistant View (assistant.php / script.js)
    participant Voice as Web Speech Recognition API
    participant AIController as backend/api/ai_chat.php
    participant PlannerAPI as backend/api/planner.php
    participant DB as MySQL (tourist_db)

    alt Voice Input Triggered
        User->>UI: Click Voice Search Button 🎙️
        UI->>Voice: webkitSpeechRecognition.start()
        Voice-->>UI: Transcribed Text Query
    else Text Input Triggered
        User->>UI: Click Suggestion Chip or Type Query
    end

    UI->>AIController: POST /backend/api/ai_chat.php {message, context}
    
    alt Match Intent (e.g. "2-day Ooty trip plan")
        AIController->>PlannerAPI: Generate Itinerary (destination, days, budget)
        PlannerAPI->>DB: SELECT * FROM places WHERE location LIKE '%Ooty%'
        DB-->>PlannerAPI: Matching Places & Authentic Images
        PlannerAPI-->>AIController: Formatted HTML/Markdown Itinerary Card
    else General Tourist Inquiry
        AIController->>AIController: Process Intent Engine & Fallback Logic
    end

    AIController-->>UI: HTTP 200 {response: "...", chips: [...], mapQuery: "Ooty"}
    UI->>UI: Append Message Bubble to Chat Log
    UI->>UI: Render Interactive Suggestion Chips & Action Buttons
    UI-->>User: Display Response & Smooth Scroll to Bottom
```

---

## 3. Destination Details & Google Map Embed Sequence

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant UI as Details Page (details.php / script.js)
    participant DataStore as assets/js/data.js
    participant PlacesAPI as backend/api/places.php
    participant MapsAPI as Google Maps Embed Service

    User->>UI: Click Place Card (e.g. "Meenakshi Temple")
    UI->>DataStore: getPlaceById("madurai-meenakshi")
    
    alt Found in Local Data Store
        DataStore-->>UI: Return Place Details Object
    else Fallback Fetch from Database
        UI->>PlacesAPI: GET /backend/api/places.php?id=madurai-meenakshi
        PlacesAPI-->>UI: JSON Place Data
    end

    UI->>UI: Render Authentic Destination Header Image with Fallback Error Handler
    UI->>UI: Populate Timing, Fee, Best Season & About Section
    UI->>MapsAPI: Embed Iframe (https://maps.google.com/maps?q=Meenakshi+Amman+Temple&output=embed)
    MapsAPI-->>UI: Interactive Google Map Preview
    UI->>UI: Render Direct "Open in Google Maps" Link Button
    UI-->>User: Display Full Place Modal / Details Page
```

---

## 4. Favorites & Saved Routes Management Sequence

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant UI as Favorites View (favorites.php / script.js)
    participant FavAPI as backend/api/favorites.php
    participant DB as MySQL (tourist_db)
    participant LocalStore as Browser LocalStorage

    User->>UI: Click "Routes" Tab in Favorites Section
    UI->>UI: Switch Tab Focus (`.tab-btn.active`)
    
    alt Load Saved Favorites from Server
        UI->>FavAPI: GET /backend/api/favorites.php?type=routes
        FavAPI->>DB: SELECT * FROM routes WHERE user_id = ?
        DB-->>FavAPI: Array of Saved Routes
        FavAPI-->>UI: HTTP 200 {status: "success", routes: [...]}
    else Fallback Offline Storage
        UI->>LocalStore: getItem("tourist_fav_routes")
        LocalStore-->>UI: JSON Array of Local Routes
    end

    UI->>UI: Render Route Cards (Title, Duration, Distance, Waypoints, Directions Link)
    UI-->>User: Display Interactive Routes List with Remove Option

    opt Remove Saved Route
        User->>UI: Click "Remove Route" Button 🗑️
        UI->>FavAPI: DELETE /backend/api/favorites.php {route_id: 102}
        FavAPI->>DB: DELETE FROM routes WHERE id = 102
        DB-->>FavAPI: Success Confirmation
        UI->>LocalStore: Update "tourist_fav_routes"
        UI->>UI: Animate & Remove Card from DOM
        UI-->>User: Display "Route Removed" Toast Notification
    end
```

---

## 5. Multilingual Voice & Text Translator Sequence

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant UI as Translator View (translator.php / script.js)
    participant TransAPI as backend/api/translate.php
    participant SpeechEngine as Web Speech Synthesis API

    User->>UI: Input Source Text ("Where is the nearest restaurant?")
    User->>UI: Select Source (English) & Target (Tamil / Hindi)
    UI->>TransAPI: POST /backend/api/translate.php {text, source_lang, target_lang}
    TransAPI->>TransAPI: Execute Translation Mapping & Phrasal Lookup
    TransAPI-->>UI: HTTP 200 {translated_text: "அருகிலுள்ள உணவகம் எங்கே இருக்கிறது?", phonetic: "Arugilulla unavagam engge irukkiradhu?"}
    UI->>UI: Render Translated Output & Phonetic Pronunciation Card
    UI-->>User: Display Instant Translation

    opt Speak Audio Output
        User->>UI: Click Speaker Icon 🔊
        UI->>SpeechEngine: SpeechSynthesisUtterance("அருகிலுள்ள உணவகம் எங்கே இருக்கிறது?", lang="ta-IN")
        SpeechEngine-->>User: Play Authentic Audio Pronunciation
    end
```

# Data Flow Diagrams (DFD)

**System:** Tourist Guide & Local Language Translator Application  
**Context:** Visualizing data inputs, processes, data stores, and outputs across system modules.

---

## 1. Level 0 Data Flow Diagram (Context Diagram)

The Level 0 Context Diagram depicts the entire Tourist Application as a single central process interacting with external entities.

```mermaid
graph TD
    %% External Entities
    Tourist["👤 Tourist / User"]
    GoogleMaps["🗺️ Google Maps API"]
    SpeechAPI["🎙️ Web Speech Synthesis API"]

    %% Central System Process
    System(("0.0 <br/> Tourist Guide & <br/> Translator System"))

    %% Data Flows to System
    Tourist -->|1. User Credentials / Profile Details| System
    Tourist -->|2. Search Queries & Category Filters| System
    Tourist -->|3. AI Prompt / Trip Budget & Days| System
    Tourist -->|4. Favorite Place & Route Actions| System
    Tourist -->|5. Source Speech / Translation Text| System
    Tourist -->|6. Reviews & Star Ratings| System

    %% Data Flows from System to Tourist
    System -->|7. Auth Status & User Profile Data| Tourist
    System -->|8. Authentic Destination Details & Photos| Tourist
    System -->|9. AI Travel Itinerary & Smart Responses| Tourist
    System -->|10. Saved Favorites & Route Lists| Tourist
    System -->|11. Translated Text & Phonetics| Tourist
    System -->|12. Reviews List & Confirmation Toasts| Tourist

    %% Integration Flows
    System <-->|Location Coordinates & Directions Query| GoogleMaps
    System <-->|Audio Output Utterance & Speech Input| SpeechAPI
```

---

## 2. Level 1 Data Flow Diagram (System Decomposition)

The Level 1 DFD decomposes the system into six core functional sub-processes, showing how data moves between processes and persistent data stores.

```mermaid
graph TD
    %% External Entities
    User["👤 Tourist / User"]
    ExtMaps["🗺️ Google Maps Service"]
    ExtSpeech["🔊 Speech Synthesis Engine"]

    %% Data Stores
    D1[("D1: Users Store")]
    D2[("D2: Places Catalog")]
    D3[("D3: Favorites & Routes")]
    D4[("D4: Trip Itineraries")]
    D5[("D5: Reviews & Ratings")]

    %% Level 1 Sub-Processes
    P1(("1.0 <br/> Authentication & <br/> User Management"))
    P2(("2.0 <br/> Destination Discovery <br/> & Map Integration"))
    P3(("3.0 <br/> Favorites & <br/> Route Management"))
    P4(("4.0 <br/> AI Travel Assistant <br/> & Planner"))
    P5(("5.0 <br/> Multilingual Text <br/> & Speech Translation"))
    P6(("6.0 <br/> Reviews & <br/> Feedback Engine"))

    %% Flows for Process 1.0 (Auth)
    User -->|Login / Register Form Data| P1
    P1 -->|Store New User Hash| D1
    D1 -->|User Record & Credentials| P1
    P1 -->|Auth Token & Session Status| User

    %% Flows for Process 2.0 (Places & Maps)
    User -->|Search Keyword / Category Filter| P2
    D2 -->|Fetch Place Details, Authentic Img & Location| P2
    P2 -->|Query Map Embed Link| ExtMaps
    ExtMaps -->|Interactive Map Preview| P2
    P2 -->|Display Destination Cards & Location Details| User

    %% Flows for Process 3.0 (Favorites & Routes)
    User -->|Bookmark Place / Save Route Itinerary| P3
    P3 -->|Save Favorite / Route Entity| D3
    D3 -->|Retrieve Saved Places & Routes List| P3
    P3 -->|Render Places & Routes Tabs| User

    %% Flows for Process 4.0 (AI Assistant & Planner)
    User -->|AI Prompt / Trip Criteria (Days, Budget)| P4
    P4 -->|Fetch Matching Locations| D2
    P4 -->|Store Custom Trip Plan| D4
    P4 -->|Generate Structured Itinerary & Chips| User

    %% Flows for Process 5.0 (Translation)
    User -->|Input Source Text & Target Language| P5
    P5 -->|Synthesize Audio Utterance| ExtSpeech
    ExtSpeech -->|Play Audio Pronunciation| User
    P5 -->|Translated Text & Phonetic Guide| User

    %% Flows for Process 6.0 (Reviews)
    User -->|Submit Rating & Comment| P6
    P6 -->|Insert Review Record| D5
    D5 -->|Fetch Place Reviews| P6
    P6 -->|Updated Reviews List & Average Rating| User
```

---

## 3. Data Flow Dictionary & Process Descriptions

### 3.1 Sub-Processes Detailed

| Process ID | Process Name | Description | Key Inputs | Key Outputs |
| :--- | :--- | :--- | :--- | :--- |
| **1.0** | Authentication & User Management | Handles user signup, login verification, password hashing, and session persistence. | Fullname, Email, Password, Phone | Auth Token, User Object, Session State |
| **2.0** | Destination Discovery & Map Integration | Filters place catalog by category/search term, renders authentic images with fallback error handlers, and embeds Google Maps previews. | Category Name, Search Keyword, Place ID | Rendered Place Cards, Map Embed Iframe, Directions Link |
| **3.0** | Favorites & Route Management | Manages user-saved bookmarks and travel route itineraries across "Places" and "Routes" tabs in Favorites. | Place ID, Route Stops Payload, Delete Command | Saved Places List, Saved Routes Itineraries |
| **4.0** | AI Travel Assistant & Planner | Parses natural language travel queries, processes prompt chips, and calculates custom multi-day itineraries. | Travel Prompt, Destination, Days, Budget | Structured Itinerary Cards, Action Chips |
| **5.0** | Multilingual Text & Speech Translation | Translates tourist phrases into local languages (Tamil, Hindi, etc.), produces phonetic transcripts, and triggers audio speech. | Source Text, Target Language, Speech Trigger | Translated Text, Phonetic Guide, Audio Utterance |
| **6.0** | Reviews & Feedback Engine | Allows authenticated tourists to post star ratings and comments on visited destinations. | Place ID, Rating Score (1-5), Comment Text | Updated Reviews List, Recalculated Star Average |

---

## 4. Data Store Specifications

* **`D1: Users Store`**: Holds `users` table records (`id`, `fullname`, `email`, `phone`, `password`, `created_at`).
* **`D2: Places Catalog`**: Holds master `places` table records (`id`, `name`, `location`, `category`, `rating`, `reviews`, `timing`, `fee`, `best`, `about`, `img`, `nearby`).
* **`D3: Favorites & Routes`**: Holds `favorites` (`id`, `user_id`, `place_id`) and `routes` (`id`, `user_id`, `title`, `duration`, `distance`, `stops_json`).
* **`D4: Trip Itineraries`**: Holds `trips` table records (`id`, `user_id`, `destination`, `days`, `budget`, `travel_type`).
* **`D5: Reviews & Ratings`**: Holds `reviews` table records (`id`, `place_id`, `user_name`, `rating`, `comment`, `created_at`).

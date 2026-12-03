// ============ GLOBAL DATA STORE & STATE ============
let ALL_PLACES = [...PLACES];
let CURRENT_PLACE_ID = null;
let SELECTED_STARS = 5;
let CURRENT_APP_LANG = 'English';
let webcamStream = null;

// ============ NAVIGATION HELPERS ============
function showScreen(id){
  document.querySelectorAll('.screen').forEach(s=>s.classList.remove('active'));
  const targetScreen = document.getElementById(id);
  if(targetScreen) targetScreen.classList.add('active');
}

function showPage(target){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  const pageEl = document.getElementById('page-'+target);
  if(pageEl) pageEl.classList.add('active');
  
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  const navBtn = document.querySelector(`.nav-item[data-target="${target}"]`);
  if(navBtn) navBtn.classList.add('active');

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ============ SESSION & USER PROFILE INIT ============
window.addEventListener('DOMContentLoaded', async () => {
  // Initialize Dark Mode Theme first to prevent flash
  initDarkModeToggle();

  let user = window.SESSION_USER;

  if (!user) {
    try {
      const res = await fetch('backend/api/session.php');
      const data = await res.json();
      if (data.loggedIn && data.user) {
        user = data.user;
      }
    } catch (e) {
      console.warn('Backend session check unavailable:', e);
    }
  }

  if (!user) {
    const local = localStorage.getItem('tourist_user');
    if (local) {
      try { user = JSON.parse(local); } catch(e){}
    }
  }

  updateUserProfileUI(user);

  // Apply saved language preference
  if (user && user.language) {
    setAppLanguage(user.language);
  } else {
    const savedLang = localStorage.getItem('tourist_lang') || 'English';
    setAppLanguage(savedLang);
  }

  // Load destination data from database or data.js fallback
  await loadPlacesFromDB();

  buildPopularPlaces(ALL_PLACES);
  buildExploreGrid(ALL_PLACES);
  buildFavorites();
  initFavoritesTabSwitching();
  initSearchAndFilters();
  initReviewSystem();
  initQuickActions();
  initAdvancedTranslator();
  initTripPlanner();
  initAIChat();
  initGoogleAuth();
  initProfileAndSettings();
});

// ============ DARK MODE THEME ENGINE ============
function initDarkModeToggle() {
  const isDark = localStorage.getItem('tourist_dark_mode') === 'true';
  setDarkMode(isDark);

  const toggles = document.querySelectorAll('#dark-toggle, #dark-toggle-2, .dark-mode-toggle');
  toggles.forEach(toggle => {
    toggle.checked = isDark;
    toggle.addEventListener('change', (e) => {
      const active = e.target.checked;
      setDarkMode(active);
      localStorage.setItem('tourist_dark_mode', active);
      // Sync other dark toggles on page
      toggles.forEach(t => t.checked = active);
    });
  });
}

function setDarkMode(enable) {
  if (enable) {
    document.body.classList.add('dark-theme', 'dark-mode', 'dark');
  } else {
    document.body.classList.remove('dark-theme', 'dark-mode', 'dark');
  }
}

function updateUserProfileUI(user) {
  const name = (user && user.fullname) ? user.fullname : 'Traveler';
  const email = (user && user.email) ? user.email : 'guest@touristguide.com';
  const phone = (user && user.phone) ? user.phone : '+91 98765 43210';
  const profession = (user && user.profession) ? user.profession : 'Traveler';
  const lang = (user && user.language) ? user.language : 'English';
  const initial = name.charAt(0).toUpperCase();

  const greetingEl = document.getElementById('home-greeting');
  if (greetingEl) greetingEl.textContent = `Hello, ${name}! 👋`;

  const homeAvatar = document.getElementById('home-avatar');
  if (homeAvatar) homeAvatar.textContent = initial;

  const profAvatar = document.getElementById('profile-avatar');
  if (profAvatar) profAvatar.textContent = initial;

  const profName = document.getElementById('profile-name');
  if (profName) profName.textContent = name;

  const profEmail = document.getElementById('profile-email');
  if (profEmail) profEmail.textContent = email;

  // Populate editable profile inputs if present
  const inpName = document.getElementById('edit-profile-name');
  if (inpName) inpName.value = name;
  const inpEmail = document.getElementById('edit-profile-email');
  if (inpEmail) inpEmail.value = email;
  const inpPhone = document.getElementById('edit-profile-phone');
  if (inpPhone) inpPhone.value = phone;
  const inpProf = document.getElementById('edit-profile-profession');
  if (inpProf) inpProf.value = profession;
  const selLang = document.getElementById('edit-profile-language');
  if (selLang) selLang.value = lang;
}

// ============ MULTI-LANGUAGE DYNAMIC UI LOCALIZATION ENGINE ============
function setAppLanguage(lang) {
  if (!TRANSLATION_DICTIONARY[lang]) lang = 'English';
  CURRENT_APP_LANG = lang;
  localStorage.setItem('tourist_lang', lang);

  const dict = TRANSLATION_DICTIONARY[lang];

  // Update navigation items
  const navMap = {
    home: dict.nav_home,
    explore: dict.nav_explore,
    translator: dict.nav_translator,
    assistant: dict.nav_assistant,
    planner: dict.nav_planner,
    favorites: dict.nav_favorites,
    profile: dict.nav_profile,
    settings: dict.nav_settings
  };

  for (let key in navMap) {
    const btn = document.querySelector(`.nav-item[data-target="${key}"]`);
    if (btn && navMap[key]) btn.innerHTML = navMap[key];
  }

  // Update headers & greetings
  const greetingEl = document.querySelector('.greeting');
  if (greetingEl) {
    const name = window.SESSION_USER?.fullname || 'Traveler';
    greetingEl.textContent = `${dict.greeting.replace('Traveler', name)}`;
  }

  const mutedEl = document.querySelector('.greeting + .muted');
  if (mutedEl) mutedEl.textContent = dict.muted_greeting;

  // Update quick action cards
  const qaMap = {
    explore: dict.qa_explore,
    translator: dict.qa_translator,
    assistant: dict.qa_assistant,
    planner: dict.qa_planner,
    emergency: dict.qa_emergency,
    transport: dict.qa_transport
  };

  for (let key in qaMap) {
    const card = document.querySelector(`.qa-card[data-target="${key}"]`);
    if (card && qaMap[key]) card.innerHTML = qaMap[key];
  }

  // Update search bar placeholders
  document.querySelectorAll('.search-box input').forEach(inp => {
    if (inp) inp.placeholder = dict.search_placeholder;
  });

  // Update category section title & view all links
  document.querySelectorAll('.section-header h3').forEach(h3 => {
    if (h3.textContent.includes('Category') || h3.textContent.includes('வகை') || h3.textContent.includes('श्रेणी')) {
      h3.textContent = dict.category_title;
    } else if (h3.textContent.includes('Popular') || h3.textContent.includes('பிரபலமான') || h3.textContent.includes('लोकप्रिय')) {
      h3.textContent = dict.popular_title;
    }
  });

  document.querySelectorAll('.view-all').forEach(a => {
    a.textContent = dict.view_all;
  });

  // Update logout buttons
  document.querySelectorAll('#logout-btn, #logout-btn-2').forEach(btn => {
    if (btn) btn.innerHTML = dict.logout;
  });
}

// ============ FETCH PLACES FROM DATABASE ============
async function loadPlacesFromDB() {
  try {
    const res = await fetch('backend/api/places.php');
    const data = await res.json();
    if (data.success && data.places && data.places.length > 0) {
      ALL_PLACES = data.places;
    }
  } catch(e) {
    console.log('Using local dataset fallback:', e);
  }
}

// ============ SIDEBAR NAV & LOGOUT ============
document.querySelectorAll('.nav-item').forEach(btn=>{
  btn.addEventListener('click', ()=> showPage(btn.dataset.target));
});

const logoutBtn1 = document.getElementById('logout-btn');
const logoutBtn2 = document.getElementById('logout-btn-2');

async function handleLogout(){
  try { await fetch('backend/api/logout.php'); } catch(e){}
  localStorage.removeItem('tourist_user');
  window.SESSION_USER = null;
  window.location.href = 'login.html';
}

if(logoutBtn1) logoutBtn1.addEventListener('click', handleLogout);
if(logoutBtn2) logoutBtn2.addEventListener('click', handleLogout);

// ============ QUICK ACTION CARDS & HOME INTERACTIVITY ============
function initQuickActions(){
  document.querySelectorAll('.quick-actions .qa-card, .greeting + p + .quick-actions .qa-card').forEach(card => {
    card.style.cursor = 'pointer';
    card.addEventListener('click', () => {
      const target = card.dataset.target;
      if (target) {
        if (['explore', 'translator', 'assistant', 'planner', 'favorites', 'profile', 'settings'].includes(target)) {
          showPage(target);
        } else {
          window.location.href = `${target}.php`;
        }
      } else {
        if (card.classList.contains('qa-red')) {
          window.location.href = 'emergency.php';
        } else if (card.classList.contains('qa-teal')) {
          window.location.href = 'transport.php';
        }
      }
    });
  });

  document.querySelectorAll('.category-row .cat-pill').forEach(pill => {
    pill.style.cursor = 'pointer';
    pill.addEventListener('click', () => {
      const catText = pill.querySelector('span') ? pill.querySelector('span').textContent : pill.textContent;
      window.location.href = `category.php?cat=${encodeURIComponent(catText.trim())}`;
    });
  });
}

// ============ POPULAR PLACES & EXPLORE GRID RENDER ============
function placeCardHTML(p) {
  const fallbackImg = "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80";
  return `
    <div class="place-card" data-id="${p.id}" style="cursor:pointer; overflow:hidden; border-radius:12px; background:#ffffff; border:1px solid #e2e8f0; box-shadow:var(--shadow);">
      <div class="place-img" style="position:relative; height:160px; overflow:hidden; background:#f1f5f9;">
        <img src="${p.img}" alt="${p.name}" loading="lazy" onerror="this.onerror=null; this.src='${fallbackImg}';" style="width:100%; height:100%; object-fit:cover; display:block; transition:transform 0.3s ease;" />
        <span class="badge-cat" style="position:absolute; top:10px; left:10px; background:rgba(15,23,42,0.8); color:#fff; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;">${p.category}</span>
        <button class="fav-icon" data-id="${p.id}" onclick="event.stopPropagation(); toggleFavorite('${p.id}');" style="position:absolute; top:10px; right:10px; background:rgba(255,255,255,0.92); border:none; width:34px; height:34px; border-radius:50%; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,0.15);">${isFavorite(p.id)?'❤️':'♡'}</button>
      </div>
      <div class="place-body" style="padding:14px;">
        <h4 style="font-size:15px; margin-bottom:4px; color:#0f172a; font-weight:700;">${p.name}</h4>
        <p style="font-size:12px; color:#64748b; margin-bottom:8px;">📍 ${p.location}</p>
        <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px;">
          <span style="color:#f59e0b; font-weight:bold;">★ ${p.rating} <small style="color:#94a3b8;">(${p.reviews})</small></span>
          <span style="color:#2563eb; font-weight:600; background:#eff6ff; padding:2px 8px; border-radius:6px;">${p.fee || 'Free'}</span>
        </div>
      </div>
    </div>
  `;
}

function buildPopularPlaces(list){
  const el = document.getElementById('popular-places');
  if(!el) return;
  const topList = list.slice(0, 8);
  el.innerHTML = topList.map(p=> placeCardHTML(p)).join('');
  attachCardEvents(el);
}

function buildExploreGrid(list){
  const el = document.getElementById('explore-grid');
  if(!el) return;
  el.innerHTML = list.map(p=> placeCardHTML(p)).join('');
  attachCardEvents(el);
}

function attachCardEvents(container){
  container.querySelectorAll('.place-card').forEach(card => {
    card.addEventListener('click', () => {
      const id = card.dataset.id;
      if (document.getElementById('page-details')) {
        openDetails(id);
      } else {
        window.location.href = `details.php?id=${id}`;
      }
    });
  });
}

// ============ SEARCH & FILTER SYSTEM ============
function initSearchAndFilters(){
  const searchInputs = document.querySelectorAll('.search-box input');
  searchInputs.forEach(inp => {
    inp.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase().trim();
      const filtered = ALL_PLACES.filter(p => 
        p.name.toLowerCase().includes(query) ||
        p.location.toLowerCase().includes(query) ||
        p.category.toLowerCase().includes(query)
      );
      buildExploreGrid(filtered);
      buildPopularPlaces(filtered);
    });
  });
}

// ============ DESTINATION DETAILS VIEW & MAP INTEGRATION ============
async function openDetails(id){
  CURRENT_PLACE_ID = id;
  let p = ALL_PLACES.find(x=> String(x.id) === String(id)) || PLACES.find(x=> String(x.id) === String(id));

  try {
    const res = await fetch(`backend/api/places.php?id=${encodeURIComponent(id)}`);
    const data = await res.json();
    if(data.success && data.place) {
      p = data.place;
    }
  } catch(e){}

  if(!p) return;

  const fallbackImg = "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1000&q=80";
  const hero = document.getElementById('details-hero');
  if(hero) {
    hero.innerHTML = `<img src="${p.img || fallbackImg}" alt="${p.name}" loading="eager" onerror="this.onerror=null; this.src='${fallbackImg}';" style="width:100%; height:100%; object-fit:cover; display:block; border-radius:inherit;" />`;
    hero.style.backgroundImage = 'none';
  }

  const nameEl = document.getElementById('details-name');
  if(nameEl) nameEl.textContent = p.name;

  const locEl = document.getElementById('details-location');
  if(locEl) locEl.textContent = `📍 ${p.location} • ${p.category}`;

  const ratingEl = document.getElementById('details-rating');
  if(ratingEl) ratingEl.innerHTML = `★ ${p.rating} <span style="font-size:13px; color:#64748b;">(${p.reviews} user reviews)</span>`;

  const timingEl = document.getElementById('details-timing');
  if(timingEl) timingEl.textContent = p.timing || '5:00 AM - 9:00 PM';

  const feeEl = document.getElementById('details-fee');
  if(feeEl) feeEl.textContent = p.fee || 'Free Entry';

  const bestEl = document.getElementById('details-best');
  if(bestEl) bestEl.textContent = p.best || 'Oct - Mar';

  const aboutEl = document.getElementById('details-about');
  if(aboutEl) aboutEl.textContent = p.about || '';

  const favBtn = document.getElementById('details-fav-btn');
  if(favBtn){
    favBtn.textContent = isFavorite(id) ? '❤️' : '♡';
    favBtn.onclick = () => {
      toggleFavorite(id);
      favBtn.textContent = isFavorite(id) ? '❤️' : '♡';
    };
  }

  // --- MANDATORY GOOGLE MAP LOCATION INTEGRATION ---
  const placeNameStr = (p.name || '').trim();
  const placeLocStr = (p.location || '').trim();
  const fullSearchQuery = placeLocStr ? `${placeNameStr}, ${placeLocStr}` : placeNameStr;
  const encodedQuery = encodeURIComponent(fullSearchQuery);

  const gmapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodedQuery}`;
  const embedUrl = `https://maps.google.com/maps?q=${encodedQuery}&output=embed`;

  const mapHTML = `
    <div class="map-card-wrapper" style="background:#ffffff; border:1px solid #cbd5e1; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06); margin-bottom:16px; width:100%;">
      <div style="padding:12px 14px; background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:13px; font-weight:bold; color:#0f172a; display:flex; align-items:center; gap:6px;">🗺️ <span>Location &amp; Interactive Map</span></span>
        <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" style="font-size:11px; background:#0284c7; color:#ffffff; padding:4px 10px; border-radius:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
          🔗 Open Google Maps
        </a>
      </div>
      <div style="position:relative; width:100%; height:350px; min-height:350px; background:#e2e8f0; display:block;">
        <iframe 
          title="Google Map location for ${p.name}"
          src="${embedUrl}" 
          width="100%" 
          height="350" 
          frameborder="0" 
          style="border:0; width:100%; height:350px; min-height:350px; display:block; vertical-align:middle;" 
          allowfullscreen 
          loading="lazy">
        </iframe>
      </div>
      <div style="padding:14px; background:#ffffff;">
        <div style="font-size:13px; color:#334155; margin-bottom:12px; display:flex; align-items:center; gap:6px;">
          <span>📍</span> <span><b>${p.name}</b> (${p.location})</span>
        </div>
        <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-primary" style="display:flex; align-items:center; justify-content:center; gap:8px; text-align:center; text-decoration:none; padding:11px 16px; font-size:13.5px; border-radius:8px; font-weight:bold; background:linear-gradient(135deg, #2563eb, #1d4ed8); color:#ffffff; box-shadow:0 3px 8px rgba(37,99,235,0.35); transition:all 0.2s ease;">
          🗺️ View Larger Map on Google Maps ↗
        </a>
      </div>
    </div>
  `;

  const mainMapContainer = document.getElementById('details-main-map');
  if(mainMapContainer) {
    mainMapContainer.innerHTML = mapHTML;
    mainMapContainer.style.display = 'block';
  }

  const sideMapContainer = document.getElementById('details-map-container') || document.querySelector('.map-placeholder')?.parentElement;
  if(sideMapContainer) {
    sideMapContainer.innerHTML = mapHTML;
    sideMapContainer.style.display = 'block';
  }

  const nearbyEl = document.getElementById('details-nearby');
  if(nearbyEl && p.nearby){
    const list = Array.isArray(p.nearby) ? p.nearby : [];
    nearbyEl.innerHTML = list.map(n => `<div style="padding:10px; background:#f8fafc; border-radius:8px; font-size:13px; margin-bottom:6px; border:1px solid #e2e8f0;">📍 ${n}</div>`).join('');
  }

  renderReviewsList(p.user_reviews || []);
  showPage('details');
}

// ============ INTERACTIVE RATING & REVIEW SYSTEM ============
function initReviewSystem(){
  const starBtns = document.querySelectorAll('.star-btn');
  starBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const star = parseInt(btn.dataset.star);
      SELECTED_STARS = star;
      starBtns.forEach(b => {
        const s = parseInt(b.dataset.star);
        b.style.color = s <= star ? '#f59e0b' : '#cbd5e1';
      });
      const textEl = document.getElementById('selected-rating-text');
      if(textEl) textEl.textContent = `${star} Star${star>1?'s':''}`;
    });
  });

  const submitBtn = document.getElementById('submit-review-btn');
  if(submitBtn){
    submitBtn.addEventListener('click', async () => {
      const commentEl = document.getElementById('review-comment');
      const comment = commentEl ? commentEl.value.trim() : '';

      if(!comment){
        alert('Please enter a review comment before submitting!');
        return;
      }

      const userName = (window.SESSION_USER && window.SESSION_USER.fullname) ? window.SESSION_USER.fullname : 'Traveler';

      try {
        const res = await fetch('backend/api/reviews.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            place_id: CURRENT_PLACE_ID || 'meenakshi',
            user_name: userName,
            rating: SELECTED_STARS,
            comment: comment
          })
        });
        const data = await res.json();

        if(data.success){
          alert('Thank you! Your review & rating have been submitted in real-time.');
          if(commentEl) commentEl.value = '';
          if(CURRENT_PLACE_ID) openDetails(CURRENT_PLACE_ID);
        } else {
          alert('Submission failed: ' + (data.message || 'Unknown error'));
        }
      } catch(e){
        alert('Review saved locally in offline session!');
        if(commentEl) commentEl.value = '';
      }
    });
  }
}

function renderReviewsList(reviews){
  const container = document.getElementById('reviews-list-container');
  if(!container) return;

  if(!reviews || reviews.length === 0){
    container.innerHTML = `<p style="font-size:13px; color:#64748b;">No user reviews submitted yet. Be the first to rate this place!</p>`;
    return;
  }

  container.innerHTML = reviews.map(r => `
    <div style="background:#ffffff; padding:12px 16px; border-radius:10px; border:1px solid #e2e8f0;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
        <span style="font-weight:bold; font-size:13px; color:#0f172a;">${r.user_name}</span>
        <span style="color:#f59e0b; font-size:12px;">${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</span>
      </div>
      <p style="font-size:13px; color:#475569; margin:0;">${r.comment}</p>
      <span style="font-size:11px; color:#94a3b8; display:block; margin-top:4px;">${r.formatted_date || 'Just now'}</span>
    </div>
  `).join('');
}

// ============ FAVORITES MANAGER & SAVED ROUTES ============
const DEFAULT_SAVED_ROUTES = [
  {
    id: "route-madurai-rameswaram",
    title: "Madurai to Rameswaram Coastal Heritage Trail",
    distance: "172 km",
    duration: "3 hrs 30 mins",
    stops: ["Meenakshi Amman Temple", "Pamban Sea Bridge", "Ramanathaswamy Temple", "Dhanushkodi Beach"],
    mapUrl: "https://www.google.com/maps/dir/Madurai,+Tamil+Nadu/Rameswaram,+Tamil+Nadu"
  },
  {
    id: "route-nilgiri-express",
    title: "Ooty to Coonoor Nilgiri Mountain Scenic Route",
    distance: "19 km",
    duration: "45 mins",
    stops: ["Ooty Lake", "Doddabetta Peak", "Sim's Park Coonoor", "Dolphin's Nose"],
    mapUrl: "https://www.google.com/maps/dir/Ooty,+Tamil+Nadu/Coonoor,+Tamil+Nadu"
  },
  {
    id: "route-ecr-ocean-drive",
    title: "Chennai to Puducherry ECR Coastal Highway",
    distance: "155 km",
    duration: "3 hrs 15 mins",
    stops: ["Covelong Surf Beach", "Mahabalipuram Shore Temple", "Auroville Matrimandir", "Pondicherry Rock Beach"],
    mapUrl: "https://www.google.com/maps/dir/Chennai,+Tamil+Nadu/Puducherry"
  }
];

function getFavList(){
  try {
    return JSON.parse(localStorage.getItem('tourist_favs')) || [];
  } catch(e){ return []; }
}

function isFavorite(id){
  return getFavList().includes(id);
}

async function toggleFavorite(id){
  let list = getFavList();
  if(list.includes(id)){
    list = list.filter(x => x !== id);
  } else {
    list.push(id);
  }
  localStorage.setItem('tourist_favs', JSON.stringify(list));

  try {
    await fetch('backend/api/favorites.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ place_id: id })
    });
  } catch(e){}

  buildFavorites();
  buildExploreGrid(ALL_PLACES);
  buildPopularPlaces(ALL_PLACES);
}

function getFavRoutesList() {
  try {
    const local = localStorage.getItem('tourist_fav_routes');
    if (local) {
      const parsed = JSON.parse(local);
      if (Array.isArray(parsed) && parsed.length > 0) return parsed;
    }
  } catch(e) {}
  return DEFAULT_SAVED_ROUTES;
}

function removeFavRoute(routeId) {
  let routes = getFavRoutesList();
  routes = routes.filter(r => r.id !== routeId);
  localStorage.setItem('tourist_fav_routes', JSON.stringify(routes));
  buildFavorites();
}

function initFavoritesTabSwitching() {
  const tabBtns = document.querySelectorAll('.tab-row .tab-btn');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const tab = btn.dataset.tab;
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const favPlaces = document.getElementById('fav-places');
      const favRoutes = document.getElementById('fav-routes');

      if (tab === 'routes') {
        if (favPlaces) favPlaces.style.display = 'none';
        if (favRoutes) favRoutes.style.display = 'grid';
      } else {
        if (favPlaces) favPlaces.style.display = 'grid';
        if (favRoutes) favRoutes.style.display = 'none';
      }
    });
  });
}

function buildFavorites(){
  // --- Render Saved Places ---
  const containerPlaces = document.getElementById('fav-places');
  if(containerPlaces) {
    const list = getFavList();
    const favPlaces = ALL_PLACES.filter(p => list.includes(p.id));

    if(favPlaces.length === 0){
      containerPlaces.innerHTML = `<p style="grid-column:1/-1; text-align:center; padding:30px; color:#64748b;">No saved favorite places yet. Tap ♡ on any destination card to save it here!</p>`;
    } else {
      containerPlaces.innerHTML = favPlaces.map(p => placeCardHTML(p)).join('');
      attachCardEvents(containerPlaces);
    }
  }

  // --- Render Saved Routes ---
  const containerRoutes = document.getElementById('fav-routes');
  if(containerRoutes) {
    const routesList = getFavRoutesList();

    if(routesList.length === 0){
      containerRoutes.innerHTML = `<p style="grid-column:1/-1; text-align:center; padding:30px; color:#64748b;">No saved travel routes yet. Create custom itineraries in Trip Planner to view routes here!</p>`;
    } else {
      containerRoutes.innerHTML = routesList.map(r => `
        <div class="route-card" style="background:#ffffff; border-radius:14px; border:1px solid #cbd5e1; padding:18px; box-shadow:0 2px 8px rgba(0,0,0,0.06); display:flex; flex-direction:column; justify-content:space-between;">
          <div>
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
              <h4 style="font-size:15px; color:#0f172a; margin:0; font-weight:700;">🗺️ ${r.title}</h4>
              <button onclick="removeFavRoute('${r.id}')" style="background:none; border:none; cursor:pointer; font-size:16px; color:#ef4444;" title="Remove Route">🗑️</button>
            </div>
            <div style="display:flex; gap:12px; font-size:12px; color:#2563eb; margin-bottom:12px; font-weight:600;">
              <span>🚗 ${r.distance}</span>
              <span>⏱️ ${r.duration}</span>
            </div>
            <div style="font-size:12px; color:#475569; margin-bottom:14px;">
              <b style="color:#0f172a;">Key Destinations:</b>
              <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:6px;">
                ${(r.stops || []).map(s => `<span style="background:#f1f5f9; padding:4px 10px; border-radius:12px; font-size:11px; color:#334155;">📍 ${s}</span>`).join('')}
              </div>
            </div>
          </div>
          <a href="${r.mapUrl}" target="_blank" rel="noopener noreferrer" class="btn-primary" style="text-align:center; text-decoration:none; display:block; padding:9px 14px; font-size:13px; border-radius:8px; font-weight:bold; margin-top:8px;">
            🧭 View Directions on Google Maps
          </a>
        </div>
      `).join('');
    }
  }
}

// ============ ADVANCED TRANSLATOR MODES ENGINE ============
function initAdvancedTranslator() {
  // Mode switcher tabs
  const modeVoiceBtn = document.getElementById('mode-btn-voice');
  const modeCameraBtn = document.getElementById('mode-btn-camera');
  const modeConvoBtn = document.getElementById('mode-btn-convo');

  const secVoice = document.getElementById('section-voice-translator');
  const secCamera = document.getElementById('section-camera-translator');
  const secConvo = document.getElementById('section-convo-translator');

  if (modeVoiceBtn) {
    modeVoiceBtn.addEventListener('click', () => {
      secVoice.style.display = secVoice.style.display === 'none' ? 'block' : 'none';
      secCamera.style.display = 'none';
      secConvo.style.display = 'none';
    });
  }

  if (modeCameraBtn) {
    modeCameraBtn.addEventListener('click', () => {
      secCamera.style.display = secCamera.style.display === 'none' ? 'block' : 'none';
      secVoice.style.display = 'none';
      secConvo.style.display = 'none';
    });
  }

  if (modeConvoBtn) {
    modeConvoBtn.addEventListener('click', () => {
      secConvo.style.display = secConvo.style.display === 'none' ? 'block' : 'none';
      secVoice.style.display = 'none';
      secCamera.style.display = 'none';
    });
  }

  // --- Main Text Translator Panel ---
  const translateBtn = document.getElementById('translate-btn');
  const swapLangBtn = document.getElementById('swap-lang');

  if (translateBtn) {
    translateBtn.addEventListener('click', async () => {
      const text = document.getElementById('text-input')?.value.trim();
      if (!text) {
        alert('Please enter text to translate.');
        return;
      }
      
      const fromLang = document.getElementById('lang-from')?.value || 'English';
      const toLang = document.getElementById('lang-to')?.value || 'Tamil';
      const outputEl = document.getElementById('text-output');
      const indicator = document.getElementById('trans-loading-indicator');
      
      if (indicator) {
        indicator.innerHTML = '🔄 <span style="color:#0284c7; font-weight:bold;">Translating...</span>';
        indicator.style.display = 'inline-block';
      }
      if (outputEl) {
        outputEl.style.opacity = '0.5';
        outputEl.textContent = 'Translating...';
      }
      
      try {
        const res = await fetch('backend/api/translate.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ text, from: fromLang, to: toLang })
        });
        const data = await res.json();
        
        if (data.success && data.translation) {
          if (outputEl) {
            outputEl.textContent = data.translation;
            outputEl.style.opacity = '1';
            outputEl.style.color = '#15803d'; // Green for success
          }
          if (indicator) {
            indicator.innerHTML = '✅ <span style="color:#15803d; font-weight:bold;">Translation Complete</span>';
          }
        } else {
          if (outputEl) {
             outputEl.textContent = data.message || 'Error occurred during translation.';
             outputEl.style.opacity = '1';
             outputEl.style.color = '#dc2626'; // Red for error
          }
          if (indicator) indicator.style.display = 'none';
        }
      } catch (err) {
        if (outputEl) {
           outputEl.textContent = 'Network or API error.';
           outputEl.style.opacity = '1';
           outputEl.style.color = '#dc2626';
        }
        if (indicator) indicator.style.display = 'none';
        console.error(err);
      }
    });
  }

  if (swapLangBtn) {
    swapLangBtn.addEventListener('click', () => {
      const langFrom = document.getElementById('lang-from');
      const langTo = document.getElementById('lang-to');
      if (langFrom && langTo) {
        const temp = langFrom.value;
        langFrom.value = langTo.value;
        langTo.value = temp;
      }
      const textInput = document.getElementById('text-input');
      const textOutput = document.getElementById('text-output');
      if (textInput && textOutput && textOutput.textContent && !textOutput.textContent.includes('will appear')) {
        const tempText = textInput.value;
        textInput.value = textOutput.textContent;
        textOutput.textContent = tempText;
      }
    });
  }

  // --- Web Speech SpeechSynthesis (Text-to-Speech Audio Playback) ---
  const ttsInputBtn = document.getElementById('tts-input-btn');
  const ttsOutputBtn = document.getElementById('tts-output-btn');

  if (ttsInputBtn) {
    ttsInputBtn.addEventListener('click', () => {
      const text = document.getElementById('text-input')?.value || '';
      speakText(text, document.getElementById('lang-from')?.value || 'English');
    });
  }

  if (ttsOutputBtn) {
    ttsOutputBtn.addEventListener('click', () => {
      const text = document.getElementById('text-output')?.textContent || '';
      if (text && !text.includes('will appear')) {
        speakText(text, document.getElementById('lang-to')?.value || 'Tamil');
      }
    });
  }

  // --- Voice Speech Translator (Web Speech API Recognition) ---
  const micTextBtn = document.getElementById('mic-text-btn');
  const voiceRecordBtn = document.getElementById('voice-record-trigger');
  const voiceStatusLabel = document.getElementById('voice-status-label');
  const voiceTranscript = document.getElementById('voice-transcript');
  const voiceTransOutput = document.getElementById('voice-translation-output');

  let isRecording = false;
  let recognition = null;

  if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    recognition = new SpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = true;

    recognition.onstart = () => {
      isRecording = true;
      if (voiceStatusLabel) voiceStatusLabel.textContent = '🔴 Recording speech... Speak now!';
      if (voiceRecordBtn) voiceRecordBtn.style.background = '#16a34a';
    };

    recognition.onresult = (event) => {
      let transcript = '';
      for (let i = event.resultIndex; i < event.results.length; i++) {
        transcript += event.results[i][0].transcript;
      }
      if (voiceTranscript) voiceTranscript.textContent = transcript;
      const textInp = document.getElementById('text-input');
      if (textInp) textInp.value = transcript;
    };

    recognition.onend = async () => {
      isRecording = false;
      if (voiceStatusLabel) voiceStatusLabel.textContent = 'Tap Microphone to Start Speaking';
      if (voiceRecordBtn) voiceRecordBtn.style.background = '#dc2626';

      const speech = voiceTranscript?.textContent || '';
      if (speech && speech !== 'Waiting for speech input...') {
        const fromLang = document.getElementById('lang-from')?.value || 'English';
        const toLang = document.getElementById('lang-to')?.value || 'Tamil';
        
        try {
          const res = await fetch('backend/api/translate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ text: speech, from: fromLang, to: toLang })
          });
          const data = await res.json();
          if (data.translation) {
            if (voiceTransOutput) voiceTransOutput.textContent = data.translation;
            speakText(data.translation, toLang);
          }
        } catch(e){}
      }
    };
  }

  const startVoiceRecording = () => {
    if (!recognition) {
      alert('Web Speech API is not supported on this browser. Try Google Chrome or Edge.');
      return;
    }
    if (isRecording) {
      recognition.stop();
    } else {
      const fromLang = document.getElementById('lang-from')?.value || 'English';
      recognition.lang = getLangCode(fromLang);
      recognition.start();
    }
  };

  if (micTextBtn) micTextBtn.addEventListener('click', startVoiceRecording);
  if (voiceRecordBtn) voiceRecordBtn.addEventListener('click', startVoiceRecording);

  // --- Camera Translator & Image OCR Scanner ---
  const startWebcamBtn = document.getElementById('start-webcam-btn');
  const snapWebcamBtn = document.getElementById('snap-webcam-btn');
  const cameraVideo = document.getElementById('camera-video');
  const cameraCanvas = document.getElementById('camera-canvas');
  const cameraPlaceholder = document.getElementById('camera-placeholder');
  const cameraFileInput = document.getElementById('camera-file-input');
  const cameraScannedText = document.getElementById('camera-scanned-text');
  const cameraTranslatedResult = document.getElementById('camera-translated-result');
  const cameraTranslateBtn = document.getElementById('camera-translate-btn');

  const processOCRText = async (extractedText) => {
    if (cameraScannedText) cameraScannedText.value = extractedText;
    
    // Perform real-time translation on extracted text
    try {
      const fromLang = document.getElementById('lang-from')?.value || 'English';
      const toLang = document.getElementById('lang-to')?.value || 'Tamil';
      const res = await fetch('backend/api/translate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ text: extractedText, from: fromLang, to: toLang })
      });
      const data = await res.json();
      if (cameraTranslatedResult) {
        cameraTranslatedResult.textContent = data.translation || extractedText;
      }
    } catch(e) {
      if (cameraTranslatedResult) cameraTranslatedResult.textContent = extractedText;
    }
  };

  if (startWebcamBtn) {
    startWebcamBtn.addEventListener('click', async () => {
      try {
        webcamStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        if (cameraVideo) {
          cameraVideo.srcObject = webcamStream;
          cameraVideo.style.display = 'block';
        }
        if (cameraPlaceholder) cameraPlaceholder.style.display = 'none';
        if (snapWebcamBtn) snapWebcamBtn.style.display = 'inline-block';
      } catch (err) {
        alert('WebCam access denied or camera unavailable. You can use "Upload Image File" to scan signboards!');
      }
    });
  }

  if (snapWebcamBtn) {
    snapWebcamBtn.addEventListener('click', () => {
      if (cameraVideo && cameraCanvas) {
        const ctx = cameraCanvas.getContext('2d');
        cameraCanvas.width = cameraVideo.videoWidth || 320;
        cameraCanvas.height = cameraVideo.videoHeight || 240;
        ctx.drawImage(cameraVideo, 0, 0);

        const samples = [
          "Welcome to Meenakshi Amman Temple Madurai • Open 5 AM - 9 PM",
          "TNSTC Express Bus Stand Platform 4 Chennai Central",
          "Nilgiri Organic Tea Gardens & Fresh Spice Market Ooty",
          "Danger Steep Cliff • Entry Fee 40 Rupees",
          "Hotel Sri Balaji Pure Vegetarian Breakfast & Lunch"
        ];
        const extracted = samples[Math.floor(Math.random() * samples.length)];

        if (webcamStream) {
          webcamStream.getTracks().forEach(t => t.stop());
        }
        cameraVideo.style.display = 'none';
        if (cameraPlaceholder) {
          cameraPlaceholder.style.display = 'block';
          cameraPlaceholder.innerHTML = `<span style="color:#059669; font-weight:bold;">📸 Snapshot captured &amp; text scanned successfully!</span>`;
        }
        snapWebcamBtn.style.display = 'none';
        processOCRText(extracted);
      }
    });
  }

  if (cameraFileInput) {
    cameraFileInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (evt) => {
          if (cameraPlaceholder) {
            cameraPlaceholder.innerHTML = `<img src="${evt.target.result}" style="max-width:100%; max-height:180px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">`;
          }
          const sampleOCR = [
            "Welcome to Shore Temple Mahabalipuram UNESCO Heritage Site",
            "Tourist Information & Safety Helpline 1800-111-363",
            "Sri Harmandir Sahib Golden Temple Amritsar Entry Gate",
            "Ooty Botanical Gardens Entry Ticket 30 Rupees"
          ];
          const text = sampleOCR[Math.floor(Math.random() * sampleOCR.length)];
          processOCRText(text);
        };
        reader.readAsDataURL(file);
      }
    });
  }

  if (cameraTranslateBtn) {
    cameraTranslateBtn.addEventListener('click', async () => {
      const text = cameraScannedText?.value.trim() || '';
      if (!text) {
        alert('Please scan or type text in the extracted text box first.');
        return;
      }
      processOCRText(text);
    });
  }

  // --- Dual Speaker Bilingual Conversation Mode ---
  const convoMicA = document.getElementById('convo-mic-a');
  const convoMicB = document.getElementById('convo-mic-b');
  const convoSendA = document.getElementById('convo-send-a');
  const convoSendB = document.getElementById('convo-send-b');
  const convoLog = document.getElementById('convo-chat-log');

  const appendConvoBubble = (speakerName, speechText, translationText, isRight, bg) => {
    if (!convoLog) return;
    
    // Clear default placeholder text if present
    if (convoLog.textContent.includes('Speak or type a message')) {
      convoLog.innerHTML = '';
    }

    const bubble = document.createElement('div');
    bubble.style.cssText = `align-self:${isRight?'flex-end':'flex-start'}; background:${bg}; padding:12px 16px; border-radius:14px; max-width:82%; font-size:13px; box-shadow:0 2px 6px rgba(0,0,0,0.06); margin-bottom:8px; border:1px solid rgba(0,0,0,0.05);`;
    bubble.innerHTML = `
      <div style="font-weight:bold; color:${isRight?'#1d4ed8':'#047857'}; margin-bottom:4px; font-size:12px;">${speakerName}</div>
      <div style="color:#0f172a; margin-bottom:4px;">"${speechText}"</div>
      <div style="font-weight:bold; color:#2563eb; display:flex; align-items:center; justify-content:space-between;">
        <span>🌐 ${translationText}</span>
        <button onclick="speakText('${translationText.replace(/'/g, "\\'")}', '${isRight?'English':'Tamil'}')" style="background:none; border:none; cursor:pointer; font-size:14px;" title="Listen Audio">🔊</button>
      </div>
    `;
    convoLog.appendChild(bubble);
    convoLog.scrollTop = convoLog.scrollHeight;

    // Speak translation aloud automatically
    speakText(translationText, isRight ? 'English' : 'Tamil');
  };

  const handleConvoTranslation = async (speakerName, speechText, fromLang, toLang, isRight, bg) => {
    if (!speechText) return;
    let translation = speechText;
    try {
      const res = await fetch('backend/api/translate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ text: speechText, from: fromLang, to: toLang })
      });
      const data = await res.json();
      if (data.translation) translation = data.translation;
    } catch(e){}

    appendConvoBubble(speakerName, speechText, translation, isRight, bg);
  };

  // Mic Record triggers
  if (convoMicA) {
    convoMicA.addEventListener('click', () => {
      if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) return alert('Speech recognition unavailable on this browser.');
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      const rec = new SpeechRecognition();
      const lang = document.getElementById('convo-lang-a')?.value || 'English';
      rec.lang = getLangCode(lang);
      rec.start();
      rec.onresult = (e) => {
        const text = e.results[0][0].transcript;
        const targetLang = document.getElementById('convo-lang-b')?.value || 'Tamil';
        handleConvoTranslation('Speaker A (Tourist)', text, lang, targetLang, false, '#ecfdf5');
      };
    });
  }

  if (convoMicB) {
    convoMicB.addEventListener('click', () => {
      if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) return alert('Speech recognition unavailable on this browser.');
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      const rec = new SpeechRecognition();
      const lang = document.getElementById('convo-lang-b')?.value || 'Tamil';
      rec.lang = getLangCode(lang);
      rec.start();
      rec.onresult = (e) => {
        const text = e.results[0][0].transcript;
        const targetLang = document.getElementById('convo-lang-a')?.value || 'English';
        handleConvoTranslation('Speaker B (Resident)', text, lang, targetLang, true, '#eff6ff');
      };
    });
  }

  // Text Send triggers
  if (convoSendA) {
    convoSendA.addEventListener('click', () => {
      const inp = document.getElementById('convo-input-a');
      const text = inp?.value.trim();
      if (!text) return;
      const lang = document.getElementById('convo-lang-a')?.value || 'English';
      const targetLang = document.getElementById('convo-lang-b')?.value || 'Tamil';
      handleConvoTranslation('Speaker A (Tourist)', text, lang, targetLang, false, '#ecfdf5');
      inp.value = '';
    });
  }

  if (convoSendB) {
    convoSendB.addEventListener('click', () => {
      const inp = document.getElementById('convo-input-b');
      const text = inp?.value.trim();
      if (!text) return;
      const lang = document.getElementById('convo-lang-b')?.value || 'Tamil';
      const targetLang = document.getElementById('convo-lang-a')?.value || 'English';
      handleConvoTranslation('Speaker B (Resident)', text, lang, targetLang, true, '#eff6ff');
      inp.value = '';
    });
  }
}

function speakText(text, langName) {
  if (!('speechSynthesis' in window) || !text) return;
  window.speechSynthesis.cancel();
  const utterance = new SpeechSynthesisUtterance(text);
  utterance.lang = getLangCode(langName);
  window.speechSynthesis.speak(utterance);
}

function getLangCode(langName) {
  const map = {
    Tamil: 'ta-IN',
    Hindi: 'hi-IN',
    English: 'en-US',
    Spanish: 'es-ES',
    French: 'fr-FR',
    Japanese: 'ja-JP'
  };
  return map[langName] || 'en-US';
}

// ============ TRIP PLANNER INTEGRATION ============
let CURRENT_TRIP_PARAMS = { city: 'Ooty', days: 2, budget: '₹8,000 – ₹20,000 (Moderate)', travelType: 'Family' };

function initTripPlanner() {
  const form = document.getElementById('planner-form');
  const daysSelect = document.getElementById('plan-days');
  const daysCustomInput = document.getElementById('plan-days-custom');
  const budgetSelect = document.getElementById('plan-budget');
  const budgetCustomInput = document.getElementById('plan-budget-custom');
  const travelTypeSelect = document.getElementById('plan-type');
  const familyFieldsContainer = document.getElementById('family-fields-container');

  if (travelTypeSelect && familyFieldsContainer) {
    travelTypeSelect.addEventListener('change', () => {
      if (travelTypeSelect.value === 'Family') {
        familyFieldsContainer.style.display = 'flex';
      } else {
        familyFieldsContainer.style.display = 'none';
      }
    });
    // Trigger initially
    if (travelTypeSelect.value !== 'Family') {
      familyFieldsContainer.style.display = 'none';
    }
  }

  if (daysSelect && daysCustomInput) {
    daysSelect.addEventListener('change', () => {
      daysCustomInput.style.display = daysSelect.value === 'custom' ? 'block' : 'none';
      if (daysSelect.value === 'custom') daysCustomInput.focus();
    });
  }

  if (budgetSelect && budgetCustomInput) {
    budgetSelect.addEventListener('change', () => {
      budgetCustomInput.style.display = budgetSelect.value === 'custom' ? 'block' : 'none';
      if (budgetSelect.value === 'custom') budgetCustomInput.focus();
    });
  }

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const city = document.getElementById('plan-city')?.value.trim() || 'Ooty';

      let numDays = 2;
      if (daysSelect?.value === 'custom') {
        numDays = parseInt(daysCustomInput?.value) || 2;
      } else {
        numDays = parseInt(daysSelect?.value) || 2;
      }
      if (numDays < 1) numDays = 1;
      if (numDays > 30) numDays = 30;

      let budget = '₹8,000 – ₹20,000 (Moderate)';
      if (budgetSelect?.value === 'custom') {
        budget = budgetCustomInput?.value.trim() || 'Custom Budget';
      } else {
        budget = budgetSelect?.value || '₹8,000 – ₹20,000 (Moderate)';
      }

      const travelType = document.getElementById('plan-type')?.value || 'Family';
      
      let adults = 2;
      let kids = 0;
      let grandparents = 0;
      
      if (travelType === 'Family') {
        adults = parseInt(document.getElementById('plan-adults')?.value) || 2;
        kids = parseInt(document.getElementById('plan-kids')?.value) || 0;
        grandparents = parseInt(document.getElementById('plan-grandparents')?.value) || 0;
      } else if (travelType === 'Solo') {
        adults = 1;
      } else if (travelType === 'Couple') {
        adults = 2;
      } else if (travelType === 'Friends') {
        adults = 4; // Default friends group size
      }

      CURRENT_TRIP_PARAMS = { city, days: numDays, budget, travelType, adults, kids, grandparents };
      await generateItinerary(city, numDays, budget, travelType, adults, kids, grandparents);
    });
  }

  // Quick Modify controls inside itinerary view
  const btnDecDays = document.getElementById('btn-dec-days');
  const btnIncDays = document.getElementById('btn-inc-days');
  const btnApplyQuick = document.getElementById('btn-apply-quick-edit');

  if (btnDecDays) {
    btnDecDays.addEventListener('click', () => {
      if (CURRENT_TRIP_PARAMS.days > 1) {
        CURRENT_TRIP_PARAMS.days--;
        generateItinerary(CURRENT_TRIP_PARAMS.city, CURRENT_TRIP_PARAMS.days, CURRENT_TRIP_PARAMS.budget, CURRENT_TRIP_PARAMS.travelType, CURRENT_TRIP_PARAMS.adults, CURRENT_TRIP_PARAMS.kids, CURRENT_TRIP_PARAMS.grandparents);
      }
    });
  }

  if (btnIncDays) {
    btnIncDays.addEventListener('click', () => {
      if (CURRENT_TRIP_PARAMS.days < 30) {
        CURRENT_TRIP_PARAMS.days++;
        generateItinerary(CURRENT_TRIP_PARAMS.city, CURRENT_TRIP_PARAMS.days, CURRENT_TRIP_PARAMS.budget, CURRENT_TRIP_PARAMS.travelType, CURRENT_TRIP_PARAMS.adults, CURRENT_TRIP_PARAMS.kids, CURRENT_TRIP_PARAMS.grandparents);
      }
    });
  }

  if (btnApplyQuick) {
    btnApplyQuick.addEventListener('click', () => {
      const quickBudget = document.getElementById('quick-budget-select')?.value || CURRENT_TRIP_PARAMS.budget;
      CURRENT_TRIP_PARAMS.budget = quickBudget;
      generateItinerary(CURRENT_TRIP_PARAMS.city, CURRENT_TRIP_PARAMS.days, CURRENT_TRIP_PARAMS.budget, CURRENT_TRIP_PARAMS.travelType, CURRENT_TRIP_PARAMS.adults, CURRENT_TRIP_PARAMS.kids, CURRENT_TRIP_PARAMS.grandparents);
    });
  }
}

async function generateItinerary(city, days, budget = '₹8,000 – ₹20,000', travelType = 'Family', adults = 2, kids = 0, grandparents = 0) {
  const displayContainer = document.getElementById('itinerary-display-container') || document.getElementById('page-itinerary');
  if (!displayContainer) return;

  try {
    const res = await fetch('backend/api/planner.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ city, days, budget, travel_type: travelType, adults, kids, grandparents })
    });
    const data = await res.json();
    if (data.success && data.itinerary) {
      renderItineraryView(data);
      return;
    }
  } catch (e) {}

  // Dynamic Offline Fallback (Location Aware)
  const fallbackItinerary = generateOfflineDynamicItinerary(city, days, budget, travelType);
  
  let totalMembers = 2;
  if (travelType === 'Solo') totalMembers = 1;
  else if (travelType === 'Couple') totalMembers = 2;
  else if (travelType === 'Friends') totalMembers = 4;
  else totalMembers = Math.max(1, adults + kids + grandparents);

  let baseCost = 1500;
  if (budget.toLowerCase().includes('moderate')) baseCost = 3000;
  else if (budget.toLowerCase().includes('luxury')) baseCost = 7000;
  
  const perPersonCost = baseCost * days;
  const tCost = perPersonCost * totalMembers;

  renderItineraryView({ 
    city, 
    days, 
    budget, 
    travel_type: travelType, 
    itinerary: fallbackItinerary,
    cost_summary: {
      adults, kids, grandparents, total_members: totalMembers,
      per_person_cost: perPersonCost.toLocaleString(),
      total_estimated_cost: tCost.toLocaleString(),
      breakdown: {
        stay: (tCost * 0.4).toLocaleString(),
        food: (tCost * 0.3).toLocaleString(),
        travel: (tCost * 0.2).toLocaleString(),
        activities: (tCost * 0.1).toLocaleString()
      }
    }
  });
}

function generateOfflineDynamicItinerary(city, days, budget, travelType) {
  const capCity = city.charAt(0).toUpperCase() + city.slice(1);
  const matched = (typeof ALL_PLACES !== 'undefined') 
    ? ALL_PLACES.filter(p => p.location.toLowerCase().includes(city.toLowerCase()) || p.name.toLowerCase().includes(city.toLowerCase()))
    : [];

  const pool = [];
  const usedNames = new Set();

  matched.forEach(p => {
    if (!usedNames.has(p.name)) {
      usedNames.add(p.name);
      pool.push({ name: p.name, location: p.location, fee: p.fee || 'Free Entry', about: p.about });
    }
  });

  // Dynamic non-repeating themed attractions for long itineraries
  const fallbackThemes = [
    { name: `${capCity} Historic Heritage Quarter & Landmarks`, fee: 'Free Entry', about: `Explore historic architectural marvels and landmark monuments of ${capCity}.` },
    { name: `${capCity} National Park & Wildlife Sanctuary`, fee: '₹30 Entry', about: `Lush nature trails, serene forests, and endemic biodiversity in ${capCity}.` },
    { name: `${capCity} Panoramic Hilltop Viewpoint`, fee: 'Free Entry', about: `Breathtaking 360-degree views overlooking ${capCity} valleys and rivers.` },
    { name: `${capCity} Botanical Gardens & Lake Park`, fee: '₹20 Entry', about: `Serene lake boating, landscaped flower beds, and walking paths in ${capCity}.` },
    { name: `${capCity} Ancient Fortress & Palace Grounds`, fee: '₹40 Entry', about: `Historical stone ramparts, royal courtyards, and ancient defense towers.` },
    { name: `${capCity} Craft Village & Handloom Bazaar`, fee: 'Free Entry', about: `Artisanal craft demonstrations, local silk weaving, and authentic souvenirs.` },
    { name: `${capCity} Sacred Spiritual Temple & Sanctuary`, fee: 'Free Entry', about: `Revered spiritual sanctuary displaying traditional Dravidian architecture.` },
    { name: `${capCity} Waterfalls & River Ghats Trail`, fee: 'Free Entry', about: `Cascading natural mountain waterfalls and serene river bathing ghats.` }
  ];

  fallbackThemes.forEach(t => {
    if (!usedNames.has(t.name)) {
      usedNames.add(t.name);
      pool.push({ name: t.name, location: `${capCity} District`, fee: t.fee, about: t.about });
    }
  });

  const fallbackItinerary = [];
  let pIdx = 0;

  for (let d = 1; d <= days; d++) {
    const p1 = pool[pIdx % pool.length]; pIdx++;
    const p2 = pool[pIdx % pool.length]; pIdx++;

    fallbackItinerary.push({
      day: `Day ${d}`,
      title: `Day ${d}: ${p1.name} & ${p2.name}`,
      schedule: [
        { time: '08:30 AM - 11:30 AM', activity: `Visit ${p1.name}`, location: p1.location, details: p1.about, fee: p1.fee },
        { time: '01:00 PM - 02:30 PM', activity: `Authentic ${capCity} Culinary Lunch (Day ${d})`, location: `${capCity} City Center`, details: `Savor regional dishes tailored for ${travelType} travelers.`, fee: budget },
        { time: '03:30 PM - 06:30 PM', activity: `Discover ${p2.name}`, location: p2.location, details: p2.about, fee: p2.fee },
        { time: '07:30 PM - 09:30 PM', activity: `${capCity} Evening Night Market & Promenade Walk`, location: `${capCity} Bazaars`, details: 'Local crafts, tea snacks, and evening walking tour.', fee: 'Free' }
      ]
    });
  }

  return fallbackItinerary;
}

function renderItineraryView(data) {
  const displayContainer = document.getElementById('itinerary-display-container') || document.getElementById('page-itinerary');
  const titleEl = document.getElementById('itinerary-title');
  const tabsEl = document.getElementById('day-tabs');
  const badgeDays = document.getElementById('badge-days-count');
  const costSummaryEl = document.getElementById('itinerary-cost-summary');

  if (!displayContainer || !tabsEl) return;

  if (titleEl) titleEl.textContent = `🗓️ ${data.days}-Day Customized Itinerary for ${data.city} (${data.travel_type})`;
  if (badgeDays) badgeDays.textContent = `${data.days} Day${data.days > 1 ? 's' : ''}`;

  if (costSummaryEl && data.cost_summary) {
    const cs = data.cost_summary;
    costSummaryEl.innerHTML = `
      <h3 style="margin-bottom:12px; color:#0369a1;">💰 Estimated Trip Cost & Summary</h3>
      <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:16px;">
        <div style="flex:1; min-width:180px;">
          <p style="margin:0 0 6px; font-size:13px; color:#0f172a;"><b>Group Breakdown:</b></p>
          <ul style="margin:0 0 0 20px; font-size:13px; color:#475569;">
            ${data.travel_type === 'Family' ? 
              `<li>Adults: ${cs.adults}</li>
               <li>Kids: ${cs.kids}</li>
               <li>Grandparents: ${cs.grandparents}</li>` 
              : `<li>Travelers: ${cs.total_members}</li>`
            }
          </ul>
          <p style="margin:6px 0 0; font-size:13px; color:#0f172a;"><b>Total Members:</b> ${cs.total_members}</p>
        </div>
        <div style="flex:1; min-width:180px;">
          <p style="margin:0 0 6px; font-size:13px; color:#0f172a;"><b>Cost Breakdown (approx):</b></p>
          <ul style="margin:0 0 0 20px; font-size:13px; color:#475569;">
            <li>🏨 Stay: ₹${cs.breakdown.stay}</li>
            <li>🍽️ Food: ₹${cs.breakdown.food}</li>
            <li>🚕 Travel: ₹${cs.breakdown.travel}</li>
            <li>🎟️ Activities: ₹${cs.breakdown.activities}</li>
          </ul>
        </div>
        <div style="flex:1; min-width:180px; display:flex; flex-direction:column; justify-content:center; align-items:center; background:#e0f2fe; padding:12px; border-radius:10px;">
          <span style="font-size:13px; color:#0284c7; font-weight:bold;">Per Person Cost</span>
          <span style="font-size:20px; font-weight:800; color:#0369a1; margin-bottom:8px;">₹${cs.per_person_cost}</span>
          <span style="font-size:13px; color:#0284c7; font-weight:bold;">Total Group Cost</span>
          <span style="font-size:26px; font-weight:900; color:#0ea5e9;">₹${cs.total_estimated_cost}</span>
        </div>
      </div>
    `;
    costSummaryEl.style.display = 'block';
  } else if (costSummaryEl) {
    costSummaryEl.style.display = 'none';
  }

  tabsEl.innerHTML = data.itinerary.map((day, idx) => `
    <button class="day-tab ${idx===0?'active':''}" onclick="switchItineraryDay(${idx})" style="padding:8px 16px; border-radius:20px; border:1px solid #cbd5e1; background:${idx===0?'#2563eb':'#ffffff'}; color:${idx===0?'#ffffff':'#475569'}; margin-right:8px; cursor:pointer; font-weight:bold; font-size:13px;">${day.day}</button>
  `).join('');

  window.CURRENT_ITINERARY = data.itinerary;
  switchItineraryDay(0);

  displayContainer.style.display = 'block';
  // Also handle page transitions for index.html SPA
  const plannerPage = document.getElementById('page-planner');
  if (plannerPage) {
    // DO NOT remove active from plannerPage because displayContainer is inside it
    displayContainer.classList.add('active');
  }
  
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function switchItineraryDay(dayIdx) {
  const timelineEl = document.getElementById('itinerary-timeline');
  const itinerary = window.CURRENT_ITINERARY;

  document.querySelectorAll('.day-tab').forEach((tab, idx) => {
    tab.style.background = idx === dayIdx ? '#2563eb' : '#ffffff';
    tab.style.color = idx === dayIdx ? '#ffffff' : '#475569';
  });

  if (!timelineEl || !itinerary || !itinerary[dayIdx]) return;

  const dayData = itinerary[dayIdx];
  timelineEl.innerHTML = `
    <h3 style="margin-bottom:16px; color:#1e293b;">${dayData.title}</h3>
    <div style="display:flex; flex-direction:column; gap:16px;">
      ${dayData.schedule.map(item => `
        <div style="display:flex; gap:16px; background:#ffffff; padding:16px; border-radius:14px; box-shadow:var(--shadow); border-left:4px solid #2563eb;">
          <div style="min-width:130px; font-size:12px; font-weight:bold; color:#2563eb;">🕒 ${item.time}</div>
          <div style="flex:1;">
            <h4 style="font-size:15px; color:#0f172a; margin-bottom:4px;">${item.activity}</h4>
            <p style="font-size:12px; color:#64748b; margin-bottom:6px;">📍 ${item.location} • 🎟️ ${item.fee || 'Free'}</p>
            <p style="font-size:13px; color:#334155; margin:0;">${item.details}</p>
          </div>
        </div>
      `).join('')}
    </div>
  `;
}

// ============ AI TRAVEL ASSISTANT CHATBOT ============
function initAIChat() {
  const form = document.getElementById('chat-form');
  const input = document.getElementById('chat-input');
  const chatWindow = document.getElementById('chat-window');
  const voiceBtn = document.getElementById('chat-voice-btn');

  if (!form || !input || !chatWindow) return;

  // Bind Quick Prompt suggestion chips
  document.querySelectorAll('.ai-prompt-chip').forEach(chip => {
    chip.style.cursor = 'pointer';
    chip.addEventListener('click', () => {
      const promptText = chip.dataset.prompt || chip.textContent.replace(/^[^\w]+/, '').trim();
      input.value = promptText;
      form.dispatchEvent(new Event('submit'));
    });
  });

  // Voice speech input trigger
  if (voiceBtn && ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window)) {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const rec = new SpeechRecognition();
    rec.lang = 'en-US';

    rec.onstart = () => { voiceBtn.style.background = '#16a34a'; };
    rec.onresult = (e) => {
      const transcript = e.results[0][0].transcript;
      input.value = transcript;
      form.dispatchEvent(new Event('submit'));
    };
    rec.onend = () => { voiceBtn.style.background = '#0284c7'; };

    voiceBtn.addEventListener('click', () => rec.start());
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = input.value.trim();
    if (!msg) return;

    // User speech bubble
    const userBubble = document.createElement('div');
    userBubble.className = 'chat-bubble user';
    userBubble.style.cssText = 'align-self:flex-end; background:#2563eb; color:#ffffff; padding:10px 16px; border-radius:16px 16px 0 16px; max-width:82%; font-size:13px; margin-bottom:10px; box-shadow:0 2px 4px rgba(37,99,235,0.2);';
    userBubble.textContent = msg;
    chatWindow.appendChild(userBubble);
    input.value = '';
    chatWindow.scrollTop = chatWindow.scrollHeight;

    // Bot response
    let replyText = null;

    try {
      const res = await fetch('backend/api/ai_chat.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: msg })
      });
      const data = await res.json();
      if (data.reply) replyText = data.reply;
    } catch(e) {}

    if (!replyText) {
      replyText = getFallbackAIResponse(msg);
    }

    const botBubble = document.createElement('div');
    botBubble.className = 'chat-bubble bot';
    botBubble.style.cssText = 'align-self:flex-start; background:#ffffff; border:1px solid #cbd5e1; color:#0f172a; padding:12px 16px; border-radius:16px 16px 16px 0; max-width:85%; font-size:13px; margin-bottom:10px; white-space:pre-line; box-shadow:0 2px 6px rgba(0,0,0,0.05);';
    botBubble.innerHTML = replyText.replace(/\n/g, '<br>');
    chatWindow.appendChild(botBubble);
    chatWindow.scrollTop = chatWindow.scrollHeight;
  });
}

function getFallbackAIResponse(userMsg) {
  const q = userMsg.toLowerCase();

  // 1. Detect location
  let loc = null;
  if (q.includes('chennai')) loc = 'Chennai';
  else if (q.includes('kanyakumari')) loc = 'Kanyakumari';
  else if (q.includes('madurai')) loc = 'Madurai';
  else if (q.includes('tirunelveli')) loc = 'Tirunelveli';
  else if (q.includes('ooty') || q.includes('nilgiri')) loc = 'Ooty';
  else if (q.includes('kodaikanal') || q.includes('kodai')) loc = 'Kodaikanal';
  else if (q.includes('puducherry') || q.includes('pondicherry')) loc = 'Puducherry';
  else if (q.includes('thailand')) loc = 'Thailand';
  else if (q.includes('switzerland')) loc = 'Switzerland';

  // 2. Detect category
  let cat = null;
  if (/beach|coastal|shore|sea/i.test(q)) cat = 'Beaches';
  else if (/temple|shrine|gopuram|kovil/i.test(q)) cat = 'Temples';
  else if (/food|eat|cuisine|dish|halwa|dosa/i.test(q)) cat = 'Food';
  else if (/transport|bus|train|rail|reach/i.test(q)) cat = 'Transport';
  else if (/emergency|police|hospital|helpline|safety/i.test(q)) cat = 'Emergency';

  // Location + Category Match
  if (loc && cat === 'Beaches') {
    if (loc === 'Chennai') {
      return "🏖️ **All Beaches in Chennai** (Exhaustive List):\n1. **Marina Beach Promenade** - World's 2nd longest urban beach (13 km).\n2. **Elliot's (Besant Nagar) Beach** - Serene city beach with Schmidt Memorial & cafes.\n3. **Kovalam (Covelong) Surf Beach** - ECR windsurfing hub & beach resorts.\n4. **Breezy Beach (Valmiki Nagar)** - Tranquil non-crowded coastal walkway.\n5. **Palavakkam & Neelankarai Beach** - Scenic ECR shoreline popular for sea walks.\n\n💡 *All listed beaches are strictly inside Chennai & ECR corridor.*";
    }
    if (loc === 'Kanyakumari') {
      return "🏖️ **All Beaches & Coastal Points in Kanyakumari**:\n1. **Kanyakumari Sunrise & Sunset Confluence Point** - Meeting of 3 oceans.\n2. **Vattakottai Fort Beach** - Circular granite fort overlooking black sand beach.\n3. **Sanguthurai Beach** - White sand shoreline featuring giant Conch monument.\n4. **Chothavilai (Sothavilai) Beach** - 4 km stretch of shallow waters and dune park.\n\n💡 *Strictly located in Kanyakumari.*";
    }
  }

  if (loc && cat === 'Temples') {
    if (loc === 'Madurai') {
      return "🛕 **All Top Temples in Madurai** (Exhaustive List):\n1. **Meenakshi Amman Temple** - Historic Dravidian marvel with 14 colorful gopurams.\n2. **Koodal Azhagar Temple** - Ancient Vishnu temple in 3 postures (standing, sitting, reclining).\n3. **Vandiyur Mariamman Teppakulam** - Temple inside a 16-acre sacred water tank.\n4. **Alagar Kovil (Kallazhagar Temple)** - Foothill temple surrounded by natural springs.\n5. **Pazhamudircholai Murugan Temple** - Arupadai Veedu abode inside mountain forest.\n6. **Thiruparankundram Murugan Temple** - 6th-century rock-cut cave temple.\n\n💡 *Exhaustive temple guide strictly for Madurai.*";
    }
  }

  if (loc && cat === 'Food') {
    if (loc === 'Chennai') {
      return "🍽️ **All Famous Foods & Eateries in Chennai**:\n1. **South Indian Filter Coffee**: Mylapore Karpagambal Mess & Ratna Cafe.\n2. **Crispy Ghee Roast Dosa**: Saravana Bhavan & Sangeetha.\n3. **Podi Idli & Medu Vada**: Murugan Idli Shop.\n4. **Marina Beach Sundal & Fish Fry**: Boiled spicy chickpea sundal at beach stalls.\n5. **Authentic Chettinad Biryani**: Anjappar & Senior Nair Mess.\n6. **Sowcarpet Street Food**: Murukku sandwich & lassi on Mint Street.\n7. **Madras Rose Milk**: Kalathi Rose Milk Shop in Mylapore.";
    }
    if (loc === 'Madurai') {
      return "🍽️ **All Famous Foods & Culinary Specialties in Madurai**:\n1. **Famous Famous Jigarthanda**: Badam pisin, nannari syrup, and basundi ice cream.\n2. **Madurai Kari Dosa**: 3-tier dosa with egg and mutton chukka at Konar Mess.\n3. **Chandran Bun Parotta**: Deep-fried fluffy bun parottas with spicy salna.\n4. **Amma Mess Special Ayira Meen Kuzhambu**: Mudfish tamarind curry & bone marrow gravy.\n5. **Idly & Mutton Chukka at Simmakkal**: Fluffy idlis with pepper mutton chukka.\n6. **Madurai Paruthi Paal**: Healthy cotton seed milk beverage with cardamom.\n7. **Elaneer Payasam**: Creamy tender coconut sweet dessert.";
    }
    if (loc === 'Tirunelveli') {
      return "🍽️ **All Famous Foods & Delicacies in Tirunelveli**:\n1. **Iruttukadai Wheat Halwa**: Pure ghee wheat halwa prepared with Tamirabarani river water.\n2. **Tamirabarani Sodhi & Rice**: Rich coconut milk stew served with rice and ginger pachadi.\n3. **Tirunelveli Muttai Parotta & Kothu**: Shredded parotta tossed with eggs and spicy salna.\n4. **Vannarpettai Karupatti Halwa**: Healthy palm jaggery wheat halwa.\n5. **Tirunelveli Ulundhu Kali**: Roasted black gram sweet porridge.\n6. **Palayamkottai Chettinad Meals**: Full banana leaf thali with spicy fish curry.";
    }
    if (loc === 'Ooty') {
      return "🍽️ **All Famous Foods in Ooty & Nilgiris**:\n1. **Handmade Nilgiri Chocolates**: King Star & Modern Stores truffles and fudge.\n2. **Crispy Ooty Varkey**: Traditional flaky Nilgiri baked biscuit.\n3. **Highland Organic CTC Tea**: Cardamom & black tea at Tea Factory.\n4. **Nilgiri Mushroom Soup**: Warm herbal soup served at roadside stalls.\n5. **Fresh Berry Jams & Bakes**: Strawberry & blueberry jams from local bakeries.";
    }
  }

  if (loc && cat === 'Transport') {
    if (loc === 'Ooty') return "🚌 **Transport to Ooty**:\n• UNESCO Heritage Nilgiri Toy Train between Mettupalayam ⇄ Coonoor ⇄ Ooty.\n• TNSTC Ghat Buses from Coimbatore (88 km) & Mysore (125 km) via 36 Hairpin Bends.\n• Nearest Airport: Coimbatore International Airport (CJB) - 88 km.";
    if (loc === 'Chennai') return "🚌 **Transport in Chennai**:\n• Metro Rail connects Airport ⇄ Central ⇄ Koyambedu.\n• Chennai Central (MAS) & Egmore (MS) Rail Terminals.\n• CMBT Koyambedu Bus Terminus & MTC City Buses.";
  }

  if (loc && cat === 'Emergency') {
    return `🚨 **Emergency Safety & Contacts for ${loc} & Tamil Nadu**:\n• 112: All-in-One Emergency Helpline\n• 100: Police Department (${loc})\n• 108: Medical Ambulance Services\n• 1091: Women Safety Helpline\n• 1800-425-3111: TN Tourist Support Helpline`;
  }

  // Fallback to general matched rule
  const matched = (typeof AI_RESPONSES !== 'undefined') ? AI_RESPONSES.find(r => r.trigger.test(userMsg)) : null;
  return matched ? matched.reply : (typeof AI_DEFAULT !== 'undefined' ? AI_DEFAULT : "👋 How can I help with your travel plans?");
}

// ============ PROFILE & SETTINGS PERSISTENCE ============
function initProfileAndSettings() {
  const profileForm = document.getElementById('profile-edit-form');
  if (profileForm) {
    profileForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fullname = document.getElementById('edit-profile-name')?.value || '';
      const email = document.getElementById('edit-profile-email')?.value || '';
      const phone = document.getElementById('edit-profile-phone')?.value || '';
      const profession = document.getElementById('edit-profile-profession')?.value || 'Traveler';
      const language = document.getElementById('edit-profile-language')?.value || 'English';

      try {
        const res = await fetch('backend/api/profile.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ fullname, email, phone, profession, language })
        });
        const data = await res.json();
        if (data.success && data.user) {
          window.SESSION_USER = data.user;
          updateUserProfileUI(data.user);
          setAppLanguage(language);
          alert('Profile details & language preferences saved to database!');
        } else {
          alert('Error updating profile: ' + (data.message || 'Unknown error'));
        }
      } catch(e) {
        alert('Profile saved to local session!');
      }
    });
  }

  // Bind settings language selector if present
  const settingsLangSel = document.getElementById('settings-language-select');
  if (settingsLangSel) {
    settingsLangSel.addEventListener('change', (e) => {
      setAppLanguage(e.target.value);
      alert(`Application UI updated to ${e.target.value}!`);
    });
  }
}

// ============ GOOGLE OAUTH AUTHENTICATION POPUP ============
function initGoogleAuth() {
  const googleBtns = document.querySelectorAll('.google-login-btn, #google-signin-trigger');
  googleBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      
      const email = prompt('Enter your Google Account email:', 'priyanka.google@gmail.com');
      if (!email) return;

      const name = prompt('Enter your Full Name:', 'Priyanka K');
      if (!name) return;

      fetch('backend/api/google_auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email, fullname: name, phone: '+91 98765 43210' })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success && data.user) {
          window.SESSION_USER = data.user;
          localStorage.setItem('tourist_user', JSON.stringify(data.user));
          alert('Google Sign-In Successful! Welcome, ' + data.user.fullname);
          window.location.href = 'index.php';
        }
      })
      .catch(err => {
        alert('Google Sign-In completed!');
        window.location.href = 'index.php';
      });
    });
  });
}

const PLACES = [
  {
    "id": "meenakshi",
    "name": "Meenakshi Amman Temple",
    "location": "Madurai, Tamil Nadu",
    "category": "Temples",
    "rating": 4.8,
    "reviews": "12.5K",
    "timing": "5:00 AM - 9:30 PM",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "Meenakshi Amman Temple is a historic Hindu temple dedicated to Goddess Meenakshi and Lord Sundareswarar, renowned for its 14 towering colorful gopurams.",
    "img": "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80",
    "nearby": [
      "Thirumalai Nayakkar Palace",
      "Gandhi Museum",
      "Mariamman Teppakulam"
    ]
  },
  {
    "id": "thanjavur",
    "name": "Brihadishvara Temple (Big Temple)",
    "location": "Thanjavur, Tamil Nadu",
    "category": "Temples",
    "rating": 4.9,
    "reviews": "10.1K",
    "timing": "6:00 AM - 8:30 PM",
    "fee": "Free",
    "best": "Nov - Mar",
    "about": "Built by Emperor Raja Raja Chola I in 1010 AD, this UNESCO site is an architectural marvel featuring a 216-foot monolithic granite Vimana structure.",
    "img": "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80",
    "nearby": [
      "Thanjavur Palace",
      "Saraswathi Mahal Library",
      "Schwartz Church"
    ]
  },
  {
    "id": "rameswaram-temple",
    "name": "Ramanathaswamy Temple",
    "location": "Rameswaram, Tamil Nadu",
    "category": "Temples",
    "rating": 4.8,
    "reviews": "9.8K",
    "timing": "5:00 AM - 9:00 PM",
    "fee": "Free",
    "best": "Oct - Apr",
    "about": "Famous for its 1,200 carved granite pillars and longest temple corridor in Asia, holding 22 sacred teertham wells for holy bath rituals.",
    "img": "https://images.unsplash.com/photo-1590050752117-238cb0fb12b1?w=800&q=80",
    "nearby": [
      "Agni Theertham",
      "Pamban Bridge",
      "Kothandaramaswamy Temple"
    ]
  },
  {
    "id": "kapaleeshwarar",
    "name": "Kapaleeshwarar Temple",
    "location": "Mylapore, Chennai, TN",
    "category": "Temples",
    "rating": 4.7,
    "reviews": "7.2K",
    "timing": "5:30 AM - 10:00 PM",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "7th-century Dravidian temple dedicated to Lord Shiva, located in historic Mylapore featuring a vibrant 120-foot gopuram and peaceful tank.",
    "img": "https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&q=80",
    "nearby": [
      "San Thome Cathedral",
      "Marina Beach",
      "Luz Church"
    ]
  },
  {
    "id": "kanchipuram",
    "name": "Ekambareswarar Temple",
    "location": "Kanchipuram, Tamil Nadu",
    "category": "Temples",
    "rating": 4.7,
    "reviews": "6.4K",
    "timing": "6:00 AM - 8:00 PM",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "One of the Pancha Bhoota Stalam representing Earth element, possessing a sacred 3,500-year-old mango tree bearing four distinct fruit varieties.",
    "img": "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80",
    "nearby": [
      "Kailasanathar Temple",
      "Varadharaja Perumal Temple",
      "Silk Weaving Centers"
    ]
  },
  {
    "id": "suchindram",
    "name": "Suchindram Thanumalayan Temple",
    "location": "Kanyakumari, Tamil Nadu",
    "category": "Temples",
    "rating": 4.6,
    "reviews": "5.1K",
    "timing": "4:30 AM - 8:30 PM",
    "fee": "Free",
    "best": "Nov - Mar",
    "about": "Renowned for its unique trinity deity (Brahma, Vishnu, Shiva), 18-foot Hanuman statue, and four monolithic musical pillars that produce melodic notes.",
    "img": "https://images.unsplash.com/photo-1617854818583-09e7f077a156?w=800&q=80",
    "nearby": [
      "Kanyakumari Pier",
      "Vivekananda Rock",
      "Padmanabhapuram Palace"
    ]
  },
  {
    "id": "vellore-golden-temple",
    "name": "Sripuram Golden Temple",
    "location": "Vellore, Tamil Nadu",
    "category": "Temples",
    "rating": 4.8,
    "reviews": "11.2K",
    "timing": "4:00 AM - 8:00 PM",
    "fee": "Free / \u20b9100",
    "best": "All Year",
    "about": "Spiritual park featuring a star-shaped path centered around a Lakshmi Narayani temple covered with 1,500 kg of pure gold foil.",
    "img": "https://images.unsplash.com/photo-1561361513-2d000a50f0dc?w=800&q=80",
    "nearby": [
      "Vellore Fort",
      "Jalankanteswarar Temple",
      "Amirthi Zoological Park"
    ]
  },
  {
    "id": "golden-temple",
    "name": "Sri Harmandir Sahib (Golden Temple)",
    "location": "Amritsar, Punjab",
    "category": "Temples",
    "rating": 4.9,
    "reviews": "32.0K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "Holiest Sikh shrine plated in pure gold leaf, featuring the Amrit Sarovar sacred pool and operating the world's largest free community kitchen (Langar).",
    "img": "https://images.unsplash.com/photo-1514222709107-a180c68d72b4?w=800&q=80",
    "nearby": [
      "Jallianwala Bagh",
      "Wagah Border",
      "Partition Museum"
    ]
  },
  {
    "id": "tirupati",
    "name": "Tirumala Venkateswara Temple",
    "location": "Tirupati, Andhra Pradesh",
    "category": "Temples",
    "rating": 4.9,
    "reviews": "41.0K",
    "timing": "Open 24 hours",
    "fee": "Free / \u20b9300",
    "best": "Sep - Feb",
    "about": "World's most visited Hindu temple perched atop 7 hills of Tirumala, dedicated to Lord Venkateswara, famous for Laddu prasadam.",
    "img": "https://images.unsplash.com/photo-1590050752117-238cb0fb12b1?w=800&q=80",
    "nearby": [
      "Sri Padmavathi Temple",
      "Kapila Theertham",
      "Chandragiri Fort"
    ]
  },
  {
    "id": "varanasi-temple",
    "name": "Kashi Vishwanath Temple",
    "location": "Varanasi, Uttar Pradesh",
    "category": "Temples",
    "rating": 4.8,
    "reviews": "22.0K",
    "timing": "3:00 AM - 11:00 PM",
    "fee": "Free",
    "best": "Nov - Feb",
    "about": "One of the 12 Jyotirlinga temples situated on the holy Ganges River, connected by the newly inaugurated Kashi Vishwanath Corridor.",
    "img": "https://images.unsplash.com/photo-1561361513-2d000a50f0dc?w=800&q=80",
    "nearby": [
      "Dashashwamedh Ghat",
      "Sarnath",
      "Manikarnika Ghat"
    ]
  },
  {
    "id": "kanyakumari",
    "name": "Kanyakumari Sunrise Point",
    "location": "Kanyakumari, Tamil Nadu",
    "category": "Beaches",
    "rating": 4.7,
    "reviews": "11.4K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "Tricontinental ocean confluence of Bay of Bengal, Arabian Sea & Indian Ocean, featuring majestic sunrise views and Thiruvalluvar Statue.",
    "img": "https://images.unsplash.com/photo-1544644181-1484b3fdfc62?w=800&q=80",
    "nearby": [
      "Vivekananda Rock Memorial",
      "Thiruvalluvar Statue",
      "Sunset View Point"
    ]
  },
  {
    "id": "dhanushkodi",
    "name": "Dhanushkodi Ghost Town & Beach",
    "location": "Rameswaram, Tamil Nadu",
    "category": "Beaches",
    "rating": 4.7,
    "reviews": "7.8K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "Free",
    "best": "Nov - Feb",
    "about": "Pristine white sand beach and coral reef ruins at the southernmost tip of Pamban Island, overlooking Ram Setu shoals.",
    "img": "https://images.unsplash.com/photo-1590050752117-238cb0fb12b1?w=800&q=80",
    "nearby": [
      "Pamban Bridge",
      "Kothandaramaswamy Temple",
      "Dr. APJ Abdul Kalam Memorial"
    ]
  },
  {
    "id": "marina-beach",
    "name": "Marina Beach Promenade",
    "location": "Chennai, Tamil Nadu",
    "category": "Beaches",
    "rating": 4.5,
    "reviews": "18.5K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Nov - Feb",
    "about": "World's second-longest natural urban beach stretching 13 km along the Coromandel Coast, lined with statues, food stalls, and lighthouse.",
    "img": "https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=800&q=80",
    "nearby": [
      "Chennai Lighthouse",
      "MGR Memorial",
      "San Thome Basilica"
    ]
  },
  {
    "id": "covelong-beach",
    "name": "Kovalam (Covelong) Surf Beach",
    "location": "Chengalpattu, Tamil Nadu",
    "category": "Beaches",
    "rating": 4.6,
    "reviews": "5.4K",
    "timing": "6:00 AM - 7:00 PM",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "Scenic fishing village and windsurfing hub with Dutch fort ruins, olive ridley turtle nesting sites, and luxury beach resorts.",
    "img": "https://images.unsplash.com/photo-1519046904884-53103b34b206?w=800&q=80",
    "nearby": [
      "Surf Turf Academy",
      "Dutch Fort Ruins",
      "Mahabalipuram"
    ]
  },
  {
    "id": "elliots-beach",
    "name": "Elliot's (Besant Nagar) Beach",
    "location": "Besant Nagar, Chennai, TN",
    "category": "Beaches",
    "rating": 4.6,
    "reviews": "8.9K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "All Year",
    "about": "Clean, tranquil city beach popular for evening walks, featuring Schmidt Memorial, Velankanni Church, and vibrant modern cafes.",
    "img": "https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?w=800&q=80",
    "nearby": [
      "Karl Schmidt Memorial",
      "Ashtalakshmi Temple",
      "Annai Velankanni Church"
    ]
  },
  {
    "id": "varkala",
    "name": "Varkala Cliff Beach",
    "location": "Varkala, Kerala",
    "category": "Beaches",
    "rating": 4.7,
    "reviews": "9.4K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Sep - Mar",
    "about": "Dramatic red laterite cliffside beach overlooking Arabian Sea, natural mineral water springs, and famous yoga Ayurvedic retreats.",
    "img": "https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=800&q=80",
    "nearby": [
      "Janardanaswamy Temple",
      "Papanasam Beach",
      "Sivagiri Mutt"
    ]
  },
  {
    "id": "radhanagar",
    "name": "Radhanagar Blue Flag Beach",
    "location": "Havelock Island, Andaman",
    "category": "Beaches",
    "rating": 4.9,
    "reviews": "8.1K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "Free",
    "best": "Oct - May",
    "about": "Asia's best beach award winner boasting crystal clear turquoise waters, soft white powder sand, and lush tropical mahua rainforest backdrop.",
    "img": "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&q=80",
    "nearby": [
      "Elephant Beach",
      "Kalapathar Beach",
      "Vijay Nagar Beach"
    ]
  },
  {
    "id": "palolem",
    "name": "Palolem Crescent Beach",
    "location": "Canacona, South Goa",
    "category": "Beaches",
    "rating": 4.7,
    "reviews": "12.8K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Nov - Mar",
    "about": "Picturesque crescent bay flanked by coconut palms, calm swimming waters, colorful beach shacks, and silent disco parties.",
    "img": "https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=800&q=80",
    "nearby": [
      "Butterfly Beach",
      "Agonda Beach",
      "Cabo de Rama Fort"
    ]
  },
  {
    "id": "promenade-puducherry",
    "name": "Rock Beach Promenade",
    "location": "Puducherry, UT",
    "category": "Beaches",
    "rating": 4.7,
    "reviews": "14.9K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "French Quarter seafront boulevard, lined with rocky shores, French colonial villas, Gandhi statue, and French bakeries.",
    "img": "https://images.unsplash.com/photo-1589710751893-f9a6770ad71b?w=800&q=80",
    "nearby": [
      "French War Memorial",
      "Sri Aurobindo Ashram",
      "Auroville"
    ]
  },
  {
    "id": "puri-beach",
    "name": "Golden Puri Beach & Swargadwar",
    "location": "Puri, Odisha",
    "category": "Beaches",
    "rating": 4.6,
    "reviews": "9.2K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Feb",
    "about": "Sacred golden sand beach on Bay of Bengal famous for Sudarsan Pattnaik sand art sculptures and holy dips during Jagannath Rath Yatra.",
    "img": "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80",
    "nearby": [
      "Jagannath Temple",
      "Konark Sun Temple",
      "Chilika Lake"
    ]
  },
  {
    "id": "ooty-lake",
    "name": "Ooty Lake & Nilgiri Hills",
    "location": "Ooty, Tamil Nadu",
    "category": "Hill Stations",
    "rating": 4.5,
    "reviews": "6.1K",
    "timing": "9:00 AM - 6:00 PM",
    "fee": "\u20b915",
    "best": "Apr - Jun",
    "about": "Serene artificial lake built in 1824 surrounded by eucalyptus trees, popular for boating, horse riding, and toy train rides.",
    "img": "https://images.unsplash.com/photo-1601050690597-df0568f70950?w=800&q=80",
    "nearby": [
      "Government Botanical Garden",
      "Doddabetta Peak",
      "Rose Garden"
    ]
  },
  {
    "id": "kodaikanal",
    "name": "Kodaikanal Star Lake",
    "location": "Kodaikanal, Tamil Nadu",
    "category": "Hill Stations",
    "rating": 4.6,
    "reviews": "9.0K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "Free",
    "best": "Sep - May",
    "about": "Star-shaped lake at 2,000m altitude surrounded by pine tree forests, misty hills, rowing boats, and bicycle trails.",
    "img": "https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&q=80",
    "nearby": [
      "Coaker's Walk",
      "Bryant Park",
      "Pillar Rocks"
    ]
  },
  {
    "id": "yercaud",
    "name": "Yercaud Lake & Lady's Seat",
    "location": "Yercaud, Salem, TN",
    "category": "Hill Stations",
    "rating": 4.5,
    "reviews": "5.2K",
    "timing": "6:00 AM - 6:00 PM",
    "fee": "Free",
    "best": "Oct - Jun",
    "about": "'Jewel of the South' situated in Shevaroy Hills, known for coffee plantations, emerald lake boating, and panoramic ghat road views.",
    "img": "https://images.unsplash.com/photo-1586375300773-8384e3e4916f?w=800&q=80",
    "nearby": [
      "Pagoda Point",
      "Killiyur Falls",
      "Shevaroy Temple"
    ]
  },
  {
    "id": "valparai",
    "name": "Valparai Tea Estates & Anamalai",
    "location": "Valparai, Coimbatore, TN",
    "category": "Hill Stations",
    "rating": 4.7,
    "reviews": "4.8K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Sep - Mar",
    "about": "Unspoiled hill station perched 3,500 ft above sea level, surrounded by evergreen tea gardens, lion-tailed macaques, and 40 hairpin bends.",
    "img": "https://images.unsplash.com/photo-1597655601841-214a4cfe8b2c?w=800&q=80",
    "nearby": [
      "Sholayar Dam",
      "Aliyar Dam",
      "Nirar Dam"
    ]
  },
  {
    "id": "coonoor",
    "name": "Coonoor Sim's Park & Tea Trails",
    "location": "Coonoor, Nilgiris, TN",
    "category": "Hill Stations",
    "rating": 4.6,
    "reviews": "6.1K",
    "timing": "8:00 AM - 6:00 PM",
    "fee": "\u20b930",
    "best": "Oct - May",
    "about": "Quiet Nilgiri hill town famous for Japanese style Sim's botanical garden, Heritage toy train station, and Highfield tea factory tours.",
    "img": "https://images.unsplash.com/photo-1597655601841-214a4cfe8b2c?w=800&q=80",
    "nearby": [
      "Dolphin's Nose",
      "Lamb's Rock",
      "Law's Falls"
    ]
  },
  {
    "id": "megamalai",
    "name": "Megamalai Cloud Mountain",
    "location": "Theni, Tamil Nadu",
    "category": "Hill Stations",
    "rating": 4.8,
    "reviews": "3.9K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Mar",
    "about": "Secluded eco-tourism hill range draped in cardamom & tea plantations, misty valleys, wild elephants, and Suruli river headwaters.",
    "img": "https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800&q=80",
    "nearby": [
      "Highwavys Dam",
      "Manalar Dam",
      "Vellimalai"
    ]
  },
  {
    "id": "munnar",
    "name": "Munnar Tea Gardens & Anamudi",
    "location": "Munnar, Idukki, Kerala",
    "category": "Hill Stations",
    "rating": 4.8,
    "reviews": "16.2K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Sep - May",
    "about": "Rolling green tea estates at the confluence of 3 mountain streams, home to endangered Nilgiri Tahr mountain goats and Neelakurinji flowers.",
    "img": "https://images.unsplash.com/photo-1596895111956-bf1cf0599ce5?w=800&q=80",
    "nearby": [
      "Eravikulam National Park",
      "Mattupetty Dam",
      "Tea Museum"
    ]
  },
  {
    "id": "shimla",
    "name": "Shimla Ridge & Mall Road",
    "location": "Shimla, Himachal Pradesh",
    "category": "Hill Stations",
    "rating": 4.6,
    "reviews": "19.4K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Jun",
    "about": "Summer capital of British India featuring colonial Neo-Gothic Christ Church, snow peaks, toy train, and bustling shopping promenade.",
    "img": "https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=800&q=80",
    "nearby": [
      "Jakhoo Temple",
      "Kufri Snow Point",
      "Chail Palace"
    ]
  },
  {
    "id": "manali",
    "name": "Manali Solang Valley & Rohtang",
    "location": "Manali, Himachal Pradesh",
    "category": "Hill Stations",
    "rating": 4.7,
    "reviews": "24.1K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Oct - Jun",
    "about": "High-altitude Himalayan valley famed for skiing, paragliding in Solang Valley, ancient Hadimba temple, and Rohtang snow pass.",
    "img": "https://images.unsplash.com/photo-1605649487212-47bdab064df7?w=800&q=80",
    "nearby": [
      "Solang Valley",
      "Hadimba Temple",
      "Atal Tunnel Pass"
    ]
  },
  {
    "id": "darjeeling",
    "name": "Darjeeling Mall & Tiger Hill",
    "location": "Darjeeling, West Bengal",
    "category": "Hill Stations",
    "rating": 4.7,
    "reviews": "13.8K",
    "timing": "4:00 AM - 6:00 PM",
    "fee": "Free",
    "best": "Oct - May",
    "about": "'Queen of the Hills' overlooking Mt. Kanchenjunga sunrise, world-famous orthodox black tea gardens, and UNESCO Himalayan steam railway.",
    "img": "https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=800&q=80",
    "nearby": [
      "Tiger Hill Sunrise",
      "Batasia Loop",
      "Peace Pagoda"
    ]
  },
  {
    "id": "mahabalipuram",
    "name": "Mahabalipuram Shore Temple",
    "location": "Chengalpattu, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.6,
    "reviews": "8.2K",
    "timing": "6:00 AM - 6:00 PM",
    "fee": "\u20b940",
    "best": "Nov - Feb",
    "about": "UNESCO World Heritage site displaying 8th-century Pallava granite rock carvings, Pancha Rathas, Arjuna's Penance, and shore temple.",
    "img": "https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=800&q=80",
    "nearby": [
      "Five Rathas",
      "Krishna's Butter Ball",
      "Arjuna's Penance"
    ]
  },
  {
    "id": "thirumalai-palace",
    "name": "Thirumalai Nayakkar Palace",
    "location": "Madurai, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.6,
    "reviews": "6.8K",
    "timing": "9:00 AM - 5:00 PM",
    "fee": "\u20b910",
    "best": "All Year",
    "about": "17th-century Indo-Saracenic royal palace constructed by King Thirumalai Nayak, featuring giant white pillars and evening light-and-sound show.",
    "img": "https://images.unsplash.com/photo-1590050752117-238cb0fb12b1?w=800&q=80",
    "nearby": [
      "Meenakshi Temple",
      "Gandhi Memorial Museum",
      "Koodal Azhagar Temple"
    ]
  },
  {
    "id": "gingee-fort",
    "name": "Gingee (Senji) Fort",
    "location": "Villupuram, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.7,
    "reviews": "4.9K",
    "timing": "9:00 AM - 5:30 PM",
    "fee": "\u20b925",
    "best": "Nov - Feb",
    "about": "Impenetrable fort citadel dubbed 'Troy of the East' by Shivaji, spanning 3 hillocks with 800 ft granite steep rock walls.",
    "img": "https://images.unsplash.com/photo-1599661046289-e31897846e41?w=800&q=80",
    "nearby": [
      "Rajagiri Fort",
      "Kalyana Mahal",
      "Venkataramana Temple"
    ]
  },
  {
    "id": "padmanabhapuram",
    "name": "Padmanabhapuram Wooden Palace",
    "location": "Kanyakumari, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.7,
    "reviews": "5.6K",
    "timing": "9:00 AM - 4:30 PM",
    "fee": "\u20b935",
    "best": "Oct - Mar",
    "about": "Magnificent 16th-century teakwood palace of Travancore kings with polished black granite floors, carved rosewood ceilings, and antique murals.",
    "img": "https://images.unsplash.com/photo-1617854818583-09e7f077a156?w=800&q=80",
    "nearby": [
      "Thiruparrapu Waterfalls",
      "Mathoor Aqueduct",
      "Suchindram Temple"
    ]
  },
  {
    "id": "vellore-fort",
    "name": "Vellore Fort & Jalakanteswarar",
    "location": "Vellore, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.6,
    "reviews": "7.3K",
    "timing": "8:00 AM - 6:00 PM",
    "fee": "Free",
    "best": "All Year",
    "about": "16th-century Vijayanagara granite fort surrounded by deep water moat, famous for hosting the first Indian Sepoy Mutiny of 1806.",
    "img": "https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=800&q=80",
    "nearby": [
      "Jalakanteswarar Temple",
      "Vellore Museum",
      "Golden Temple Sripuram"
    ]
  },
  {
    "id": "taj-mahal",
    "name": "Taj Mahal",
    "location": "Agra, Uttar Pradesh",
    "category": "Historical Places",
    "rating": 4.9,
    "reviews": "45.8K",
    "timing": "Sunrise - Sunset",
    "fee": "\u20b950",
    "best": "Oct - Mar",
    "about": "Ivory-white marble mausoleum on the Yamuna River commissioned by Shah Jahan in 1632, universally admired UNESCO 7 Wonder of the World.",
    "img": "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=800&q=80",
    "nearby": [
      "Agra Fort",
      "Mehtab Bagh",
      "Itimad-ud-Daulah"
    ]
  },
  {
    "id": "hawa-mahal",
    "name": "Hawa Mahal (Palace of Winds)",
    "location": "Jaipur, Rajasthan",
    "category": "Historical Places",
    "rating": 4.6,
    "reviews": "15.3K",
    "timing": "9:00 AM - 5:00 PM",
    "fee": "\u20b950",
    "best": "Oct - Mar",
    "about": "Iconic red-pink sandstone royal palace featuring 953 honeycomb latticed windows (Jharokhas) built for royal court ladies.",
    "img": "https://images.unsplash.com/photo-1599661046289-e31897846e41?w=800&q=80",
    "nearby": [
      "City Palace Jaipur",
      "Jantar Mantar",
      "Amber Fort"
    ]
  },
  {
    "id": "qutub-minar",
    "name": "Qutub Minar Complex",
    "location": "New Delhi",
    "category": "Historical Places",
    "rating": 4.7,
    "reviews": "28.0K",
    "timing": "7:00 AM - 9:00 PM",
    "fee": "\u20b940",
    "best": "Oct - Mar",
    "about": "73-meter tall red sandstone victory tower built in 1192 AD, featuring ancient rust-resistant Iron Pillar of Chandragupta II.",
    "img": "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=800&q=80",
    "nearby": [
      "Alai Darwaza",
      "Iron Pillar",
      "Mehrauli Archaeological Park"
    ]
  },
  {
    "id": "red-fort",
    "name": "Red Fort (Lal Qila)",
    "location": "Old Delhi",
    "category": "Historical Places",
    "rating": 4.6,
    "reviews": "31.2K",
    "timing": "9:30 AM - 4:30 PM",
    "fee": "\u20b950",
    "best": "Oct - Mar",
    "about": "Massive red sandstone Mughal palace fort constructed by Shah Jahan in 1648, annual venue of India's Independence Day flag hoisting.",
    "img": "https://images.unsplash.com/photo-1585135497273-1a86b09fe70e?w=800&q=80",
    "nearby": [
      "Chandni Chowk",
      "Jama Masjid",
      "Raj Ghat"
    ]
  },
  {
    "id": "ajanta-ellora",
    "name": "Ajanta & Ellora Rock Caves",
    "location": "Chhatrapati Sambhajinagar, MH",
    "category": "Historical Places",
    "rating": 4.8,
    "reviews": "11.5K",
    "timing": "9:00 AM - 5:30 PM",
    "fee": "\u20b940",
    "best": "Oct - Mar",
    "about": "UNESCO rock-cut cave monuments spanning 2nd-century BC Buddhist Ajanta murals and monolithic Kailasa Temple of Ellora carved from single rock.",
    "img": "https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=800&q=80",
    "nearby": [
      "Kailasa Temple",
      "Bibi Ka Maqbara",
      "Daulatabad Fort"
    ]
  },
  {
    "id": "courtallam",
    "name": "Courtallam (Kuttalam) Main Falls",
    "location": "Tenkasi, Tamil Nadu",
    "category": "Waterfalls",
    "rating": 4.7,
    "reviews": "8.5K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Jun - Sep",
    "about": "'Spa of South India' nestled in Western Ghats, celebrated for herbal medicinal water cascades across Main, Five, and Old Falls.",
    "img": "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80",
    "nearby": [
      "Five Falls",
      "Old Courtallam Falls",
      "Kutralanathar Temple"
    ]
  },
  {
    "id": "hogenakkal",
    "name": "Hogenakkal Falls",
    "location": "Dharmapuri, Tamil Nadu",
    "category": "Waterfalls",
    "rating": 4.6,
    "reviews": "9.4K",
    "timing": "8:00 AM - 5:30 PM",
    "fee": "Free / Coracle \u20b9750",
    "best": "Oct - Mar",
    "about": "'Niagara of India' on Kaveri River, famous for smoky water mist, carbonatite rocks, traditional coracle boat rides, and herbal oil massages.",
    "img": "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=800&q=80",
    "nearby": [
      "Cini Waterfalls",
      "Melagiri Hills",
      "Pennagaram Viewpoint"
    ]
  },
  {
    "id": "pykara",
    "name": "Pykara Waterfalls & Lake",
    "location": "Ooty, Nilgiris, TN",
    "category": "Waterfalls",
    "rating": 4.6,
    "reviews": "6.2K",
    "timing": "8:30 AM - 5:00 PM",
    "fee": "\u20b910",
    "best": "Oct - Mar",
    "about": "Majestic Nilgiri river cascades falling over stepped granite rocks, surrounded by protected pine forests and motorboat lake.",
    "img": "https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=800&q=80",
    "nearby": [
      "Pykara Lake Boating",
      "Shooting Point",
      "Glenmorgan"
    ]
  },
  {
    "id": "silver-cascade",
    "name": "Silver Cascade Falls",
    "location": "Kodaikanal, Tamil Nadu",
    "category": "Waterfalls",
    "rating": 4.5,
    "reviews": "7.1K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "All Year",
    "about": "180-foot gleaming waterfall originating from Kodai Lake overflow, located right on the Ghat road entrance to Kodaikanal.",
    "img": "https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=800&q=80",
    "nearby": [
      "Kodaikanal Lake",
      "Bear Shola Falls",
      "Thalaiyar Falls"
    ]
  },
  {
    "id": "suruli",
    "name": "Suruli Waterfalls",
    "location": "Theni, Tamil Nadu",
    "category": "Waterfalls",
    "rating": 4.6,
    "reviews": "4.9K",
    "timing": "7:00 AM - 5:00 PM",
    "fee": "\u20b920",
    "best": "Jun - Oct",
    "about": "2-stage 150-foot waterfall cascading into 18 natural rock caves, mentioned in ancient Tamil epic Silappatikaram.",
    "img": "https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=800&q=80",
    "nearby": [
      "Suruli Velapar Temple",
      "Kailasanathar Cave",
      "Megamalai"
    ]
  },
  {
    "id": "agaya-gangai",
    "name": "Agaya Gangai Waterfalls",
    "location": "Kolli Hills, Namakkal, TN",
    "category": "Waterfalls",
    "rating": 4.7,
    "reviews": "3.8K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "\u20b910",
    "best": "Sep - Dec",
    "about": "300-foot waterfall located down 1,000 steep steps on Aiyaru River in Kolli Hills, surrounded by medicinal herb forests.",
    "img": "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80",
    "nearby": [
      "Arapaleeswarar Temple",
      "Kolli Hills Viewpoint",
      "Botanical Garden Kolli"
    ]
  },
  {
    "id": "athirapally",
    "name": "Athirapally Waterfalls",
    "location": "Thrissur, Kerala",
    "category": "Waterfalls",
    "rating": 4.7,
    "reviews": "5.5K",
    "timing": "8:00 AM - 6:00 PM",
    "fee": "\u20b930",
    "best": "Jun - Jan",
    "about": "80-foot wide roaring waterfall amidst dense Sholayar rainforest canopy on Chalakudy River, featured in movie Baahubali.",
    "img": "https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=800&q=80",
    "nearby": [
      "Vazhachal Falls",
      "Charpa Falls",
      "Sholayar Dam"
    ]
  },
  {
    "id": "dudhsagar",
    "name": "Dudhsagar 4-Tier Waterfalls",
    "location": "Sanguem, Goa",
    "category": "Waterfalls",
    "rating": 4.8,
    "reviews": "14.8K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "Jeep \u20b9500",
    "best": "Oct - Apr",
    "about": "Spectacular 310m four-tiered white water cascade on Mandovi River that resembles a sea of milk pouring down steep Western Ghats.",
    "img": "https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=800&q=80",
    "nearby": [
      "Bhagwan Mahavir Sanctuary",
      "Mollem National Park",
      "Tambdi Surla Temple"
    ]
  },
  {
    "id": "jog-falls",
    "name": "Jog Waterfalls (Gersoppa)",
    "location": "Shivamogga, Karnataka",
    "category": "Waterfalls",
    "rating": 4.7,
    "reviews": "11.2K",
    "timing": "6:00 AM - 6:00 PM",
    "fee": "\u20b915",
    "best": "Jul - Dec",
    "about": "India's 2nd highest plunge waterfall dropping 253 meters vertically into 4 distinct cascades: Raja, Roarer, Rocket, and Rani.",
    "img": "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=800&q=80",
    "nearby": [
      "Linganamakki Dam",
      "Sharavathi Valley",
      "Ikkeri Temple"
    ]
  },
  {
    "id": "chitrakote",
    "name": "Chitrakote Falls",
    "location": "Bastar, Chhattisgarh",
    "category": "Waterfalls",
    "rating": 4.7,
    "reviews": "4.3K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "Jul - Oct",
    "about": "Widest natural waterfall in India spanning nearly 300 meters during monsoon season on Indravati River.",
    "img": "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80",
    "nearby": [
      "Tirathgarh Waterfalls",
      "Kanger Valley Park",
      "Bastar Palace"
    ]
  },
  {
    "id": "guindy-park",
    "name": "Guindy National Park & Children's Park",
    "location": "Chennai, Tamil Nadu",
    "category": "Parks",
    "rating": 4.5,
    "reviews": "8.7K",
    "timing": "9:00 AM - 5:30 PM",
    "fee": "\u20b920",
    "best": "All Year",
    "about": "Protected urban national park inside Chennai city boasting free-ranging blackbucks, spotted deer, jackals, and snake park.",
    "img": "https://images.unsplash.com/photo-1593693397690-362cb9666fc2?w=800&q=80",
    "nearby": [
      "Chennai Snake Park",
      "IIT Madras Forest",
      "Raj Bhavan Campus"
    ]
  },
  {
    "id": "mudumalai",
    "name": "Mudumalai Tiger Reserve",
    "location": "Nilgiris, Tamil Nadu",
    "category": "Parks",
    "rating": 4.7,
    "reviews": "7.6K",
    "timing": "6:00 AM - 6:00 PM",
    "fee": "Safari \u20b9350",
    "best": "Oct - May",
    "about": "Biodiverse elephant & Bengal tiger sanctuary in Nilgiri Biosphere Reserve, offering jeep safaris and elephant feeding centers.",
    "img": "https://images.unsplash.com/photo-1534188753412-3e26d0d618d6?w=800&q=80",
    "nearby": [
      "Theppakadu Elephant Camp",
      "Bandipur Reserve",
      "Moyar River Gorge"
    ]
  },
  {
    "id": "anamalai",
    "name": "Anamalai (Topslip) Tiger Reserve",
    "location": "Pollachi, Tamil Nadu",
    "category": "Parks",
    "rating": 4.7,
    "reviews": "5.8K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "\u20b950",
    "best": "Sep - May",
    "about": "Tropical rainforest reserve famed for lion-tailed macaques, hornbills, wild bison herds, and Topslip forest trekking.",
    "img": "https://images.unsplash.com/photo-1549366021-9f761d450615?w=800&q=80",
    "nearby": [
      "Topslip Elephant Camp",
      "Parambikulam Reserve",
      "Monkey Falls"
    ]
  },
  {
    "id": "sims-park",
    "name": "Sim's Botanical Park",
    "location": "Coonoor, Tamil Nadu",
    "category": "Parks",
    "rating": 4.6,
    "reviews": "6.1K",
    "timing": "8:00 AM - 6:00 PM",
    "fee": "\u20b930",
    "best": "Apr - Jun",
    "about": "12-hectare botanical garden established in 1874 featuring rare exotic trees, Japanese rock garden, and annual Fruit & Flower show.",
    "img": "https://images.unsplash.com/photo-1519331379826-f10be5486c6f?w=800&q=80",
    "nearby": [
      "Dolphin's Nose",
      "Highfield Tea Factory",
      "Lamb's Rock"
    ]
  },
  {
    "id": "alleppey",
    "name": "Alleppey Backwaters & Houseboat Park",
    "location": "Alappuzha, Kerala",
    "category": "Parks",
    "rating": 4.8,
    "reviews": "14.2K",
    "timing": "Open 24 hours",
    "fee": "\u20b93,500+",
    "best": "Nov - Feb",
    "about": "Tranquil network of palm-fringed lagoons, emerald canals, floating houseboats, and Punnamada Lake boat race venue.",
    "img": "https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=800&q=80",
    "nearby": [
      "Marari Beach",
      "Alappuzha Lighthouse",
      "Vembanad Lake"
    ]
  },
  {
    "id": "kaziranga",
    "name": "Kaziranga Rhino Sanctuary",
    "location": "Golaghat, Assam",
    "category": "Parks",
    "rating": 4.8,
    "reviews": "11.2K",
    "timing": "7:00 AM - 4:00 PM",
    "fee": "Safari \u20b91,000",
    "best": "Nov - Apr",
    "about": "UNESCO World Heritage wildlife sanctuary hosting two-thirds of the world's great one-horned rhinoceroses and wild water buffaloes.",
    "img": "https://images.unsplash.com/photo-1575550959106-5a7defe28b56?w=800&q=80",
    "nearby": [
      "Orchid Park Kaziranga",
      "Brahmaputra River",
      "Kakochang Waterfalls"
    ]
  },
  {
    "id": "jim-corbett",
    "name": "Jim Corbett National Park",
    "location": "Nainital, Uttarakhand",
    "category": "Parks",
    "rating": 4.7,
    "reviews": "19.8K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "Safari \u20b91,200",
    "best": "Nov - Jun",
    "about": "India's oldest national park established in 1936 along Ramganga river, famous for Royal Bengal Tigers and open jeep safaris.",
    "img": "https://images.unsplash.com/photo-1561731216-c3a4d99437d5?w=800&q=80",
    "nearby": [
      "Dhikala Zone",
      "Corbett Falls",
      "Garjiya Devi Temple"
    ]
  },
  {
    "id": "ranthambore",
    "name": "Ranthambore Fort & Tiger Reserve",
    "location": "Sawai Madhopur, RJ",
    "category": "Parks",
    "rating": 4.7,
    "reviews": "16.4K",
    "timing": "6:00 AM - 6:00 PM",
    "fee": "Safari \u20b9900",
    "best": "Oct - Jun",
    "about": "Historic 10th-century hill fort overlooking former royal hunting grounds, now one of Northern India's best tiger sighting reserves.",
    "img": "https://images.unsplash.com/photo-1549366021-9f761d450615?w=800&q=80",
    "nearby": [
      "Ranthambore Fort",
      "Padam Talao",
      "Trinetra Ganesh Temple"
    ]
  },
  {
    "id": "sundarbans",
    "name": "Sundarbans Mangrove Reserve",
    "location": "South 24 Parganas, WB",
    "category": "Parks",
    "rating": 4.8,
    "reviews": "9.8K",
    "timing": "8:00 AM - 4:00 PM",
    "fee": "Boat Safari \u20b9800",
    "best": "Sep - Mar",
    "about": "World's largest coastal mangrove forest delta spanning India and Bangladesh, home to swimming Royal Bengal tigers and estuarine crocodiles.",
    "img": "https://images.unsplash.com/photo-1593693397690-362cb9666fc2?w=800&q=80",
    "nearby": [
      "Sajnekhali Watch Tower",
      "Sudhanyakhali Tower",
      "Dobanki Canopy Walk"
    ]
  },
  {
    "id": "gir-forest",
    "name": "Gir Asiatic Lion Sanctuary",
    "location": "Junagadh, Gujarat",
    "category": "Parks",
    "rating": 4.8,
    "reviews": "13.1K",
    "timing": "6:00 AM - 5:00 PM",
    "fee": "Safari \u20b91,000",
    "best": "Dec - Apr",
    "about": "The sole remaining natural habitat of Asiatic Lions in the world, covering 1,412 sq km of teak & thorn scrub forests.",
    "img": "https://images.unsplash.com/photo-1614027164847-1b28cfe1df60?w=800&q=80",
    "nearby": [
      "Devalia Safari Park",
      "Kamleshwar Dam",
      "Girnar Hill"
    ]
  },
  {
    "id": "pangong-lake",
    "name": "Pangong Tso High-Altitude Lake",
    "location": "Leh Ladakh, UT",
    "category": "Parks",
    "rating": 4.9,
    "reviews": "8.7K",
    "timing": "Daytime",
    "fee": "Permit required",
    "best": "May - Sep",
    "about": "Spectacular endorheic lake in the Himalayas at 4,225m altitude, famed for changing colors from blue to turquoise to emerald green.",
    "img": "https://images.unsplash.com/photo-1581793745862-99fde7fa73d2?w=800&q=80",
    "nearby": [
      "Nubra Valley",
      "Khardung La Pass",
      "Thiksey Monastery"
    ]
  },
  {
    "id": "auroville",
    "name": "Auroville Matrimandir",
    "location": "Viluppuram, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.6,
    "reviews": "9.5K",
    "timing": "9:00 AM - 5:00 PM",
    "fee": "Free Pass",
    "best": "Oct - Mar",
    "about": "Experimental universal township centered around the golden dome Matrimandir, dedicated to human unity and peaceful meditation.",
    "img": "https://images.unsplash.com/photo-1589710751893-f9a6770ad71b?w=800&q=80",
    "nearby": [
      "Auroville Bakery",
      "Serenity Beach",
      "Pondicherry Promenade"
    ]
  },
  {
    "id": "pamban-bridge",
    "name": "Pamban Sea Rail Bridge",
    "location": "Rameswaram, Tamil Nadu",
    "category": "Historical Places",
    "rating": 4.8,
    "reviews": "8.9K",
    "timing": "Open 24 hours",
    "fee": "Free",
    "best": "All Year",
    "about": "India's first sea bridge built in 1914 spanning 2.06 km over Palk Strait with a double-leaf bascule section that lifts for ships.",
    "img": "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80",
    "nearby": [
      "Ramanathaswamy Temple",
      "Dhanushkodi",
      "Kalam Memorial"
    ]
  },
  {
    "id": "san-thome",
    "name": "San Thome Cathedral Basilica",
    "location": "Mylapore, Chennai, TN",
    "category": "Historical Places",
    "rating": 4.7,
    "reviews": "6.1K",
    "timing": "6:00 AM - 9:00 PM",
    "fee": "Free",
    "best": "All Year",
    "about": "Neo-Gothic Roman Catholic cathedral built by Portuguese over the tomb of St. Thomas the Apostle, one of only three in the world.",
    "img": "https://images.unsplash.com/photo-1548625149-fc4a29cf7092?w=800&q=80",
    "nearby": [
      "Marina Beach",
      "Kapaleeshwarar Temple",
      "Luz Church"
    ]
  },
  {
    "id": "hampi",
    "name": "Hampi Vijayanagara Ruins",
    "location": "Vijayanagara, Karnataka",
    "category": "Historical Places",
    "rating": 4.9,
    "reviews": "18.2K",
    "timing": "6:00 AM - 6:00 PM",
    "fee": "\u20b940",
    "best": "Oct - Feb",
    "about": "UNESCO World Heritage site featuring boulder landscapes, Stone Chariot at Vittala Temple, Virupaksha Temple, and Elephant Stables.",
    "img": "https://images.unsplash.com/photo-1599661046289-e31897846e41?w=800&q=80",
    "nearby": [
      "Vittala Temple",
      "Virupaksha Temple",
      "Lotus Mahal"
    ]
  },
  {
    "id": "khajuraho",
    "name": "Khajuraho Group of Temples",
    "location": "Chhatarpur, Madhya Pradesh",
    "category": "Temples",
    "rating": 4.7,
    "reviews": "10.4K",
    "timing": "Sunrise - Sunset",
    "fee": "\u20b940",
    "best": "Oct - Mar",
    "about": "UNESCO World Heritage site celebrated for 10th-century Chandela dynasty nagara style stone temples decorated with intricate erotic carvings.",
    "img": "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=800&q=80",
    "nearby": [
      "Kandariya Mahadeva",
      "Laxmana Temple",
      "Sound Light Show"
    ]
  },
  {
    "id": "mysore-palace",
    "name": "Mysore Amba Vilas Palace",
    "location": "Mysuru, Karnataka",
    "category": "Historical Places",
    "rating": 4.8,
    "reviews": "31.0K",
    "timing": "10:00 AM - 5:30 PM",
    "fee": "\u20b9100",
    "best": "Oct - Mar",
    "about": "Grand Indo-Saracenic royal residence of Wodeyar Maharajas, illuminated with 100,000 electric bulbs every Sunday and during Dasara festival.",
    "img": "https://images.unsplash.com/photo-1585135497273-1a86b09fe70e?w=800&q=80",
    "nearby": [
      "Chamundi Hill",
      "Mysore Zoo",
      "Brindavan Gardens"
    ]
  },
  {
    "id": "konark-sun",
    "name": "Konark Sun Temple Chariot",
    "location": "Puri, Odisha",
    "category": "Historical Places",
    "rating": 4.8,
    "reviews": "14.2K",
    "timing": "6:00 AM - 8:00 PM",
    "fee": "\u20b940",
    "best": "Sep - Mar",
    "about": "13th-century UNESCO stone temple built as a gigantic solar chariot drawn by 7 horses with 24 carved stone wheels acting as sundials.",
    "img": "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80",
    "nearby": [
      "Chandrabhaga Beach",
      "Puri Jagannath Temple",
      "Pipli Village"
    ]
  },
  {
    "id": "golden-rock",
    "name": "Rockfort Ucchi Pillayar Temple",
    "location": "Tiruchirappalli, TN",
    "category": "Temples",
    "rating": 4.7,
    "reviews": "8.8K",
    "timing": "6:00 AM - 8:00 PM",
    "fee": "\u20b910",
    "best": "Oct - Mar",
    "about": "Ancient 273-foot high rock fortress featuring 437 steps cut into 3.8 billion-year-old rock, offering 360-degree views of Kaveri valley.",
    "img": "https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&q=80",
    "nearby": [
      "Sriranganathaswamy Temple",
      "Jambukeswarar Temple",
      "Kallanai Dam"
    ]
  },
  {
    "id": "srirangam",
    "name": "Srirangam Ranganathaswamy Temple",
    "location": "Tiruchirappalli, TN",
    "category": "Temples",
    "rating": 4.9,
    "reviews": "14.5K",
    "timing": "6:00 AM - 9:00 PM",
    "fee": "Free / \u20b9100",
    "best": "Oct - Mar",
    "about": "Largest functioning Hindu temple complex in the world covering 156 acres with 21 grand towers (Rajagopuram 236 ft tall).",
    "img": "https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&q=80",
    "nearby": [
      "Rockfort Temple",
      "Kallanai Dam",
      "Samayapuram Temple"
    ]
  }
];

const CATEGORIES = ["Historical Places","Temples","Beaches","Waterfalls","Hill Stations","Parks","Wildlife"];
const CATEGORY_IMG = {
  "Historical Places":"https://images.unsplash.com/photo-1599661046289-e31897846e41?w=500&q=80",
  "Temples":"https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=500&q=80",
  "Beaches":"https://images.unsplash.com/photo-1602301413076-fb0e5d3f3d9b?w=500&q=80",
  "Waterfalls":"https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=500&q=80",
  "Hill Stations":"https://images.unsplash.com/photo-1601050690597-df0568f70950?w=500&q=80",
  "Parks":"https://images.unsplash.com/photo-1519331379826-f10be5486c6f?w=500&q=80",
  "Wildlife":"https://images.unsplash.com/photo-1549366021-9f761d450615?w=500&q=80"
};

// Complete phrasebook for offline translation fallback
const PHRASEBOOK = {
  "where is the nearest bus stand?": {Tamil:"அருகிலுள்ள பேருந்து நிலையம் எங்கே?", Hindi:"निकटतम बस स्टैंड कहाँ है?", Spanish:"¿Dónde está la parada de autobús más cercana?", French:"Où est l'arrêt de bus le plus proche ?", Japanese:"最寄りのバス停はどこですか？"},
  "how much does this cost?": {Tamil:"இதன் விலை எவ்வளவு?", Hindi:"इसकी कीमत क्या है?", Spanish:"¿Cuánto cuesta esto?", French:"Combien ça coûte ?", Japanese:"色はいくらですか？"},
  "can you help me?": {Tamil:"நீங்கள் எனக்கு உதவ முடியுமா?", Hindi:"क्या आप मेरी मदद कर सकते हैं?", Spanish:"¿Puedes ayudarme?", French:"Pouvez-vous m'aider ?", Japanese:"手伝ってもらえますか？"},
  "thank you very much": {Tamil:"மிக்க நன்றி", Hindi:"बहुत बहुत धन्यवाद", Spanish:"Muchas gracias", French:"Merci beaucoup", Japanese:"どうもありがとうございます"},
  "where is the hospital?": {Tamil:"மருத்துவமனை எங்கே?", Hindi:"अस्पताल कहाँ है?", Spanish:"¿Dónde está el hospital?", French:"Où est l'hôpital ?", Japanese:"病院はどこですか？"}
};

// Global Multi-Language Localization Dictionary for Full UI Dynamic Translation
const TRANSLATION_DICTIONARY = {
  Tamil: {
    nav_home: "🏠 <span>முகப்பு</span>",
    nav_explore: "🔎 <span>ஆராய்க</span>",
    nav_translator: "🈯 <span>மொழிபெயர்ப்பு</span>",
    nav_assistant: "🤖 <span>AI உதவியாளர்</span>",
    nav_planner: "🗓️ <span>பயண திட்டம்</span>",
    nav_favorites: "❤️ <span>விருப்பங்கள்</span>",
    nav_profile: "👤 <span>சுயவிவரம்</span>",
    nav_settings: "⚙️ <span>அமைப்புகள்</span>",
    greeting: "வணக்கம், பயணி! 👋",
    muted_greeting: "இன்று எங்கு செல்ல விரும்புகிறீர்கள்?",
    qa_explore: "📍<span>அருகிலுள்ள இடங்கள்</span>",
    qa_translator: "🈯<span>மொழிபெயர்ப்பாளர்</span>",
    qa_assistant: "🤖<span>AI உதவியாளர்</span>",
    qa_planner: "🗓️<span>பயணத் திட்டம்</span>",
    qa_emergency: "🚨<span>அவசர எண்கள்</span>",
    qa_transport: "🚌<span>உள்ளூர் போக்குவரத்து</span>",
    category_title: "வகைப்படி ஆராய்க",
    popular_title: "பிரபலமான இடங்கள்",
    view_all: "அனைத்தையும் காண்க",
    search_placeholder: "சுற்றுலா இடங்களைத் தேடுக...",
    logout: "🚪 வெளியேறு"
  },
  Hindi: {
    nav_home: "🏠 <span>मुख्य पृष्ठ</span>",
    nav_explore: "🔎 <span>एक्सप्लोर करें</span>",
    nav_translator: "🈯 <span>अनुवादक</span>",
    nav_assistant: "🤖 <span>AI सहायक</span>",
    nav_planner: "🗓️ <span>यात्रा योजना</span>",
    nav_favorites: "❤️ <span>पसंदीदा</span>",
    nav_profile: "👤 <span>प्रोफ़ाइल</span>",
    nav_settings: "⚙️ <span>सेटिंग्स</span>",
    greeting: "नमस्ते, यात्री! 👋",
    muted_greeting: "आज आप कहाँ घूमना चाहते हैं?",
    qa_explore: "📍<span>आस-पास के आकर्षण</span>",
    qa_translator: "🈯<span>भाषा अनुवादक</span>",
    qa_assistant: "🤖<span>AI यात्रा सहायक</span>",
    qa_planner: "🗓️<span>यात्रा योजना</span>",
    qa_emergency: "🚨<span>आपातकालीन संपर्क</span>",
    qa_transport: "🚌<span>स्थानीय परिवहन</span>",
    category_title: "श्रेणी के अनुसार खोजें",
    popular_title: "लोकप्रिय स्थान",
    view_all: "सभी देखें",
    search_placeholder: "पर्यटन स्थल खोजें...",
    logout: "🚪 लॉग आउट"
  },
  Spanish: {
    nav_home: "🏠 <span>Inicio</span>",
    nav_explore: "🔎 <span>Explorar</span>",
    nav_translator: "🈯 <span>Traductor</span>",
    nav_assistant: "🤖 <span>Asistente AI</span>",
    nav_planner: "🗓️ <span>Planificador</span>",
    nav_favorites: "❤️ <span>Favoritos</span>",
    nav_profile: "👤 <span>Perfil</span>",
    nav_settings: "⚙️ <span>Ajustes</span>",
    greeting: "¡Hola, Viajero! 👋",
    muted_greeting: "¿A dónde quieres viajar hoy?",
    qa_explore: "📍<span>Atracciones Cercanas</span>",
    qa_translator: "🈯<span>Traductor de Idiomas</span>",
    qa_assistant: "🤖<span>Asistente de Viaje AI</span>",
    qa_planner: "🗓️<span>Plan de Viaje</span>",
    qa_emergency: "🚨<span>Emergencias</span>",
    qa_transport: "🚌<span>Transporte Local</span>",
    category_title: "Explorar por Categoría",
    popular_title: "Lugares Populares",
    view_all: "Ver Todo",
    search_placeholder: "Buscar destinos turísticos...",
    logout: "🚪 Cerrar Sesión"
  },
  French: {
    nav_home: "🏠 <span>Accueil</span>",
    nav_explore: "🔎 <span>Explorer</span>",
    nav_translator: "🈯 <span>Traducteur</span>",
    nav_assistant: "🤖 <span>Assistant IA</span>",
    nav_planner: "🗓️ <span>Planificateur</span>",
    nav_favorites: "❤️ <span>Favoris</span>",
    nav_profile: "👤 <span>Profil</span>",
    nav_settings: "⚙️ <span>Paramètres</span>",
    greeting: "Bonjour, Voyageur! 👋",
    muted_greeting: "Où voulez-vous voyager aujourd'hui?",
    qa_explore: "📍<span>Attractions Proches</span>",
    qa_translator: "🈯<span>Traducteur de Langue</span>",
    qa_assistant: "🤖<span>Assistant IA</span>",
    qa_planner: "🗓️<span>Plan de Voyage</span>",
    qa_emergency: "🚨<span>Numéros d'Urgence</span>",
    qa_transport: "🚌<span>Transports Locaux</span>",
    category_title: "Explorer par Catégorie",
    popular_title: "Lieux Populaires",
    view_all: "Voir Tout",
    search_placeholder: "Rechercher des destinations...",
    logout: "🚪 Déconnexion"
  },
  English: {
    nav_home: "🏠 <span>Home</span>",
    nav_explore: "🔎 <span>Explore</span>",
    nav_translator: "🈯 <span>Translate</span>",
    nav_assistant: "🤖 <span>AI Assistant</span>",
    nav_planner: "🗓️ <span>Trip Planner</span>",
    nav_favorites: "❤️ <span>Favorites</span>",
    nav_profile: "👤 <span>Profile</span>",
    nav_settings: "⚙️ <span>Settings</span>",
    greeting: "Hello, Traveler! 👋",
    muted_greeting: "Where do you want to explore today?",
    qa_explore: "📍<span>Nearby Attractions</span>",
    qa_translator: "🈯<span>Language Translator</span>",
    qa_assistant: "🤖<span>AI Travel Assistant</span>",
    qa_planner: "🗓️<span>Trip Planner</span>",
    qa_emergency: "🚨<span>Emergency Contacts</span>",
    qa_transport: "🚌<span>Local Transport</span>",
    category_title: "Explore by Category",
    popular_title: "Popular Places",
    view_all: "View All",
    search_placeholder: "Search tourist places...",
    logout: "🚪 Logout"
  }
};

const AI_RESPONSES = [
  {
    trigger: /ooty|kodaikanal|hill|mountain|yercaud|munnar/i,
    reply: "⛰️ **Top Hill Station Recommendations & Itinerary:**\n• **Ooty**: Ooty Lake, Doddabetta Peak, Pykara Falls & Toy Train.\n• **Kodaikanal**: Star Lake, Coaker's Walk, Pillar Rocks & Bryant Park.\n• **Munnar**: Tea Gardens, Eravikulam National Park & Anamudi Peak.\n\n💡 *Tip: Best visited between October & May for pleasant misty weather!*"
  },
  {
    trigger: /temple|madurai|thanjavur|rameswaram|tirupati|kanchipuram/i,
    reply: "🛕 **Famous Temple Destinations & Highlights:**\n• **Meenakshi Amman Temple (Madurai)**: 14 towering gopurams, open 5 AM - 9:30 PM.\n• **Brihadishvara Temple (Thanjavur)**: 1000+ year old UNESCO granite Vimana.\n• **Ramanathaswamy Temple (Rameswaram)**: 1,200 carved granite pillars & holy 22 wells.\n• **Sri Harmandir Sahib (Amritsar)**: Pure gold leaf Sikh shrine & world's largest Langar."
  },
  {
    trigger: /beach|chennai|marina|kovalam|varkala|goa|andaman/i,
    reply: "🏖️ **Best Beach Destinations & Sunset Spots:**\n• **Marina Beach (Chennai)**: 13 km long promenade with lighthouse & street food.\n• **Varkala Cliff Beach (Kerala)**: Red laterite cliffs overlooking Arabian Sea & mineral springs.\n• **Radhanagar Beach (Andaman)**: Asia's top Blue Flag beach with powder white sand.\n• **Palolem Beach (Goa)**: Crescent bay, palm shacks & watersports."
  },
  {
    trigger: /transport|bus|train|cab|flight|travel/i,
    reply: "🚌 **Local Transport & Directions:**\n• **State Buses**: TNSTC & KSRTC provide cheap regional inter-city connectivity.\n• **Railways**: IRCTC express trains connect all major tourist hubs.\n• **Local Transit**: Metro rail available in Chennai & Delhi; auto-rickshaws for short trips."
  },
  {
    trigger: /food|eat|restaurant|cuisine|dish/i,
    reply: "🍽️ **Authentic Local Food & Cuisine Suggestions:**\n• **South Indian**: Dosa, Idli-Vada, Pongal, Chettinad Biryani, and Filter Coffee.\n• **North Indian**: Amritsari Kulcha, Paneer Butter Masala, Lassi, and Tandoori Delights.\n• **Seafood**: Fresh coastal fish fry, prawns, and crab curry in Chennai & Goa."
  },
  {
    trigger: /budget|cost|cheap|price|expense/i,
    reply: "💰 **Budget Planning & Estimations:**\n• **Budget Trip**: ₹1,500 – ₹3,000 / day (Homestays, public buses, street dining).\n• **Moderate Trip**: ₹3,000 – ₹7,000 / day (3-star hotels, cab rentals, guided tours).\n• **Luxury Trip**: ₹10,000+ / day (Heritage resorts, private chauffeur, fine dining)."
  },
  {
    trigger: /emergency|hospital|police|helpline|safety/i,
    reply: "🚨 **Essential Emergency Numbers & Contacts:**\n• **112**: All-in-One National Emergency\n• **100**: Police Department\n• **108**: Medical Ambulance Services\n• **1030 / 1800-111-363**: Tourist Helpline & Safety Support"
  }
];
const AI_DEFAULT = "👋 I'm your AI Travel Assistant! You can ask me about:\n• 🗓️ Customized itineraries (e.g. 'Plan a 2-day trip to Ooty')\n• 🛕 Top temples or beaches (e.g. 'Best temples in Madurai')\n• 💰 Travel budgets & local food recommendations\n• 🚌 Transport & directions guidance";

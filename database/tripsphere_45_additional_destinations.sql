-- TripSphere: 45 additional destinations (10 India + 35 international)
-- Existing six destinations are not included in this import.
-- Coordinates are decimal degrees. image_url and estimated_budget are left NULL
-- so you can add verified destination photos and budget estimates later.
-- Re-running this file will skip destinations whose slug already exists.

START TRANSACTION;

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Agra', 'India', 27.1767000, 78.0081000, 'agra', 'Heritage', 'Home to the iconic Taj Mahal and grand Mughal-era architecture.', 'Explore the Taj Mahal, Agra Fort and the rich history of the Mughal Empire.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'agra');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Jaipur', 'India', 26.9124000, 75.7873000, 'jaipur', 'Culture', 'The Pink City, known for royal palaces, forts and colourful bazaars.', 'Visit Amber Fort, Hawa Mahal and City Palace, and explore Jaipur''s lively markets.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'jaipur');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Alleppey', 'India', 9.4981000, 76.3388000, 'alleppey', 'Nature', 'A Kerala backwater escape filled with canals, houseboats and palm-lined villages.', 'Cruise the tranquil backwaters, stay on a houseboat and enjoy Kerala cuisine.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'alleppey');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Udaipur', 'India', 24.5854000, 73.7125000, 'udaipur', 'Romantic', 'A lakeside city of palaces, courtyards and romantic sunset views.', 'Discover Lake Pichola, City Palace and the old town''s atmospheric streets.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'udaipur');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Ladakh', 'India', 34.1526000, 77.5771000, 'ladakh', 'Adventure', 'A high-altitude Himalayan region of dramatic mountains, monasteries and lakes.', 'Explore Leh, Nubra Valley and Pangong Lake while allowing time to acclimatise.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'ladakh');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Darjeeling', 'India', 27.0410000, 88.2663000, 'darjeeling', 'Nature', 'A Himalayan hill town famed for tea gardens and mountain panoramas.', 'Ride the toy train, visit tea estates and enjoy views of the Kanchenjunga range.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'darjeeling');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Rishikesh', 'India', 30.0869000, 78.2676000, 'rishikesh', 'Adventure', 'A riverside Himalayan town known for yoga, rafting and spiritual retreats.', 'Walk across its suspension bridges, join a yoga session or try white-water rafting.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'rishikesh');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Andaman Islands', 'India', 11.7401000, 92.6586000, 'andaman-islands', 'Beach', 'A tropical archipelago with clear water, coral reefs and quiet beaches.', 'Enjoy island-hopping, snorkelling and beach time around Swaraj Dweep and Port Blair.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'andaman-islands');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Varanasi', 'India', 25.3176000, 82.9739000, 'varanasi', 'Culture', 'An ancient riverside city known for its ghats, temples and living traditions.', 'Experience the Ganga ghats, narrow old-city lanes and historic temples respectfully.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'varanasi');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Jaisalmer', 'India', 26.9157000, 70.9083000, 'jaisalmer', 'Desert', 'The Golden City rises from the Thar Desert with sandstone architecture and dunes.', 'Explore Jaisalmer Fort, ornate havelis and the nearby Sam Sand Dunes.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'jaisalmer');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Paris', 'France', 48.8566000, 2.3522000, 'paris', 'City', 'A celebrated city of art, architecture, cafés and iconic landmarks.', 'See the Eiffel Tower, Louvre and riverside neighbourhoods along the Seine.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'paris');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Rome', 'Italy', 41.9028000, 12.4964000, 'rome', 'Heritage', 'An open-air history book filled with ancient ruins, piazzas and Italian food.', 'Visit the Colosseum, Roman Forum, Pantheon and Vatican City.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'rome');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'London', 'United Kingdom', 51.5072000, -0.1276000, 'london', 'City', 'A global capital blending royal landmarks, museums, theatre and neighbourhood culture.', 'Explore Westminster, the South Bank, world-class museums and lively markets.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'london');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Barcelona', 'Spain', 41.3874000, 2.1686000, 'barcelona', 'Culture', 'A Mediterranean city known for Gaudí architecture, beaches and food markets.', 'Visit Sagrada Família, Park Güell and the Gothic Quarter.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'barcelona');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Prague', 'Czech Republic', 50.0755000, 14.4378000, 'prague', 'Heritage', 'A storybook city of bridges, castle views and beautifully preserved streets.', 'Walk across Charles Bridge, explore Prague Castle and the Old Town Square.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'prague');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Amsterdam', 'Netherlands', 52.3676000, 4.9041000, 'amsterdam', 'City', 'A canal-lined city with cycling culture, art museums and historic houses.', 'Explore the canal ring, Rijksmuseum and the city''s neighbourhood cafés.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'amsterdam');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Venice', 'Italy', 45.4408000, 12.3155000, 'venice', 'Romantic', 'A unique lagoon city of canals, bridges and historic Venetian architecture.', 'Discover St Mark''s Square, the Grand Canal and quieter neighbourhoods.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'venice');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Florence', 'Italy', 43.7696000, 11.2558000, 'florence', 'Art & Culture', 'The birthplace of the Renaissance, rich in art, architecture and Tuscan cuisine.', 'Visit the Duomo, Uffizi Gallery and Ponte Vecchio.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'florence');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Istanbul', 'Türkiye', 41.0082000, 28.9784000, 'istanbul', 'Culture', 'A fascinating city spanning Europe and Asia, with bazaars and historic mosques.', 'Explore Hagia Sophia, the Blue Mosque, Grand Bazaar and Bosphorus waterfront.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'istanbul');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Cappadocia', 'Türkiye', 38.6431000, 34.8289000, 'cappadocia', 'Adventure', 'A surreal landscape of fairy chimneys, cave dwellings and sunrise balloon views.', 'Discover Göreme, underground cities and the region''s distinctive valleys.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'cappadocia');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Dubai', 'United Arab Emirates', 25.2048000, 55.2708000, 'dubai', 'City', 'A modern desert metropolis known for architecture, shopping and beaches.', 'See Downtown Dubai, traditional creek districts and the desert beyond the city.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'dubai');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Abu Dhabi', 'United Arab Emirates', 24.4539000, 54.3773000, 'abu-dhabi', 'Culture', 'The UAE capital combines grand cultural landmarks, waterfronts and desert scenery.', 'Visit Sheikh Zayed Grand Mosque, Louvre Abu Dhabi and the Corniche.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'abu-dhabi');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Maldives', 'Maldives', 3.2028000, 73.2207000, 'maldives', 'Beach', 'An Indian Ocean archipelago famed for turquoise lagoons and coral islands.', 'Enjoy snorkelling, diving and relaxed island stays; check transfers between islands.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'maldives');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Phuket', 'Thailand', 7.8804000, 98.3923000, 'phuket', 'Beach', 'Thailand''s largest island offers beaches, viewpoints and access to nearby islands.', 'Explore Phuket Old Town, coastal viewpoints and boat trips to surrounding islands.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'phuket');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Bangkok', 'Thailand', 13.7563000, 100.5018000, 'bangkok', 'City', 'A vibrant capital of temples, street food, markets and river life.', 'Visit Wat Arun, the Grand Palace, riverside markets and local food streets.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'bangkok');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Singapore', 'Singapore', 1.3521000, 103.8198000, 'singapore', 'City', 'A compact city-state known for gardens, skyline views and diverse food.', 'Explore Gardens by the Bay, Marina Bay and the city''s cultural districts.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'singapore');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Kuala Lumpur', 'Malaysia', 3.1390000, 101.6869000, 'kuala-lumpur', 'City', 'Malaysia''s energetic capital mixes modern towers, food streets and heritage quarters.', 'See the Petronas Towers, Batu Caves and the markets around the old centre.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'kuala-lumpur');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Seoul', 'South Korea', 37.5665000, 126.9780000, 'seoul', 'Culture', 'A dynamic capital where royal palaces meet contemporary culture and technology.', 'Explore Gyeongbokgung, Bukchon Hanok Village and the city''s food districts.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'seoul');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Hong Kong', 'China', 22.3193000, 114.1694000, 'hong-kong', 'City', 'A dramatic harbour city known for skyline views, hiking and food culture.', 'Ride the Peak Tram, explore Victoria Harbour and discover local neighbourhoods.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'hong-kong');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Kyoto', 'Japan', 35.0116000, 135.7681000, 'kyoto', 'Culture', 'Japan''s former capital is renowned for temples, gardens and traditional streets.', 'Visit Fushimi Inari, Kiyomizu-dera and the Arashiyama bamboo grove.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'kyoto');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Osaka', 'Japan', 34.6937000, 135.5023000, 'osaka', 'Food & Culture', 'A lively Japanese city famous for street food, nightlife and welcoming energy.', 'Explore Dōtonbori, Osaka Castle and the city''s celebrated food scene.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'osaka');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Beijing', 'China', 39.9042000, 116.4074000, 'beijing', 'Heritage', 'A historic capital with imperial landmarks and access to sections of the Great Wall.', 'Discover the Forbidden City, Temple of Heaven and nearby Great Wall areas.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'beijing');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Petra', 'Jordan', 30.3285000, 35.4444000, 'petra', 'Heritage', 'An extraordinary ancient city carved into rose-coloured rock.', 'Walk through the Siq to the Treasury and explore Petra''s wider archaeological site.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'petra');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Cairo', 'Egypt', 30.0444000, 31.2357000, 'cairo', 'Heritage', 'A bustling city close to the Giza pyramids and millennia of ancient history.', 'Visit the Giza Plateau, historic Cairo and the city''s major museums.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'cairo');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Cape Town', 'South Africa', -33.9249000, 18.4241000, 'cape-town', 'Nature', 'A coastal city framed by Table Mountain, beaches and scenic wine regions.', 'Take in Table Mountain, the Cape Peninsula and the city''s waterfront.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'cape-town');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Nairobi', 'Kenya', -1.2921000, 36.8219000, 'nairobi', 'Wildlife', 'A lively East African capital with wildlife experiences close to the city.', 'Explore Nairobi National Park, museums and nearby conservation centres.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'nairobi');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Sydney', 'Australia', -33.8688000, 151.2093000, 'sydney', 'Coastal', 'An iconic harbour city with beaches, coastal walks and landmark architecture.', 'See the Opera House, Harbour Bridge, Bondi Beach and coastal walking trails.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'sydney');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Melbourne', 'Australia', -37.8136000, 144.9631000, 'melbourne', 'City', 'A creative city known for laneways, coffee, galleries and sports culture.', 'Explore the laneways, Queen Victoria Market and nearby coastal or wine regions.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'melbourne');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Queenstown', 'New Zealand', -45.0312000, 168.6626000, 'queenstown', 'Adventure', 'A lakeside adventure hub surrounded by the Southern Alps.', 'Enjoy lake views, hiking and adventure activities in the surrounding mountains.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'queenstown');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Bora Bora', 'French Polynesia', -16.5004000, -151.7415000, 'bora-bora', 'Beach', 'A South Pacific island known for its turquoise lagoon and volcanic backdrop.', 'Relax by the lagoon, snorkel coral gardens and explore the island''s viewpoints.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'bora-bora');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Rio de Janeiro', 'Brazil', -22.9068000, -43.1729000, 'rio-de-janeiro', 'Coastal', 'A vibrant Brazilian city with dramatic mountains, beaches and music.', 'Visit Sugarloaf Mountain, Christ the Redeemer and Copacabana and Ipanema beaches.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'rio-de-janeiro');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'New York City', 'United States', 40.7128000, -74.0060000, 'new-york-city', 'City', 'A global metropolis packed with iconic skyline views, museums and neighbourhoods.', 'Explore Central Park, the Metropolitan Museum of Art and the city''s diverse districts.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'new-york-city');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Vancouver', 'Canada', 49.2827000, -123.1207000, 'vancouver', 'Nature', 'A Pacific coastal city where mountains, forests and urban life meet.', 'Walk Stanley Park''s seawall, explore Granville Island and enjoy mountain views.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'vancouver');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Machu Picchu', 'Peru', -13.1631000, -72.5450000, 'machu-picchu', 'Adventure', 'A remarkable Inca citadel set high in the Andes.', 'Plan ahead for permits and transport, then explore the historic sanctuary and surrounding mountains.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'machu-picchu');

INSERT INTO destinations (name, country, latitude, longitude, slug, category, short_description, description, image_url, estimated_budget, featured)
SELECT 'Lisbon', 'Portugal', 38.7223000, -9.1393000, 'lisbon', 'City', 'A sunlit coastal capital known for tiled streets, viewpoints and historic trams.', 'Explore Alfama, Belém, riverside promenades and the city''s hilltop viewpoints.', NULL, NULL, 0
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE slug = 'lisbon');

COMMIT;

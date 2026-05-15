-- =====================================================
-- TripGenius database schema + seed data
-- Import in phpMyAdmin or: mysql -u root -p < tripgenius.sql
-- =====================================================

CREATE DATABASE IF NOT EXISTS tripgenius
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE tripgenius;

-- ---------- USERS ----------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  preferences TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@tripgenius.local',
 '$2b$10$EHordK2hNBSjFwwFtLm8o.nX/iPcTollQgFrLXv0G194BWxH77E/e',
 'admin')
ON DUPLICATE KEY UPDATE email=email;

-- ---------- CITIES ----------
CREATE TABLE IF NOT EXISTS cities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  country VARCHAR(100) DEFAULT 'India',
  best_time VARCHAR(150) DEFAULT 'October to March',
  description TEXT,
  image_url VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- ---------- PLACES ----------
CREATE TABLE IF NOT EXISTS places (
  id INT AUTO_INCREMENT PRIMARY KEY,
  city_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  category ENUM('attraction','food','adventure','temple','nightlife','hotel','shopping','nature') NOT NULL,
  description TEXT,
  cost_estimate INT DEFAULT 0,
  duration_hours DECIMAL(3,1) DEFAULT 2.0,
  latitude DECIMAL(10,6) DEFAULT NULL,
  longitude DECIMAL(10,6) DEFAULT NULL,
  budget_tier ENUM('low','medium','luxury') DEFAULT 'medium',
  FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- TRIPS ----------
CREATE TABLE IF NOT EXISTS trips (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  destination VARCHAR(100) NOT NULL,
  days INT NOT NULL,
  budget ENUM('low','medium','luxury') NOT NULL,
  travel_type ENUM('solo','family','friends','couple') NOT NULL,
  interests VARCHAR(255) DEFAULT '',
  total_cost INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- ITINERARIES ----------
CREATE TABLE IF NOT EXISTS itineraries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT NOT NULL,
  day_number INT NOT NULL,
  title VARCHAR(200),
  description TEXT,
  FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- TRIP_PLACES ----------
CREATE TABLE IF NOT EXISTS trip_places (
  id INT AUTO_INCREMENT PRIMARY KEY,
  itinerary_id INT NOT NULL,
  place_id INT NOT NULL,
  slot_order INT DEFAULT 1,
  FOREIGN KEY (itinerary_id) REFERENCES itineraries(id) ON DELETE CASCADE,
  FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- DUMMY DATA
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Goa',     'India', 'November to February', 'Beaches, nightlife, Portuguese heritage and seafood.'),
('Jaipur',  'India', 'October to March',     'Pink City of forts, palaces, and Rajasthani culture.'),
('Manali',  'India', 'March to June, Dec-Jan', 'Snow-capped mountains, adventure sports, cafes.'),
('Kerala',  'India', 'September to March',   'Backwaters, Ayurveda, hill stations and beaches.'),
('Udaipur', 'India', 'October to March',     'City of Lakes with royal palaces and romantic vibes.');

-- Goa (id=1)
INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(1,'Baga Beach','attraction','Lively beach with shacks and water sports.',200,3,15.5560,73.7519,'low'),
(1,'Fort Aguada','attraction','17th-century Portuguese fort with sea views.',50,2,15.4926,73.7740,'low'),
(1,'Dudhsagar Falls','nature','Spectacular four-tiered waterfall.',1500,6,15.3144,74.3144,'medium'),
(1,'Tito''s Lane','nightlife','Famous nightlife strip in Baga.',2000,4,15.5552,73.7536,'medium'),
(1,'Britto''s','food','Iconic seafood restaurant on the beach.',1200,1.5,15.5566,73.7505,'medium'),
(1,'Basilica of Bom Jesus','temple','UNESCO heritage church in Old Goa.',0,1.5,15.5009,73.9116,'low'),
(1,'Taj Exotica Resort','hotel','Luxury beach resort.',12000,12,15.1683,73.9285,'luxury'),
(1,'Anjuna Flea Market','shopping','Wednesday flea market with global goods.',800,3,15.5735,73.7400,'low');

-- Jaipur (id=2)
INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(2,'Amber Fort','attraction','Majestic hilltop fort with elephant rides.',200,3,26.9855,75.8513,'low'),
(2,'Hawa Mahal','attraction','Iconic palace of winds with 953 windows.',50,1,26.9239,75.8267,'low'),
(2,'City Palace','attraction','Royal residence and museum complex.',300,2.5,26.9258,75.8237,'medium'),
(2,'Chokhi Dhani','food','Rajasthani cultural village with thali.',900,3,26.7465,75.8339,'medium'),
(2,'Nahargarh Fort','adventure','Sunset views over the Pink City.',100,2,26.9374,75.8156,'low'),
(2,'Govind Dev Ji Temple','temple','Famous Krishna temple inside City Palace.',0,1,26.9277,75.8268,'low'),
(2,'Rambagh Palace','hotel','Heritage Taj luxury palace hotel.',25000,12,26.8987,75.8056,'luxury'),
(2,'Johari Bazaar','shopping','Famous for jewellery and textiles.',1500,2,26.9189,75.8267,'medium');

-- Manali (id=3)
INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(3,'Solang Valley','adventure','Paragliding, zorbing, skiing in season.',2500,5,32.3186,77.1572,'medium'),
(3,'Rohtang Pass','nature','High mountain pass with snow.',3000,8,32.3722,77.2467,'medium'),
(3,'Hadimba Temple','temple','Ancient wooden temple in cedar forest.',0,1,32.2492,77.1875,'low'),
(3,'Old Manali Cafes','food','Bohemian cafes by the river.',600,2,32.2584,77.1815,'low'),
(3,'Mall Road','shopping','Main shopping street.',500,2,32.2432,77.1892,'low'),
(3,'Beas River Rafting','adventure','White-water rafting on the Beas.',1200,3,32.1700,77.1500,'medium'),
(3,'The Himalayan','hotel','Castle-style luxury resort.',15000,12,32.2410,77.1850,'luxury'),
(3,'Johnson''s Cafe','food','Trout and continental fine dining.',1800,2,32.2456,77.1879,'medium');

-- Kerala (id=4)
INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(4,'Alleppey Backwaters','nature','Houseboat cruise through palm-fringed canals.',7000,12,9.4981,76.3388,'medium'),
(4,'Munnar Tea Gardens','nature','Rolling hills of tea plantations.',500,4,10.0889,77.0595,'low'),
(4,'Fort Kochi','attraction','Colonial old town with Chinese fishing nets.',200,3,9.9658,76.2421,'low'),
(4,'Padmanabhaswamy Temple','temple','Worlds richest Hindu temple.',0,2,8.4827,76.9437,'low'),
(4,'Kathakali Show','attraction','Classical dance-drama performance.',400,2,9.9658,76.2421,'low'),
(4,'Kumarakom Lake Resort','hotel','5-star backwater resort.',20000,12,9.6178,76.4274,'luxury'),
(4,'Thattukada Street Food','food','Local Kerala street eats.',300,1.5,8.5241,76.9366,'low');

-- Udaipur (id=5)
INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(5,'City Palace Udaipur','attraction','Largest royal complex in Rajasthan.',300,3,24.5760,73.6833,'medium'),
(5,'Lake Pichola Boat Ride','nature','Sunset boat ride past Jag Mandir.',400,1.5,24.5760,73.6798,'low'),
(5,'Jagdish Temple','temple','Indo-Aryan temple from 1651.',0,1,24.5806,73.6837,'low'),
(5,'Ambrai Restaurant','food','Lakeside dining with palace views.',1500,2,24.5780,73.6810,'medium'),
(5,'Sajjangarh Monsoon Palace','attraction','Hilltop palace with panoramic views.',150,2,24.5950,73.6450,'low'),
(5,'Taj Lake Palace','hotel','Iconic white marble palace hotel on the lake.',45000,12,24.5754,73.6800,'luxury'),
(5,'Bagore Ki Haveli','attraction','Cultural dance show every evening.',150,1.5,24.5806,73.6824,'low');


-- =====================================================
-- EXTRA 20+ DESTINATIONS FOR TRIPGENIUS
-- KEEP ABOVE CODE SAME
-- JUST ADD THIS BELOW YOUR EXISTING CODE
-- =====================================================

-- =====================================================
-- CHENNAI (id=6)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Chennai','India','November to February','Beaches, temples, food and culture.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(6,'Marina Beach','attraction','Largest urban beach in India.',100,3,13.0500,80.2824,'low'),
(6,'Kapaleeshwarar Temple','temple','Ancient Shiva temple in Mylapore.',0,2,13.0339,80.2697,'low'),
(6,'Phoenix Mall','shopping','Luxury shopping and entertainment mall.',2000,4,12.9902,80.2185,'medium'),
(6,'Dakshin Restaurant','food','Traditional South Indian fine dining.',1800,2,13.0443,80.2425,'medium'),
(6,'Elliot Beach','nature','Peaceful beach with cafes.',200,2,12.9981,80.2729,'low');

-- =====================================================
-- OOTY (id=7)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Ooty','India','October to June','Queen of hill stations.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(7,'Ooty Lake','nature','Boating and scenic lake views.',300,2,11.4064,76.6932,'low'),
(7,'Doddabetta Peak','adventure','Highest peak in Nilgiris.',150,3,11.4067,76.7350,'low'),
(7,'Tea Factory','shopping','Fresh homemade tea products.',500,2,11.4120,76.7030,'low'),
(7,'Savoy Hotel','hotel','Luxury colonial resort.',12000,12,11.4110,76.7060,'luxury'),
(7,'Homemade Chocolates Shop','food','Famous handmade chocolates.',400,1,11.4102,76.6950,'low');

-- =====================================================
-- MUMBAI (id=8)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Mumbai','India','November to February','City of dreams and nightlife.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(8,'Gateway of India','attraction','Historic monument near Arabian Sea.',0,2,18.9220,72.8347,'low'),
(8,'Marine Drive','nature','Famous queen necklace coastline.',100,3,18.9430,72.8238,'low'),
(8,'Juhu Beach','food','Street food and beach fun.',500,3,19.0988,72.8267,'low'),
(8,'Taj Mahal Palace','hotel','Luxury sea-facing hotel.',35000,12,18.9217,72.8330,'luxury'),
(8,'Colaba Causeway','shopping','Popular shopping street.',2000,3,18.9219,72.8325,'medium');

-- =====================================================
-- DELHI (id=9)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Delhi','India','October to March','Capital city with monuments and food.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(9,'India Gate','attraction','War memorial and iconic landmark.',0,2,28.6129,77.2295,'low'),
(9,'Red Fort','attraction','UNESCO Mughal fort.',500,3,28.6562,77.2410,'medium'),
(9,'Chandni Chowk','food','Street food paradise.',600,4,28.6505,77.2303,'low'),
(9,'Akshardham Temple','temple','Massive Hindu temple complex.',0,3,28.6127,77.2773,'low'),
(9,'Select Citywalk','shopping','Luxury shopping mall.',3000,4,28.5280,77.2197,'medium');

-- =====================================================
-- BANGALORE (id=10)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Bangalore','India','Throughout year','Garden city and IT hub.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(10,'Lalbagh Botanical Garden','nature','Famous botanical garden.',50,3,12.9507,77.5848,'low'),
(10,'Cubbon Park','nature','Green park in city center.',0,2,12.9763,77.5929,'low'),
(10,'UB City Mall','shopping','Luxury brands and nightlife.',5000,4,12.9716,77.5950,'luxury'),
(10,'Vidhana Soudha','attraction','Famous government building.',100,1.5,12.9797,77.5907,'low'),
(10,'MTR Restaurant','food','Legendary South Indian food.',800,2,12.9551,77.5856,'medium');

-- =====================================================
-- HYDERABAD (id=11)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Hyderabad','India','October to February','Biryani and historical monuments.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(11,'Charminar','attraction','Historic monument of Hyderabad.',100,2,17.3616,78.4747,'low'),
(11,'Golconda Fort','adventure','Historic fort with light show.',300,3,17.3833,78.4011,'medium'),
(11,'Paradise Biryani','food','Famous Hyderabadi biryani.',700,1.5,17.4416,78.4980,'medium'),
(11,'Ramoji Film City','adventure','World largest film studio.',2500,8,17.2543,78.6808,'medium'),
(11,'Laad Bazaar','shopping','Traditional bangles market.',1200,2,17.3605,78.4736,'low');

-- =====================================================
-- KASHMIR (id=12)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Kashmir','India','April to October','Paradise on earth.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(12,'Dal Lake','nature','Shikara rides and houseboats.',2500,4,34.0837,74.7973,'medium'),
(12,'Gulmarg','adventure','Snow skiing destination.',4000,8,34.0484,74.3805,'medium'),
(12,'Mughal Gardens','attraction','Beautiful royal gardens.',200,2,34.0800,74.8700,'low'),
(12,'Kashmiri Wazwan','food','Traditional Kashmiri cuisine.',1500,2,34.0830,74.7970,'medium'),
(12,'Pahalgam','nature','Valley and river landscapes.',2000,6,34.0159,75.3180,'medium');

-- =====================================================
-- PONDICHERRY (id=13)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Pondicherry','India','October to March','French colony vibes and beaches.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(13,'Rock Beach','nature','Beautiful beach promenade.',0,2,11.9364,79.8355,'low'),
(13,'Auroville','attraction','Spiritual township and Matrimandir.',300,4,12.0050,79.8080,'medium'),
(13,'Cafe Xtasi','food','Popular pizza cafe.',900,2,11.9416,79.8083,'medium'),
(13,'French Colony','shopping','European streets and boutiques.',1500,3,11.9340,79.8300,'medium'),
(13,'Paradise Beach','nature','Clean private beach.',250,4,11.8826,79.8342,'low');

-- =====================================================
-- LEH LADAKH (id=14)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Leh Ladakh','India','May to September','High-altitude adventure destination.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(14,'Pangong Lake','nature','Blue lake between mountains.',3000,8,33.7530,78.6670,'medium'),
(14,'Magnetic Hill','adventure','Gravity-defying hill experience.',200,2,34.0824,77.5724,'low'),
(14,'Leh Palace','attraction','Historic royal palace.',300,2,34.1642,77.5848,'low'),
(14,'Thukpa Restaurant','food','Authentic Tibetan noodles.',600,1.5,34.1526,77.5770,'low'),
(14,'Nubra Valley','nature','Cold desert and camel rides.',5000,10,34.5940,77.5550,'medium');

-- =====================================================
-- AMRITSAR (id=15)
-- =====================================================
INSERT INTO cities (name, country, best_time, description) VALUES
('Amritsar','India','October to March','Golden Temple and Punjabi culture.');

INSERT INTO places (city_id, name, category, description, cost_estimate, duration_hours, latitude, longitude, budget_tier) VALUES
(15,'Golden Temple','temple','Most sacred Sikh temple.',0,3,31.6200,74.8765,'low'),
(15,'Jallianwala Bagh','attraction','Historic memorial garden.',50,2,31.6206,74.8800,'low'),
(15,'Wagah Border','adventure','India-Pakistan border ceremony.',300,4,31.6040,74.5730,'low'),
(15,'Kesar Da Dhaba','food','Legendary Punjabi restaurant.',1000,2,31.6220,74.8750,'medium'),
(15,'Hall Bazaar','shopping','Traditional Punjabi shopping.',1500,3,31.6250,74.8730,'medium');
<?php
declare(strict_types=1);

/**
 * Temporary SQLite Demo Seeder for Vercel Preview
 * Used ONLY when deployed on Vercel without JSG_DB_HOST MySQL environment variables.
 */
function init_vercel_sqlite_demo(PDO $pdo): void
{
    $exists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='admins'")->fetchColumn();
    if ($exists) {
        return;
    }

    $schema = <<<'SQL'
CREATE TABLE IF NOT EXISTS admins (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL UNIQUE,
  email TEXT NOT NULL UNIQUE,
  full_name TEXT NOT NULL,
  password_hash TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'manager',
  is_active INTEGER NOT NULL DEFAULT 1,
  last_login_at TEXT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS rooms (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  category TEXT NOT NULL,
  short_description TEXT NOT NULL,
  description TEXT NOT NULL,
  price_per_night REAL NOT NULL DEFAULT 0,
  bed_info TEXT NOT NULL,
  max_adults INTEGER NOT NULL DEFAULT 2,
  max_children INTEGER NOT NULL DEFAULT 1,
  max_guests INTEGER NOT NULL DEFAULT 2,
  room_size TEXT NULL,
  check_in_time TEXT NOT NULL DEFAULT '12:00 PM',
  check_out_time TEXT NOT NULL DEFAULT '11:00 AM',
  total_rooms INTEGER NOT NULL DEFAULT 5,
  is_featured INTEGER NOT NULL DEFAULT 1,
  is_active INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  meta_title TEXT NULL,
  meta_description TEXT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS room_images (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  room_id INTEGER NOT NULL,
  image_path TEXT NOT NULL,
  alt_text TEXT NOT NULL,
  is_primary INTEGER NOT NULL DEFAULT 0,
  sort_order INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS room_amenities (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  room_id INTEGER NOT NULL,
  amenity_name TEXT NOT NULL,
  icon_class TEXT NOT NULL DEFAULT 'fa-solid fa-check',
  sort_order INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS bookings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  enquiry_code TEXT NOT NULL UNIQUE,
  guest_name TEXT NOT NULL,
  mobile TEXT NOT NULL,
  email TEXT NULL,
  check_in_date TEXT NOT NULL,
  check_out_date TEXT NOT NULL,
  adults INTEGER NOT NULL DEFAULT 1,
  children INTEGER NOT NULL DEFAULT 0,
  room_id INTEGER NULL,
  room_category TEXT NOT NULL,
  num_rooms INTEGER NOT NULL DEFAULT 1,
  special_requirements TEXT NULL,
  status TEXT NOT NULL DEFAULT 'New',
  admin_notes TEXT NULL,
  source TEXT NOT NULL DEFAULT 'website',
  ip_address TEXT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS food_categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  description TEXT NULL,
  sort_order INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS food_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  description TEXT NULL,
  price REAL NOT NULL DEFAULT 0,
  dietary_type TEXT NOT NULL DEFAULT 'Veg',
  image_path TEXT NULL,
  is_featured INTEGER NOT NULL DEFAULT 0,
  is_available INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS food_orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_code TEXT NOT NULL UNIQUE,
  customer_name TEXT NOT NULL,
  room_number TEXT NULL,
  mobile TEXT NOT NULL,
  special_instructions TEXT NULL,
  total_amount REAL NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'New',
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS food_order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL,
  food_item_id INTEGER NULL,
  item_name TEXT NOT NULL,
  dietary_type TEXT NOT NULL DEFAULT 'Veg',
  unit_price REAL NOT NULL,
  quantity INTEGER NOT NULL DEFAULT 1,
  line_total REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS gallery (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  category TEXT NOT NULL DEFAULT 'Rooms',
  image_path TEXT NOT NULL,
  alt_text TEXT NOT NULL,
  is_featured INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS hotel_settings (
  setting_key TEXT PRIMARY KEY,
  setting_value TEXT NULL,
  setting_group TEXT NOT NULL DEFAULT 'general',
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS contact_enquiries (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  mobile TEXT NOT NULL,
  email TEXT NULL,
  subject TEXT NOT NULL,
  message TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'New',
  ip_address TEXT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
SQL;

    $pdo->exec($schema);

    // Seed initial data from database.sql INSERT statements by extracting compatible inserts
    $pdo->exec("INSERT INTO admins (username, email, full_name, password_hash, role, is_active) VALUES ('admin', 'admin@jsgrandinn.example', 'Hotel Administrator', '$2y$10$8P.1cRTmSgFtbK9zeX9UYuBca0xi91uXqHfCinmQ7CgRtuUGpp4Wm', 'super_admin', 1)");

    $rooms = [
        [1, 'ac-rooms', 'Standard AC Room', 'AC Rooms', 'Air-conditioned comfort with plush bedding, hygienic attached bathroom, hot water geyser, and prompt room service.', 'Designed for business travellers, couples, and solo guests visiting Delhi NCR, our Standard AC Rooms combine cool climate control with restful comfort. Each room features comfortable bedding, clean attached bathrooms with 24-hour geyser hot water, complimentary drinking water bottle, storage wardrobe, television, and attentive housekeeping.', 1999.00, '1 Queen Size Bed', 2, 1, 3, '220 sq. ft. (Approx.)', '12:00 PM', '11:00 AM', 8, 1, 1, 1],
        [2, 'non-ac-rooms', 'Classic Non-AC Room', 'Non-AC Rooms', 'Well-ventilated, budget-friendly stay featuring comfortable beds, clean bathrooms, geyser hot water, and daily housekeeping.', 'Our Classic Non-AC Rooms offer an affordable yet spotless stay in Delhi NCR without compromising on hygiene or hospitality. Enjoy well-ventilated interiors, comfortable bedding, clean private bathrooms with hot water geyser, complimentary drinking water bottle, storage space, and fast room service.', 1399.00, '1 Double Bed', 2, 1, 2, '200 sq. ft. (Approx.)', '12:00 PM', '11:00 AM', 6, 1, 1, 2],
        [3, 'deluxe-rooms', 'Deluxe Luxury Room', 'Deluxe Rooms', 'Spacious air-conditioned sanctuary with king-size bedding, seating lounge, television, and elevated 4-star hospitality.', 'Experience upgraded comfort in our Deluxe Rooms, thoughtfully appointed for guests seeking extra space and refined finishes in Delhi NCR. Includes a plush King-size bed, split AC, television, dedicated storage wardrobe, sitting corner, hygienic bathroom with geyser hot water, free drinking water, and priority room service.', 2699.00, '1 King Size Bed', 2, 2, 3, '280 sq. ft. (Approx.)', '12:00 PM', '11:00 AM', 6, 1, 1, 3],
        [4, 'family-rooms', 'Executive Family Room', 'Family Rooms', 'Generously proportioned family suite with dual beds, air conditioning, ample storage, and warm hospitality for groups.', 'Ideal for families and small groups travelling together in Delhi NCR, our Executive Family Rooms feature two comfortable double beds, generous floor space, air conditioning, television, wardrobe storage, clean attached bathroom with geyser hot water, complimentary drinking water bottles, and convenient in-room food ordering.', 3499.00, '2 Double Beds', 4, 2, 5, '360 sq. ft. (Approx.)', '12:00 PM', '11:00 AM', 4, 1, 1, 4],
    ];
    $rStmt = $pdo->prepare('INSERT INTO rooms (id, slug, name, category, short_description, description, price_per_night, bed_info, max_adults, max_children, max_guests, room_size, check_in_time, check_out_time, total_rooms, is_featured, is_active, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach ($rooms as $r) {
        $rStmt->execute($r);
    }

    $images = [
        [1, 'assets/images/rooms/ac-room-1.jpg', 'Standard AC Room with queen bed at JS Grand Inn Delhi NCR', 1, 1],
        [1, 'assets/images/rooms/bathroom-clean.svg', 'Clean attached bathroom with geyser hot water at JS Grand Inn', 0, 2],
        [2, 'assets/images/rooms/non-ac-room-1.jpg', 'Classic Non-AC Room with comfortable bedding at JS Grand Inn', 1, 1],
        [2, 'assets/images/rooms/bathroom-clean.svg', 'Hygienic guest bathroom at JS Grand Inn', 0, 2],
        [3, 'assets/images/rooms/deluxe-room-1.svg', 'Deluxe Room with king bed and lounge seating at JS Grand Inn', 1, 1],
        [3, 'assets/images/rooms/bathroom-clean.svg', 'Modern Deluxe Room bathroom with hot water geyser', 0, 2],
        [4, 'assets/images/rooms/family-room-1.svg', 'Executive Family Room with two double beds at JS Grand Inn', 1, 1],
        [4, 'assets/images/rooms/bathroom-clean.svg', 'Spacious Family Room hygienic bathroom', 0, 2],
    ];
    $iStmt = $pdo->prepare('INSERT INTO room_images (room_id, image_path, alt_text, is_primary, sort_order) VALUES (?,?,?,?,?)');
    foreach ($images as $img) {
        $iStmt->execute($img);
    }

    $amenities = [
        [1, 'Air Conditioning', 'fa-solid fa-snowflake', 1],
        [1, 'Comfortable Queen Bed', 'fa-solid fa-bed', 2],
        [1, 'Clean Attached Bathroom', 'fa-solid fa-bath', 3],
        [1, 'Geyser / Hot Water', 'fa-solid fa-temperature-high', 4],
        [1, 'Free Drinking Water Bottle', 'fa-solid fa-bottle-water', 5],
        [1, 'Television', 'fa-solid fa-tv', 6],
        [1, 'Storage Wardrobe', 'fa-solid fa-shirt', 7],
        [1, 'Fast Room Service', 'fa-solid fa-bell-concierge', 8],
        [2, 'Comfortable Double Bed', 'fa-solid fa-bed', 1],
        [2, 'Ceiling Fan & Ventilation', 'fa-solid fa-fan', 2],
        [2, 'Clean Attached Bathroom', 'fa-solid fa-bath', 3],
        [2, 'Geyser / Hot Water', 'fa-solid fa-temperature-high', 4],
        [2, 'Free Drinking Water Bottle', 'fa-solid fa-bottle-water', 5],
        [2, 'Storage Facilities', 'fa-solid fa-shirt', 6],
        [2, 'Room Service', 'fa-solid fa-bell-concierge', 7],
        [3, 'Air Conditioning', 'fa-solid fa-snowflake', 1],
        [3, 'Plush King Size Bed', 'fa-solid fa-bed', 2],
        [3, 'Clean Attached Bathroom', 'fa-solid fa-bath', 3],
        [3, 'Geyser / Hot Water', 'fa-solid fa-temperature-high', 4],
        [3, 'Free Drinking Water Bottle', 'fa-solid fa-bottle-water', 5],
        [3, 'Television', 'fa-solid fa-tv', 6],
        [3, 'Spacious Storage Wardrobe', 'fa-solid fa-shirt', 7],
        [3, 'Priority Room Service', 'fa-solid fa-bell-concierge', 8],
        [4, 'Air Conditioning', 'fa-solid fa-snowflake', 1],
        [4, 'Dual Double Beds', 'fa-solid fa-bed', 2],
        [4, 'Hygienic Attached Bathroom', 'fa-solid fa-bath', 3],
        [4, 'Geyser / Hot Water', 'fa-solid fa-temperature-high', 4],
        [4, 'Free Drinking Water Bottles', 'fa-solid fa-bottle-water', 5],
        [4, 'Television', 'fa-solid fa-tv', 6],
        [4, 'Large Storage Wardrobe', 'fa-solid fa-shirt', 7],
        [4, 'In-Room Food Ordering', 'fa-solid fa-utensils', 8],
    ];
    $aStmt = $pdo->prepare('INSERT INTO room_amenities (room_id, amenity_name, icon_class, sort_order) VALUES (?,?,?,?)');
    foreach ($amenities as $am) {
        $aStmt->execute($am);
    }

    $cats = [
        [1, 'breakfast', 'Breakfast', 'Fresh morning Indian & continental breakfast favourites', 1],
        [2, 'lunch', 'Lunch', 'Wholesome midday thalis, curries, rice & freshly baked breads', 2],
        [3, 'dinner', 'Dinner', 'Rich evening Indian specialties and comforting meals', 3],
        [4, 'snacks', 'Snacks', 'Crispy starters, tandoori platters & evening bites', 4],
        [5, 'beverages', 'Beverages', 'Freshly brewed masala chai, coffee, lassi & refreshing coolers', 5],
    ];
    $cStmt = $pdo->prepare('INSERT INTO food_categories (id, slug, name, description, sort_order, is_active) VALUES (?,?,?,?,?,1)');
    foreach ($cats as $c) {
        $cStmt->execute($c);
    }

    $dishes = [
        [1, 'Aloo Paratha Platter (2 Pcs)', 'aloo-paratha-platter', 'Hot stuffed whole-wheat parathas served with fresh curd, butter and tangy mango pickle.', 140.00, 'Veg', 'assets/images/food/breakfast-platter.jpg', 1, 1],
        [1, 'Masala Omelette & Toast', 'masala-omelette-toast', 'Fluffy 3-egg spiced omelette served with buttered toasted bread and tomato ketchup.', 150.00, 'Non-Veg', 'assets/images/food/breakfast-platter.jpg', 0, 2],
        [1, 'Poha & Breakfast Bowl', 'poha-breakfast-combo', 'Light spiced flattened rice garnished with peanuts, coriander and fresh lemon.', 120.00, 'Veg', 'assets/images/food/breakfast-platter.jpg', 0, 3],
        [2, 'JS Grand Special Veg Thali', 'js-grand-veg-thali', 'Complete North Indian meal with Paneer gravy, Dal Makhani, seasonal veg, Jeera Rice, 2 Butter Naan, Raita & dessert.', 280.00, 'Veg', 'assets/images/food/veg-thali.jpg', 1, 1],
        [2, 'Homestyle Chicken Curry Meal', 'homestyle-chicken-curry-meal', 'Tender chicken simmered in aromatic Delhi-style gravy served with steamed rice & 2 tandoori rotis.', 340.00, 'Non-Veg', 'assets/images/food/nonveg-curry.svg', 1, 2],
        [2, 'Dal Tadka & Jeera Rice Bowl', 'dal-tadka-jeera-rice', 'Yellow lentils tempered with cumin, garlic and ghee served with fragrant cumin rice.', 190.00, 'Veg', 'assets/images/food/veg-thali.jpg', 0, 3],
        [3, 'Paneer Butter Masala & Garlic Naan', 'paneer-butter-masala-naan', 'Cottage cheese cubes simmered in rich tomato-cashew makhani gravy with 2 butter garlic naans.', 290.00, 'Veg', 'assets/images/food/veg-thali.jpg', 1, 1],
        [3, 'Classic Butter Chicken & Biryani', 'classic-butter-chicken', 'Char-grilled chicken tossed in velvety tomato butter sauce served with fragrant basmati rice or naan.', 380.00, 'Non-Veg', 'assets/images/food/nonveg-curry.svg', 1, 2],
        [3, 'Kadai Paneer (Full)', 'kadai-paneer', 'Fresh cottage cheese tossed with bell peppers, crushed coriander and aromatic kadai spices.', 260.00, 'Veg', 'assets/images/food/veg-thali.jpg', 0, 3],
        [4, 'Tandoori Paneer Tikka', 'tandoori-paneer-tikka', 'Char-grilled marinated paneer cubes with bell peppers, served with mint coriander chutney.', 240.00, 'Veg', 'assets/images/food/paneer-snacks.svg', 1, 1],
        [4, 'Crispy Punjabi Samosa (2 Pcs)', 'crispy-punjabi-samosa', 'Golden flaky pastry stuffed with spiced potatoes and green peas, served with chutneys.', 90.00, 'Veg', 'assets/images/food/paneer-snacks.svg', 0, 2],
        [4, 'Chicken Tikka Bites', 'chicken-tikka-bites', 'Succulent boneless chicken pieces marinated in yogurt and spices, roasted in tandoor.', 310.00, 'Non-Veg', 'assets/images/food/nonveg-curry.svg', 0, 3],
        [5, 'Kulhad Masala Chai', 'kulhad-masala-chai', 'Freshly brewed Indian tea infused with cardamom, ginger and aromatic spices.', 50.00, 'Veg', 'assets/images/food/masala-chai.svg', 1, 1],
        [5, 'Fresh Lime Soda (Sweet / Salted)', 'fresh-lime-soda', 'Chilled sparkling citrus refresher crafted with fresh lemon juice.', 80.00, 'Veg', 'assets/images/food/masala-chai.svg', 0, 2],
        [5, 'Classic Cold Coffee', 'classic-cold-coffee', 'Creamy chilled coffee blended to perfection for a refreshing break.', 120.00, 'Veg', 'assets/images/food/masala-chai.svg', 0, 3],
    ];
    $dStmt = $pdo->prepare('INSERT INTO food_items (category_id, name, slug, description, price, dietary_type, image_path, is_featured, is_available, sort_order) VALUES (?,?,?,?,?,?,?,?,1,?)');
    foreach ($dishes as $d) {
        $dStmt->execute($d);
    }

    $gallery = [
        ['Welcoming Lobby & Reception', 'Exterior & Lobby', 'assets/images/hero-hotel.jpg', 'JS Grand Inn elegant lobby and 24/7 reception desk', 1, 1],
        ['Hotel Exterior View', 'Exterior & Lobby', 'assets/images/about-hotel.jpg', 'JS Grand Inn hotel building exterior in Delhi NCR', 1, 2],
        ['Standard AC Room', 'Rooms', 'assets/images/rooms/ac-room-1.jpg', 'Comfortable Standard AC Room at JS Grand Inn', 1, 3],
        ['Deluxe King Room', 'Rooms', 'assets/images/rooms/deluxe-room-1.svg', 'Spacious Deluxe Room at JS Grand Inn', 1, 4],
        ['Executive Family Room', 'Rooms', 'assets/images/rooms/family-room-1.svg', 'Family Room with dual beds at JS Grand Inn', 1, 5],
        ['Classic Non-AC Room', 'Rooms', 'assets/images/rooms/non-ac-room-1.jpg', 'Airy Non-AC Room at JS Grand Inn', 0, 6],
        ['In-House Restaurant Dining', 'Restaurant', 'assets/images/restaurant-dining.jpg', 'JS Grand Inn restaurant dining area', 1, 7],
        ['North Indian Dining Delicacies', 'Restaurant', 'assets/images/food/veg-thali.jpg', 'Freshly prepared North Indian meal at JS Grand Inn', 1, 8],
        ['Hygienic Bathrooms with Hot Water', 'Facilities', 'assets/images/rooms/bathroom-clean.svg', 'Clean hotel bathroom with geyser hot water', 1, 9],
    ];
    $gStmt = $pdo->prepare('INSERT INTO gallery (title, category, image_path, alt_text, is_featured, sort_order) VALUES (?,?,?,?,?,?)');
    foreach ($gallery as $g) {
        $gStmt->execute($g);
    }

    $settings = [
        ['hotel_name', 'Hotel JS Grand Inn', 'general'],
        ['hotel_tagline', 'Your Comfort, Our Priority', 'general'],
        ['hero_heading', 'Welcome to JS Grand Inn – Your Comfort, Our Priority', 'homepage'],
        ['hero_subheading', 'Experience comfortable AC & Non-AC accommodation, delicious dining and exceptional hospitality near Gol Chowk, Rukmani Vihar, Vrindavan.', 'homepage'],
        ['intro_title', 'Warm Hospitality & Peaceful Comfort in Vrindavan', 'homepage'],
        ['intro_description', 'Located at S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan (281121), Hotel JS Grand Inn welcomes pilgrims, families, and travellers with spotless AC & Non-AC rooms, hygienic bathrooms with geyser hot water, 24/7 front desk support, and freshly prepared in-house meals.', 'homepage'],
        ['phone_primary', '+91 84343 43410', 'contact'],
        ['phone_secondary', '+91 92586 50665', 'contact'],
        ['whatsapp_number', '918434343410', 'contact'],
        ['email_primary', 'info@jsgrandinn.example', 'contact'],
        ['admin_notify_email', 'reservations@jsgrandinn.example', 'contact'],
        ['hotel_address', 'S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121', 'contact'],
        ['city_region', 'Vrindavan', 'contact'],
        ['postal_code', '281121', 'contact'],
        ['check_in_time', '12:00 PM', 'general'],
        ['check_out_time', '11:00 AM', 'general'],
        ['price_currency_symbol', '₹', 'general'],
        ['google_maps_embed', 'https://www.google.com/maps?q=Rukmani+Vihar+Gol+Chowk+Vrindavan+281121&output=embed', 'location'],
        ['google_maps_link', 'https://maps.google.com/?q=S-2/89+Rukmani+Vihar+Near+Gol+Chowk+Vrindavan+281121', 'location'],
        ['testimonials_json', '[]', 'homepage'],
    ];
    $sStmt = $pdo->prepare('INSERT INTO hotel_settings (setting_key, setting_value, setting_group) VALUES (?,?,?)');
    foreach ($settings as $s) {
        $sStmt->execute($s);
    }
}

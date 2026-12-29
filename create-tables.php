<?php

declare(strict_types=1);

require 'includes/database.php';

$pdo->exec("
CREATE TABLE IF NOT EXISTS rooms (
room_id INTEGER PRIMARY KEY AUTOINCREMENT,
room_name TEXT NOT NULL,
price_per_night REAL NOT NULL,
max_guests INTEGER NOT NULL

    );
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS guests (
    guest_id INTEGER PRIMARY KEY AUTOINCREMENT,
    guest_name TEXT NOT NULL,
    email TEXT NOT NULL

    );
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS bookings (
       booking_id INTEGER PRIMARY KEY AUTOINCREMENT,
       guest_id INTEGER NOT NULL,
       room_id INTEGER NOT NULL,
       arrival_date TEXT NOT NULL,
       departure_date TEXT NOT NULL,
       total_price REAL NOT NULL,
       booking_status TEXT NOT NULL,    
       FOREIGN KEY (guest_id) REFERENCES guests(guest_id),
       FOREIGN KEY (room_id) REFERENCES rooms(room_id)
    );
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS features (
    feature_id INTEGER PRIMARY KEY AUTOINCREMENT,
    feature_name TEXT NOT NULL,
    category TEXT NOT NULL,
    tier TEXT NOT NULL

    );
");

$pdo->exec("
   CREATE TABLE IF NOT EXISTS booking_features(
   booking_id INTEGER NOT NULL,
   feature_id INTEGER NOT NULL,
   price REAL NOT NULL,
   FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
   FOREIGN KEY (feature_id) REFERENCES features(feature_id),
   PRIMARY KEY (booking_id, feature_id)
   );
");

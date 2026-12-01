CREATE DATABASE IF NOT EXISTS vinz_minsoc;
USE vinz_minsoc;

CREATE TABLE IF NOT EXISTS fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    subtitle VARCHAR(100),
    price_day INT NOT NULL,
    price_night INT NOT NULL
);

INSERT INTO fields (id, name, subtitle, price_day, price_night) VALUES 
(1, 'Lapangan Utama', 'Rumput Sintetis FIFA Standard • Lampu Sorot LED Pro', 350000, 550000);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(20) NOT NULL,
    field_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    booking_date DATE NOT NULL,
    slots_json TEXT NOT NULL,
    addons_json TEXT,
    payment_type ENUM('Lunas', 'DP 50%') DEFAULT 'Lunas',
    payment_method VARCHAR(50) NOT NULL,
    total_price INT NOT NULL,
    paid_amount INT NOT NULL,
    status ENUM('Pending', 'Confirmed') DEFAULT 'Confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (field_id) REFERENCES fields(id)
);

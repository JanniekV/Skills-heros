CREATE DATABASE IF NOT EXISTS destinations CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE destinations;

CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(255) NOT NULL,
    country VARCHAR(255) NOT NULL,
    image TEXT NULL,
    number_of_bookings INT NOT NULL DEFAULT 0
);

INSERT INTO `destinations` (`id`, `city`, `country`, `image`, `number_of_bookings`)
VALUES
	(1, 'Amsterdam', 'Nederland', 'amsterdam.jpg', 812),
	(2, 'Parijs', 'Frankrijk', 'parijs.jpg', 1190),
	(3, 'New York', 'Verenigde Staten', 'new-york.jpg', 921),
	(4, 'Kaapstad', 'Zuid-Afrika', 'kaapstad.jpg', 230),
	(5, 'Sydney', 'Australië', 'sydney.jpg', 534),
	(6, 'Rio de Janeiro', 'Brazilië', 'rio-de-janeiro.jpg', 497);
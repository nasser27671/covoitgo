USE covoitgo;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE trips (
    id INT PRIMARY KEY AUTO_INCREMENT,
    driver_id INT NOT NULL,
    departure_city VARCHAR(100) NOT NULL,
    arrival_city VARCHAR(100) NOT NULL,
    departure_date DATETIME NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK (price > 0),
    available_seats INT NOT NULL CHECK (available_seats > 0),

    FOREIGN KEY (driver_id) REFERENCES users(id)
);

CREATE TABLE reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    passenger_id INT NOT NULL,
    seats INT NOT NULL CHECK(seats > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'pending',

    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (passenger_id) REFERENCES users(id)
);

CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    passenger_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 and 5),
    comment VARCHAR(50),
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (passenger_id) REFERENCES users(id)
);
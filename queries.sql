-- Active: 1797933850903@@127.0.0.1@3307
SELECT trips.*, users.name AS conducteur
FROM trips
INNER JOIN users
ON trips.driver_id = users.id;

SELECT users.name, COUNT(trips.id) AS nombre_trajets
FROM users
LEFT JOIN trips
ON users.id = trips.driver_id
GROUP BY users.id, users.name;

SELECT trips.id, COALESCE(SUM(reservations.seats), 0) AS places_reservees
FROM trips
LEFT JOIN reservations
ON trips.id = reservations.trip_id
AND reservations.status != 'cancelled'
GROUP BY trips.id;

UPDATE trips
SET price = 90
WHERE id = 1;

DELETE FROM reviews
WHERE id = 3;

SELECT * FROM reviews;

DELETE FROM reviews
WHERE id = 3;

USE covoitgo;

SELECT * FROM users;

SELECT * FROM trips;

DESCRIBE trips;
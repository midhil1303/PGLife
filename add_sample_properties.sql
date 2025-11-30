-- SQL script to add sample properties for a city (e.g., Delhi)

-- Find city ID for Delhi
SELECT id FROM cities WHERE name = 'Delhi';

-- Suppose the city_id returned is 1 (replace with actual ID)

-- Insert sample properties for city_id = 1
INSERT INTO properties (city_id, name, address, rent, gender, description)
VALUES
(1, 'Sample PG 1', '123 Sample Street, Delhi', 8000, 'male', 'Sample PG accommodation for males.'),
(1, 'Sample PG 2', '456 Example Road, Delhi', 9000, 'female', 'Sample PG accommodation for females.'),
(1, 'Sample PG 3', '789 Demo Avenue, Delhi', 8500, 'unisex', 'Sample PG accommodation for all genders.');

-- After inserting, get the inserted property IDs to add images in img/properties/{property_id}/

-- Optionally, add interested users entries if needed
-- INSERT INTO interested_users_properties (user_id, property_id) VALUES (1, 1), (2, 1);

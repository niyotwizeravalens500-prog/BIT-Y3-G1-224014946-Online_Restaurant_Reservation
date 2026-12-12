USE restaurent;
INSERT INTO users (username,email,password_hash,role) VALUES
('staff_admin','staff@example.com','$2y$10$dyTru7ZEHCbCzD7BEwTZYu7sb/7iwHr8cP6Jn8vvBLMtEr0eqa7xa','staff'),
('amina','amina@example.com','$2y$10$lDAJTmCXepUwkGG/p0v3yenRByhkZmxBMeQayo4L2GrnXU/zzu/k6','customer');
INSERT INTO restaurants (name,location,phone) VALUES
('Restaurantly Kiyovu','KG 7 Ave, Kiyovu, Kigali','+250788100200'),
('Restaurantly Nyarugenge','KN 4 St, Nyarugenge, Kigali','+250788300400'),
('Restaurantly Kimironko','KG 11 Ave, Kimironko, Kigali','+250788500600');

INSERT INTO `tables` (restaurant_id,table_number,capacity,status) VALUES
(1,1,2,'available'),(1,2,4,'available'),(1,3,6,'available'),(1,4,8,'unavailable'),
(2,1,2,'available'),(2,2,2,'available'),(2,3,4,'available'),
(3,1,4,'available'),(3,2,6,'available'),(3,3,10,'available');
INSERT INTO reservations (user_id,table_id,customer_name,customer_phone,reservation_time,party_size,status) VALUES
(2,2,'Amina Uwase','+250788111222','2027-01-15 19:00:00',3,'confirmed'),
(2,5,'Amina Uwase','+250788111222','2027-01-20 12:30:00',2,'pending'),
(NULL,9,'Walk-in Jean','+250788333444','2027-01-16 20:00:00',5,'pending');
DELETE FROM menu_items;

INSERT INTO menu_items (name,description,price,category,image,popular) VALUES
('Fresh Salad','Fresh ingredients every day.',4500,'Starters','fresh-salad.jpg',1),
('Tomato Soup','Slow-cooked tomatoes with herbs.',3500,'Starters','tomato-soup.jpg',1),
('Beef Steak','Tender steak with special sauce.',9500,'Mains','beef-steak.jpg',1),
('Creamy Pasta','A delicious Italian favourite.',7000,'Mains','creamy-pasta.jpg',1),
('Grilled Chicken','Freshly prepared and delicious.',6500,'Mains','grilled-chicken.jpg',0),
('Tilapia and Chips','Whole grilled tilapia with golden chips.',8000,'Mains','tilapia-chips.jpg',0),
('Chocolate Cake','Rich cake with warm chocolate sauce.',3000,'Desserts','chocolate-cake.jpg',0),
('Passion Juice','Cold, pressed to order.',2000,'Drinks','passion-juice.jpg',0),
('Fresh Orange Juice','Fresh orange juice served chilled with a slice of orange.',2500,'Drinks','juice.jpg',0),
('Chicken Biryani','Spiced basmati rice topped with tender roasted chicken.',12000,'Mains','chicken-biryani.jpg',0),
('Signature Burger','A juicy beef burger with cheese, tomato and fresh lettuce.',8500,'Mains','signature-burger.jpg',0),
('Garden Pasta','Vegetable noodles tossed with peppers and a savory sauce.',7000,'Mains','veggie-pasta.jpg',0),
('Crispy Chicken Meal','Golden chicken, fries and hot dipping sauce.',9500,'Mains','crispy-chicken-meal.jpg',0),
('Chicken and Chips','Seasoned chicken served with golden crispy fries.',9000,'Mains','chicken-fries.jpg',0),
('Spicy Dum Biryani','Fragrant rice and chicken with caramelized onions and herbs.',13000,'Mains','spicy-dum-biryani.jpg',0);

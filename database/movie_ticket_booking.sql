CREATE DATABASE IF NOT EXISTS movie_ticket_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE movie_ticket_booking;

DROP TABLE IF EXISTS favorites, payments, bookings, notifications, movie_reviews, showtimes, seats, screens, theaters, movies, analytics, activity_logs, users, admins;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  profile_photo VARCHAR(255) NULL,
  phone VARCHAR(30),
  address TEXT,
  email_verified TINYINT(1) DEFAULT 0,
  is_banned TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  profile_photo VARCHAR(255) NULL,
  role VARCHAR(60) DEFAULT 'Super Admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE movies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  cast TEXT,
  duration INT NOT NULL,
  rating DECIMAL(3,1) DEFAULT 0,
  genre VARCHAR(80) NOT NULL,
  language VARCHAR(80) NOT NULL,
  release_date DATE NOT NULL,
  trailer_url VARCHAR(255),
  status ENUM('Now Showing','Upcoming') DEFAULT 'Now Showing',
  poster VARCHAR(255) DEFAULT 'assets/img/poster-placeholder.svg',
  banner VARCHAR(255) DEFAULT 'assets/img/banner-placeholder.svg',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE theaters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  location VARCHAR(180) NOT NULL,
  screens INT DEFAULT 1,
  seat_capacity INT DEFAULT 80,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE screens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  theater_id INT NOT NULL,
  name VARCHAR(80) NOT NULL,
  seat_capacity INT DEFAULT 80,
  FOREIGN KEY (theater_id) REFERENCES theaters(id) ON DELETE CASCADE
);

CREATE TABLE seats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  screen_id INT NOT NULL,
  seat_number VARCHAR(10) NOT NULL,
  seat_type VARCHAR(30) DEFAULT 'Regular',
  FOREIGN KEY (screen_id) REFERENCES screens(id) ON DELETE CASCADE
);

CREATE TABLE showtimes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  movie_id INT NOT NULL,
  theater_id INT NOT NULL,
  screen_id INT NOT NULL,
  show_date DATE NOT NULL,
  show_time TIME NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
  FOREIGN KEY (theater_id) REFERENCES theaters(id) ON DELETE CASCADE,
  FOREIGN KEY (screen_id) REFERENCES screens(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  showtime_id INT NOT NULL,
  seat_number VARCHAR(10) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  status ENUM('Confirmed','Paid','Cancelled') DEFAULT 'Confirmed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_show_seat (showtime_id, seat_number),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (showtime_id) REFERENCES showtimes(id) ON DELETE CASCADE
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  transaction_id VARCHAR(80) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  currency VARCHAR(3) NOT NULL DEFAULT 'INR',
  status ENUM('Pending','Success','Failed') DEFAULT 'Success',
  payment_method VARCHAR(80) DEFAULT 'Demo Pay',
  paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE movie_reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  movie_id INT NOT NULL,
  user_id INT NOT NULL,
  rating INT NOT NULL,
  review TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  message TEXT NOT NULL,
  type VARCHAR(50) DEFAULT 'info',
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE analytics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  metric_name VARCHAR(100) NOT NULL,
  metric_value DECIMAL(12,2) DEFAULT 0,
  metric_date DATE NULL
);

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  user_id INT NULL,
  action VARCHAR(255) NOT NULL,
  ip_address VARCHAR(80),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  movie_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_favorite (user_id, movie_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

INSERT INTO admins (name,email,password) VALUES
('Super Admin','admin@showpulse.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi');

INSERT INTO users (name,email,password,phone,address,email_verified) VALUES
('Demo User','user@showpulse.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi','555-0101','Demo Street',1),
('Ava Sharma','ava@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi','555-0199','Cinema Avenue',1);

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner) VALUES
('RRR','Two legendary revolutionaries cross paths before rising against a brutal empire in a sweeping action drama.','N. T. Rama Rao Jr., Ram Charan, Alia Bhatt, Ajay Devgn',187,8.7,'Action','Telugu','2026-04-18','https://www.youtube.com/watch?v=GY4BgdUSpbE','Now Showing','https://upload.wikimedia.org/wikipedia/en/thumb/d/d7/RRR_Poster.jpg/250px-RRR_Poster.jpg','assets/img/banner-placeholder.svg'),
('Kantara','A village guardian, land conflict, and ancient ritual collide in a rooted coastal thriller.','Rishab Shetty, Sapthami Gowda, Kishore',148,8.5,'Thriller','Kannada','2026-03-22','https://www.youtube.com/watch?v=8mrVmf239GU','Now Showing','https://upload.wikimedia.org/wikipedia/en/thumb/8/84/Kantara_poster.jpeg/250px-Kantara_poster.jpeg','assets/img/banner-placeholder.svg'),
('Vikram','A black-ops investigator enters a violent maze of masked men, cartel secrets, and old loyalties.','Kamal Haasan, Vijay Sethupathi, Fahadh Faasil',174,8.4,'Action','Tamil','2026-05-01','https://www.youtube.com/watch?v=OKBMCL-frPU','Now Showing','https://upload.wikimedia.org/wikipedia/en/9/93/Vikram_2022_poster.jpg','assets/img/banner-placeholder.svg'),
('K.G.F: Chapter 2','Rocky defends his empire while rivals, politics, and vengeance close in from every side.','Yash, Srinidhi Shetty, Sanjay Dutt, Raveena Tandon',168,8.3,'Action','Kannada','2026-02-14','https://www.youtube.com/watch?v=JKa05nyUmuQ','Now Showing','https://upload.wikimedia.org/wikipedia/en/thumb/d/d0/K.G.F_Chapter_2.jpg/250px-K.G.F_Chapter_2.jpg','assets/img/banner-placeholder.svg'),
('Jawan','A jailer with a hidden past leads a daring mission against corruption and personal betrayal.','Shah Rukh Khan, Nayanthara, Vijay Sethupathi, Deepika Padukone',169,7.8,'Action','Hindi','2026-06-12','https://www.youtube.com/watch?v=MWOlnZSnXJo','Upcoming','https://upload.wikimedia.org/wikipedia/en/thumb/3/39/Jawan_film_poster.jpg/250px-Jawan_film_poster.jpg','assets/img/banner-placeholder.svg'),
('2018','People from different walks of life fight to survive and help others during the Kerala floods.','Tovino Thomas, Kunchacko Boban, Asif Ali, Aparna Balamurali',150,8.6,'Drama','Malayalam','2026-07-20','https://www.youtube.com/watch?v=A-vH9y6Vd1Y','Upcoming','https://upload.wikimedia.org/wikipedia/en/f/fe/2018movie.jpg','assets/img/banner-placeholder.svg'),
('Pushpa 2','A fierce smuggler expands his empire while police and rivals close in from every side.','Allu Arjun, Rashmika Mandanna, Fahadh Faasil',180,8.2,'Action','Telugu','2026-05-18','https://www.youtube.com/watch?v=1kVK0MZlbI4','Now Showing','https://upload.wikimedia.org/wikipedia/en/1/11/Pushpa_2-_The_Rule.jpg','assets/img/banner-placeholder.svg'),
('Leo','A quiet cafe owner is pulled into a violent past when a ruthless gang begins hunting him.','Vijay, Trisha, Sanjay Dutt, Arjun Sarja',164,8.1,'Action','Tamil','2026-05-20','https://www.youtube.com/watch?v=Po3jStA673E','Now Showing','https://upload.wikimedia.org/wikipedia/en/7/75/Leo_%282023_Indian_film%29.jpg','assets/img/banner-placeholder.svg'),
('Pathaan','An exiled agent returns for a high-speed mission against a global threat.','Shah Rukh Khan, Deepika Padukone, John Abraham',146,7.9,'Action','Hindi','2026-05-22','https://www.youtube.com/watch?v=vqu4z34wENw','Now Showing','https://upload.wikimedia.org/wikipedia/en/c/c3/Pathaan_film_poster.jpg','assets/img/banner-placeholder.svg'),
('Drishyam 2','A family man protects his loved ones as an old investigation quietly reopens.','Ajay Devgn, Tabu, Shriya Saran, Akshaye Khanna',140,8.2,'Thriller','Hindi','2026-05-24','https://www.youtube.com/watch?v=cxA2y9Tgl7o','Now Showing','https://upload.wikimedia.org/wikipedia/en/9/9e/Drishyam_2_2022_film_poster.jpg','assets/img/banner-placeholder.svg'),
('Master','A troubled professor takes on a juvenile home controlled by a powerful criminal network.','Vijay, Vijay Sethupathi, Malavika Mohanan',179,7.8,'Action','Tamil','2026-05-26','https://www.youtube.com/watch?v=UTiXQcrLlv4','Now Showing','https://upload.wikimedia.org/wikipedia/en/5/53/Master_2021_poster.jpg','assets/img/banner-placeholder.svg'),
('Baahubali 2','A prince discovers his lineage and rises to reclaim a kingdom built on loyalty and betrayal.','Prabhas, Rana Daggubati, Anushka Shetty, Ramya Krishnan',167,8.6,'Adventure','Telugu','2026-05-28','https://www.youtube.com/watch?v=G62HrubdD6o','Now Showing','https://upload.wikimedia.org/wikipedia/en/thumb/9/93/Baahubali_2_The_Conclusion_poster.jpg/250px-Baahubali_2_The_Conclusion_poster.jpg','assets/img/banner-placeholder.svg');

INSERT INTO theaters (name,location,screens,seat_capacity) VALUES
('Galaxy Multiplex','Downtown',3,240),
('Aurora Cinemas','Uptown Mall',2,160),
('Majestic IMAX','Central Plaza',2,180);

INSERT INTO screens (theater_id,name,seat_capacity) VALUES
(1,'Screen 1',80),(1,'Screen 2',80),(1,'Screen 3',80),(2,'Gold Screen',80),(2,'Premier Screen',80),(3,'IMAX Hall',90),(3,'Classic Hall',90);

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price) VALUES
(1,1,1,CURDATE(),'10:30:00',180.00),(1,1,2,CURDATE(),'19:30:00',260.00),(2,2,4,CURDATE(),'18:00:00',220.00),(3,3,6,CURDATE(),'21:00:00',300.00),(4,1,3,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'16:30:00',200.00),(5,2,5,DATE_ADD(CURDATE(), INTERVAL 20 DAY),'19:00:00',240.00),(7,1,1,CURDATE(),'13:15:00',240.00),(8,1,2,CURDATE(),'20:15:00',260.00),(9,2,4,CURDATE(),'15:45:00',220.00),(10,2,5,CURDATE(),'21:30:00',230.00),(11,3,6,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'18:30:00',280.00),(12,3,7,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'19:45:00',300.00);

INSERT INTO bookings (user_id,showtime_id,seat_number,amount,status) VALUES
(1,1,'A1',180.00,'Paid'),(1,1,'A2',180.00,'Paid'),(2,2,'C5',260.00,'Paid'),(2,3,'D4',220.00,'Paid');

INSERT INTO payments (booking_id,transaction_id,amount,currency,status,payment_method) VALUES
(1,'TXNDEMO001',180.00,'INR','Success','Demo Pay'),(2,'TXNDEMO001',180.00,'INR','Success','Demo Pay'),(3,'TXNDEMO002',260.00,'INR','Success','Demo Pay'),(4,'TXNDEMO003',220.00,'INR','Success','Demo Pay');

INSERT INTO movie_reviews (movie_id,user_id,rating,review) VALUES
(1,1,5,'Premium visuals and a fast booking experience.'),(3,2,5,'Loved the space scenes and sound design.');

INSERT INTO notifications (user_id,message,type) VALUES
(1,'Your booking for Neon Skyline is confirmed.','booking'),(2,'Welcome to ShowPulse.','info');

INSERT INTO analytics (metric_name,metric_value) VALUES
('daily_revenue',46),('weekly_bookings',4),('occupancy_rate',38);

INSERT INTO activity_logs (admin_id,user_id,action,ip_address) VALUES
(1,NULL,'Seed database imported','127.0.0.1');

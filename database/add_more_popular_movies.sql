USE movie_ticket_booking;

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner)
SELECT 'Pushpa 2','A fierce smuggler expands his empire while police and rivals close in from every side.','Allu Arjun, Rashmika Mandanna, Fahadh Faasil',180,8.2,'Action','Telugu','2026-05-18','https://www.youtube.com/watch?v=1kVK0MZlbI4','Now Showing','https://upload.wikimedia.org/wikipedia/en/1/11/Pushpa_2-_The_Rule.jpg','assets/img/banner-placeholder.svg'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Pushpa 2');

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner)
SELECT 'Leo','A quiet cafe owner is pulled into a violent past when a ruthless gang begins hunting him.','Vijay, Trisha, Sanjay Dutt, Arjun Sarja',164,8.1,'Action','Tamil','2026-05-20','https://www.youtube.com/watch?v=Po3jStA673E','Now Showing','https://upload.wikimedia.org/wikipedia/en/7/75/Leo_%282023_Indian_film%29.jpg','assets/img/banner-placeholder.svg'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Leo');

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner)
SELECT 'Pathaan','An exiled agent returns for a high-speed mission against a global threat.','Shah Rukh Khan, Deepika Padukone, John Abraham',146,7.9,'Action','Hindi','2026-05-22','https://www.youtube.com/watch?v=vqu4z34wENw','Now Showing','https://upload.wikimedia.org/wikipedia/en/c/c3/Pathaan_film_poster.jpg','assets/img/banner-placeholder.svg'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Pathaan');

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner)
SELECT 'Drishyam 2','A family man protects his loved ones as an old investigation quietly reopens.','Ajay Devgn, Tabu, Shriya Saran, Akshaye Khanna',140,8.2,'Thriller','Hindi','2026-05-24','https://www.youtube.com/watch?v=cxA2y9Tgl7o','Now Showing','https://upload.wikimedia.org/wikipedia/en/9/9e/Drishyam_2_2022_film_poster.jpg','assets/img/banner-placeholder.svg'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Drishyam 2');

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner)
SELECT 'Master','A troubled professor takes on a juvenile home controlled by a powerful criminal network.','Vijay, Vijay Sethupathi, Malavika Mohanan',179,7.8,'Action','Tamil','2026-05-26','https://www.youtube.com/watch?v=UTiXQcrLlv4','Now Showing','https://upload.wikimedia.org/wikipedia/en/5/53/Master_2021_poster.jpg','assets/img/banner-placeholder.svg'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Master');

INSERT INTO movies (title,description,cast,duration,rating,genre,language,release_date,trailer_url,status,poster,banner)
SELECT 'Baahubali 2','A prince discovers his lineage and rises to reclaim a kingdom built on loyalty and betrayal.','Prabhas, Rana Daggubati, Anushka Shetty, Ramya Krishnan',167,8.6,'Adventure','Telugu','2026-05-28','https://www.youtube.com/watch?v=G62HrubdD6o','Now Showing','https://upload.wikimedia.org/wikipedia/en/thumb/9/93/Baahubali_2_The_Conclusion_poster.jpg/250px-Baahubali_2_The_Conclusion_poster.jpg','assets/img/banner-placeholder.svg'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Baahubali 2');

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price)
SELECT m.id, 1, 1, CURDATE(), '13:15:00', 240.00 FROM movies m
WHERE m.title = 'Pushpa 2' AND NOT EXISTS (SELECT 1 FROM showtimes s WHERE s.movie_id = m.id);

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price)
SELECT m.id, 1, 2, CURDATE(), '20:15:00', 260.00 FROM movies m
WHERE m.title = 'Leo' AND NOT EXISTS (SELECT 1 FROM showtimes s WHERE s.movie_id = m.id);

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price)
SELECT m.id, 2, 4, CURDATE(), '15:45:00', 220.00 FROM movies m
WHERE m.title = 'Pathaan' AND NOT EXISTS (SELECT 1 FROM showtimes s WHERE s.movie_id = m.id);

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price)
SELECT m.id, 2, 5, CURDATE(), '21:30:00', 230.00 FROM movies m
WHERE m.title = 'Drishyam 2' AND NOT EXISTS (SELECT 1 FROM showtimes s WHERE s.movie_id = m.id);

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price)
SELECT m.id, 3, 6, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '18:30:00', 280.00 FROM movies m
WHERE m.title = 'Master' AND NOT EXISTS (SELECT 1 FROM showtimes s WHERE s.movie_id = m.id);

INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price)
SELECT m.id, 3, 7, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '19:45:00', 300.00 FROM movies m
WHERE m.title = 'Baahubali 2' AND NOT EXISTS (SELECT 1 FROM showtimes s WHERE s.movie_id = m.id);

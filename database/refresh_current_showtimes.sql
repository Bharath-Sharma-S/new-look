USE movie_ticket_booking;

UPDATE showtimes s
JOIN movies m ON m.id = s.movie_id
SET s.show_date = CASE m.title
  WHEN 'RRR' THEN CURDATE()
  WHEN 'Kantara' THEN CURDATE()
  WHEN 'Vikram' THEN CURDATE()
  WHEN 'K.G.F: Chapter 2' THEN DATE_ADD(CURDATE(), INTERVAL 1 DAY)
  WHEN 'Pushpa 2' THEN CURDATE()
  WHEN 'Leo' THEN CURDATE()
  WHEN 'Pathaan' THEN CURDATE()
  WHEN 'Drishyam 2' THEN CURDATE()
  WHEN 'Master' THEN DATE_ADD(CURDATE(), INTERVAL 1 DAY)
  WHEN 'Baahubali 2' THEN DATE_ADD(CURDATE(), INTERVAL 1 DAY)
  ELSE s.show_date
END
WHERE m.title IN ('RRR','Kantara','Vikram','K.G.F: Chapter 2','Pushpa 2','Leo','Pathaan','Drishyam 2','Master','Baahubali 2');

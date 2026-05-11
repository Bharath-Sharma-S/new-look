USE movie_ticket_booking;

ALTER TABLE payments ADD COLUMN IF NOT EXISTS currency VARCHAR(3) NOT NULL DEFAULT 'INR' AFTER amount;

UPDATE showtimes SET price = CASE id
  WHEN 1 THEN 180.00
  WHEN 2 THEN 260.00
  WHEN 3 THEN 220.00
  WHEN 4 THEN 300.00
  WHEN 5 THEN 200.00
  WHEN 6 THEN 240.00
  ELSE price
END;

UPDATE bookings b
JOIN showtimes s ON s.id = b.showtime_id
SET b.amount = s.price
WHERE b.amount < 100;

UPDATE payments p
JOIN bookings b ON b.id = p.booking_id
SET p.amount = b.amount,
    p.currency = 'INR'
WHERE p.currency = 'INR' AND p.amount < 100;

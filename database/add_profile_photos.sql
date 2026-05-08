USE movie_ticket_booking;

ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER password;
ALTER TABLE admins ADD COLUMN profile_photo VARCHAR(255) NULL AFTER password;

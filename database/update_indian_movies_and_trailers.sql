USE movie_ticket_booking;

UPDATE movies SET
  title = 'RRR',
  description = 'Two legendary revolutionaries cross paths before rising against a brutal empire in a sweeping action drama.',
  cast = 'N. T. Rama Rao Jr., Ram Charan, Alia Bhatt, Ajay Devgn',
  duration = 187,
  rating = 8.7,
  genre = 'Action',
  language = 'Telugu',
  trailer_url = 'https://www.youtube.com/watch?v=GY4BgdUSpbE',
  status = 'Now Showing'
WHERE id = 1;

UPDATE movies SET
  title = 'Kantara',
  description = 'A village guardian, land conflict, and ancient ritual collide in a rooted coastal thriller.',
  cast = 'Rishab Shetty, Sapthami Gowda, Kishore',
  duration = 148,
  rating = 8.5,
  genre = 'Thriller',
  language = 'Kannada',
  trailer_url = 'https://www.youtube.com/watch?v=8mrVmf239GU',
  status = 'Now Showing'
WHERE id = 2;

UPDATE movies SET
  title = 'Vikram',
  description = 'A black-ops investigator enters a violent maze of masked men, cartel secrets, and old loyalties.',
  cast = 'Kamal Haasan, Vijay Sethupathi, Fahadh Faasil',
  duration = 174,
  rating = 8.4,
  genre = 'Action',
  language = 'Tamil',
  trailer_url = 'https://www.youtube.com/watch?v=OKBMCL-frPU',
  status = 'Now Showing'
WHERE id = 3;

UPDATE movies SET
  title = 'K.G.F: Chapter 2',
  description = 'Rocky defends his empire while rivals, politics, and vengeance close in from every side.',
  cast = 'Yash, Srinidhi Shetty, Sanjay Dutt, Raveena Tandon',
  duration = 168,
  rating = 8.3,
  genre = 'Action',
  language = 'Kannada',
  trailer_url = 'https://www.youtube.com/watch?v=JKa05nyUmuQ',
  status = 'Now Showing'
WHERE id = 4;

UPDATE movies SET
  title = 'Jawan',
  description = 'A jailer with a hidden past leads a daring mission against corruption and personal betrayal.',
  cast = 'Shah Rukh Khan, Nayanthara, Vijay Sethupathi, Deepika Padukone',
  duration = 169,
  rating = 7.8,
  genre = 'Action',
  language = 'Hindi',
  trailer_url = 'https://www.youtube.com/watch?v=MWOlnZSnXJo',
  status = 'Upcoming'
WHERE id = 5;

UPDATE movies SET
  title = '2018',
  description = 'People from different walks of life fight to survive and help others during the Kerala floods.',
  cast = 'Tovino Thomas, Kunchacko Boban, Asif Ali, Aparna Balamurali',
  duration = 150,
  rating = 8.6,
  genre = 'Drama',
  language = 'Malayalam',
  trailer_url = 'https://www.youtube.com/watch?v=A-vH9y6Vd1Y',
  status = 'Upcoming'
WHERE id = 6;

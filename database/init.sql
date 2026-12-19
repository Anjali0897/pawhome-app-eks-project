CREATE DATABASE IF NOT EXISTS pawhome;
USE pawhome;
CREATE TABLE IF NOT EXISTS pets (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(40) NOT NULL,
  species ENUM('dog','cat','rabbit') NOT NULL, breed VARCHAR(60) NOT NULL, age_years TINYINT NOT NULL,
  about VARCHAR(300) NOT NULL, status ENUM('available','pending','adopted') NOT NULL DEFAULT 'available', INDEX (species, status));
CREATE TABLE IF NOT EXISTS inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY, pet_id INT NOT NULL, name VARCHAR(60) NOT NULL, email VARCHAR(120) NOT NULL,
  message VARCHAR(500) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (pet_id) REFERENCES pets(id));
INSERT INTO pets (name,species,breed,age_years,about) VALUES
('Biscuit','dog','Indie mix',2,'Plays fetch for hours and sleeps through thunderstorms.'),
('Mochi','cat','Persian mix',4,'Quiet lap cat. Needs a home without small children.'),
('Rocky','dog','Labrador',5,'Calm, house-trained and good with other dogs.'),
('Luna','cat','Tabby',1,'Curious kitten who loves window seats.'),
('Clover','rabbit','Dutch',2,'Litter-trained and happy to be hand-fed greens.'),
('Bruno','dog','Beagle',3,'Follows his nose everywhere. Needs a secure garden.');

DROP TABLE IF EXISTS `Patrimoine`;
CREATE TABLE Patrimoine (
  idP INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  genre ENUM ('danse','musique','artisanat','costume') NOT NULL,
  region ENUM('Basse-Guinée','Moyenne-Guinée','Haute-Guinée','Guinée-Forestière') NOT NULL,
  ethnie VARCHAR(100) NOT NULL,
  presentation TEXT,
  dateN DATE NOT NULL,
  imageP VARCHAR(255) NOT NULL
);




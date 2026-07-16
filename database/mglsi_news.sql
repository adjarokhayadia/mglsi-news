CREATE DATABASE IF NOT EXISTS mglsi_news;
USE mglsi_news;

DROP TABLE IF EXISTS Article, Categorie;

CREATE TABLE Categorie(
	id int primary key auto_increment,
	libelle varchar(20)
);

CREATE TABLE Article(
	id int primary key auto_increment,
	titre varchar(255),
	contenu text,
	zone enum('Senegal','International') DEFAULT 'Senegal',
	dateCreation datetime DEFAULT NOW(),
	dateModification datetime DEFAULT NOW(),
	categorie int,
	CONSTRAINT fk_categorie_article FOREIGN KEY(categorie) REFERENCES Categorie(id)
);

INSERT INTO Categorie(libelle) VALUES ('Sport'), ('Santé'), ('Education'), ('Politique'), ('Économie');

INSERT INTO Article (titre, contenu, zone, categorie) VALUES
('Première victoire du Sénégal', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'Senegal', 1),
('Election en Mauritanie', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'International', 4),
('Début de la CAN', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'International', 1),
('Pétrole au Sénégal', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'Senegal', 5),
("Inauguration d'un ENO à l'UVS", 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'Senegal', 3);

-- Pour un environnement local (à adapter/retirer selon ton serveur MySQL)
-- GRANT ALL PRIVILEGES ON mglsi_news.* TO 'mglsi_user'@'localhost' IDENTIFIED BY 'passer';
-- FLUSH PRIVILEGES;

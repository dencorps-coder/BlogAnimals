-- Seeds pour les types d'animaux
-- Ce fichier contient 20 types d'animaux variés

INSERT INTO type (name) VALUES 
('Félins'),
('Poissons'),
('Oiseaux'),
('Reptiles'),
('Amphibiens'),
('Mammifères marins'),
('Primates'),
('Rongeurs'),
('Carnivores'),
('Herbivores'),
('Insectes'),
('Arachnides'),
('Mollusques'),
('Crustacés'),
('Céphalopodes'),
('Échinodermes'),
('Cnidaires'),
('Vers'),
('Annélides'),
('Arthropodes');

-- Vérification du nombre d'insertions
SELECT COUNT(*) as 'Nombre de types ajoutés' FROM type;

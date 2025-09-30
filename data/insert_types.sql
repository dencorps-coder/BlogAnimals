-- Script pour insérer les types d'animaux
-- Utilisez ce script si la commande Symfony ne fonctionne pas

INSERT IGNORE INTO type (name) VALUES 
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

-- Vérifier l'insertion
SELECT COUNT(*) as 'Nombre de types' FROM type;
SELECT * FROM type ORDER BY name;

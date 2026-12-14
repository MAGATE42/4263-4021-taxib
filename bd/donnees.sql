-- Mot de passe des trois comptes : Test1234!

INSERT INTO user (id, nom, prenom, telephone, email, mot_de_passe, role) VALUES
    (1, 'Admin',    'Test', '0340000001', 'admin@taxe.test',        '$2y$10$F1h02ObcAK01VLqNf7w9iuimWiO.dQOyjWjujMSLyUEJ2Jk8GyHAK', 'admin'),
    (2, 'Guichet',  'Test', '0340000002', 'gestionnaire@taxe.test', '$2y$10$F1h02ObcAK01VLqNf7w9iuimWiO.dQOyjWjujMSLyUEJ2Jk8GyHAK', 'manager'),
    (3, 'Voyageur', 'Test', '0340000003', 'voyageur@taxe.test',     '$2y$10$F1h02ObcAK01VLqNf7w9iuimWiO.dQOyjWjujMSLyUEJ2Jk8GyHAK', 'user')
ON CONFLICT DO NOTHING;

INSERT INTO route (id, ville_depart, ville_arrivee, distance) VALUES
    (1, 'Antananarivo', 'Toamasina',    350),
    (2, 'Antananarivo', 'Antsirabe',    170),
    (3, 'Antananarivo', 'Mahajanga',    570),
    (4, 'Antananarivo', 'Fianarantsoa', 410)
ON CONFLICT DO NOTHING;

INSERT INTO category (id, nom, description) VALUES
    (1, 'Simple',  'Service standard'),
    (2, 'VIP',     'Plus de confort'),
    (3, 'Express', 'Moins d''arrêts')
ON CONFLICT DO NOTHING;

INSERT INTO vehicle (id, immatriculation, modele, capacite) VALUES
    (1, '1234 TBA', 'Mercedes Sprinter', 18),
    (2, '5678 TBB', 'Toyota Hiace',      14)
ON CONFLICT DO NOTHING;

-- Un siège par place de chaque véhicule
WITH RECURSIVE n(numero) AS (
    SELECT 1 UNION ALL SELECT numero + 1 FROM n WHERE numero < 100
)
INSERT INTO seat (vehicle_id, numero)
SELECT v.id, n.numero FROM vehicle v JOIN n ON n.numero <= v.capacite
WHERE true
ON CONFLICT DO NOTHING;

-- Dates calculées à partir du jour de l'initialisation
INSERT INTO trip (id, route_id, vehicle_id, category_id, date_depart, heure_depart, prix) VALUES
    (1, 1, 1, 1, date('now', '+1 day'),  '07:00', 40000),
    (2, 2, 2, 2, date('now', '+1 day'),  '08:30', 20000),
    (3, 3, 1, 3, date('now', '+3 days'), '18:00', 60000),
    (4, 4, 2, 1, date('now', '+4 days'), '06:30', 45000)
ON CONFLICT DO NOTHING;
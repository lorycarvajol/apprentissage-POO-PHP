-- ================================================================
-- Fichier : seed_data_simple.sql
-- Description : Données de démarrage (version simplifiée)
-- ================================================================

USE apprentissage_poo;

-- ================================================================
-- Insertion des chapitres pour chaque module
-- ================================================================

-- MODULE 1 : Fondamentaux de la POO (Chapitres 1-3)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(1, 'Introduction à la Programmation Orientée Objet', 'Découvrir les paradigmes de programmation et les 4 piliers de la POO', 1),
(1, 'Premières classes et objets', 'Créer et utiliser des classes et objets en PHP', 2),
(1, 'Constructeurs et Destructeurs', 'Maîtriser le cycle de vie des objets', 3);

-- MODULE 2 : Encapsulation (Chapitres 4-6)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(2, 'Visibilité et encapsulation', 'Comprendre public, private et protected', 4),
(2, 'Accesseurs et Mutateurs', 'Implémenter getters et setters correctement', 5),
(2, 'Méthodes et propriétés statiques', 'Utiliser static et les constantes de classe', 6);

-- MODULE 3 : Héritage (Chapitres 7-9)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(3, 'Héritage simple', 'Maîtriser extends et la relation parent-enfant', 7),
(3, 'Surcharge et redéfinition', 'Redéfinir des méthodes et utiliser parent::', 8),
(3, 'Classes abstraites', 'Utiliser l\'abstraction pour structurer le code', 9);

-- MODULE 4 : Polymorphisme et Interfaces (Chapitres 10-11)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(4, 'Les interfaces', 'Définir et implémenter des contrats avec implements', 10),
(4, 'Polymorphisme', 'Comprendre le polymorphisme par héritage et interface', 11);

-- MODULE 5 : Concepts avancés essentiels (Chapitres 12-14)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(5, 'Les Traits', 'Réutiliser du code avec les traits', 12),
(5, 'Namespaces et organisation du code', 'Organiser le code avec les namespaces et PSR-4', 13),
(5, 'Gestion des erreurs avec les exceptions', 'Gérer les erreurs avec try, catch, finally', 14);

-- MODULE 6 : POO et Base de données MySQL (Chapitres 15-18)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(6, 'Introduction à PDO orienté objet', 'Utiliser PDO de manière orientée objet', 15),
(6, 'Mapping Objet-Relationnel simple', 'Mapper les tables en classes', 16),
(6, 'Classe Model de base', 'Créer une classe Model réutilisable', 17),
(6, 'Relations entre objets et BDD', 'Gérer les relations One-to-Many et Many-to-Many', 18);

-- ================================================================
-- Insertion d'exemples de théories (Chapitre 1)
-- ================================================================

INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time) VALUES
(1, 'Qu\'est-ce que la POO ?', 'La Programmation Orientée Objet (POO) est un paradigme de programmation qui utilise des "objets" pour modéliser des données et des comportements. Contrairement à la programmation procédurale où les données et les fonctions sont séparées, la POO regroupe les données (propriétés) et les comportements (méthodes) dans des objets.', 1, 15),
(1, 'Les concepts clés de la POO', 'Les 4 piliers de la POO sont : l\'encapsulation (regrouper données et méthodes), l\'abstraction (cacher la complexité), l\'héritage (créer des classes à partir d\'autres classes) et le polymorphisme (un objet peut prendre plusieurs formes).', 2, 20),
(1, 'Les objets dans le monde réel', 'La POO s\'inspire du monde réel. Une voiture possède des attributs (marque, modèle, couleur) et des méthodes (démarrer, arrêter, accélérer). Chaque voiture est un objet unique créé à partir de la classe Voiture.', 3, 10);

-- Chapitre 2
INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time) VALUES
(2, 'Syntaxe de base d\'une classe en PHP', 'En PHP, une classe se déclare avec le mot-clé class suivi du nom de la classe (en PascalCase). Elle contient des propriétés (variables) et des méthodes (fonctions).', 1, 10),
(2, 'Propriétés et méthodes simples', 'Les propriétés sont des variables qui appartiennent à une classe. Les méthodes sont des fonctions qui appartiennent à une classe et peuvent manipuler ces propriétés.', 2, 15),
(2, 'La variable $this', '$this est une variable spéciale qui fait référence à l\'objet courant. Elle permet d\'accéder aux propriétés et méthodes de l\'objet depuis l\'intérieur de la classe.', 3, 12);

<?php

/**
 * Script de migration de base de données
 * Exécute les fichiers SQL pour créer le schéma et insérer les données initiales
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Couleurs pour le terminal
class Color {
    const GREEN = "\033[32m";
    const RED = "\033[31m";
    const YELLOW = "\033[33m";
    const BLUE = "\033[34m";
    const RESET = "\033[0m";
}

echo Color::BLUE . "=================================================\n" . Color::RESET;
echo Color::BLUE . "   Migration de la base de données\n" . Color::RESET;
echo Color::BLUE . "=================================================\n\n" . Color::RESET;

// Configuration de la connexion (sans spécifier la base de données pour la créer)
$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_NAME'] ?? 'apprentissage_poo';
$username = $_ENV['DB_USER'] ?? 'root';
$password = $_ENV['DB_PASS'] ?? '';

try {
    // Connexion sans base de données spécifique
    echo Color::YELLOW . "[1/3] Connexion au serveur MySQL...\n" . Color::RESET;
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo Color::GREEN . "✓ Connexion établie\n\n" . Color::RESET;

    // Exécution du fichier schema.sql
    echo Color::YELLOW . "[2/3] Création du schéma de base de données...\n" . Color::RESET;
    $schemaFile = __DIR__ . '/schema.sql';

    if (!file_exists($schemaFile)) {
        throw new Exception("Fichier schema.sql non trouvé");
    }

    $schema = file_get_contents($schemaFile);

    // Séparer les requêtes SQL (par point-virgule)
    $statements = array_filter(
        array_map('trim', explode(';', $schema)),
        fn($stmt) => !empty($stmt) && !preg_match('/^--/', $stmt)
    );

    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignorer les erreurs de tables déjà existantes
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo Color::RED . "Erreur: " . $e->getMessage() . "\n" . Color::RESET;
                }
            }
        }
    }

    echo Color::GREEN . "✓ Schéma créé avec succès\n" . Color::RESET;
    echo "  - Database: $dbname\n";
    echo "  - Tables: users, modules, chapitres, theories, exercices, etc.\n\n";

    // Exécution du fichier seed_data_simple.sql
    echo Color::YELLOW . "[3/3] Insertion des données initiales...\n" . Color::RESET;
    $seedFile = __DIR__ . '/seed_data_simple.sql';

    if (file_exists($seedFile)) {
        $seedData = file_get_contents($seedFile);

        $statements = array_filter(
            array_map('trim', explode(';', $seedData)),
            fn($stmt) => !empty($stmt) && !preg_match('/^--/', $stmt)
        );

        foreach ($statements as $statement) {
            if (!empty($statement)) {
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    // Continuer même en cas d'erreur (données déjà existantes)
                    if (strpos($e->getMessage(), 'Duplicate entry') === false) {
                        echo Color::RED . "Warning: " . $e->getMessage() . "\n" . Color::RESET;
                    }
                }
            }
        }

        echo Color::GREEN . "✓ Données initiales insérées\n" . Color::RESET;
        echo "  - 6 modules de formation\n";
        echo "  - 18 chapitres\n";
        echo "  - Exemples de théories et exercices\n";
        echo "  - 5 badges par défaut\n\n";
    }

    // Afficher les statistiques
    $pdo->exec("USE $dbname");

    $stats = [
        'modules' => $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn(),
        'chapitres' => $pdo->query("SELECT COUNT(*) FROM chapitres")->fetchColumn(),
        'theories' => $pdo->query("SELECT COUNT(*) FROM theories")->fetchColumn(),
        'exercices' => $pdo->query("SELECT COUNT(*) FROM exercices")->fetchColumn(),
        'badges' => $pdo->query("SELECT COUNT(*) FROM badges")->fetchColumn(),
    ];

    echo Color::BLUE . "=================================================\n" . Color::RESET;
    echo Color::GREEN . "✓ Migration terminée avec succès !\n\n" . Color::RESET;
    echo "Statistiques :\n";
    echo "  - Modules: {$stats['modules']}\n";
    echo "  - Chapitres: {$stats['chapitres']}\n";
    echo "  - Théories: {$stats['theories']}\n";
    echo "  - Exercices: {$stats['exercices']}\n";
    echo "  - Badges: {$stats['badges']}\n";
    echo Color::BLUE . "=================================================\n" . Color::RESET;

} catch (PDOException $e) {
    echo Color::RED . "\n✗ Erreur de connexion à la base de données:\n" . Color::RESET;
    echo Color::RED . $e->getMessage() . "\n\n" . Color::RESET;
    echo "Vérifiez vos paramètres dans le fichier .env :\n";
    echo "  - DB_HOST: $host\n";
    echo "  - DB_PORT: $port\n";
    echo "  - DB_USER: $username\n";
    echo "  - DB_NAME: $dbname\n";
    exit(1);
} catch (Exception $e) {
    echo Color::RED . "\n✗ Erreur: " . $e->getMessage() . "\n" . Color::RESET;
    exit(1);
}

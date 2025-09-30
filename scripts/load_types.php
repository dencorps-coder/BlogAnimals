<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entity\Type;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

// Configuration de Doctrine
$config = \Doctrine\ORM\Tools\Setup::createAnnotationMetadataConfiguration(
    [__DIR__ . '/../src/Entity'],
    true
);

$connectionParams = [
    'driver' => 'pdo_mysql',
    'host' => $_ENV['DATABASE_URL'] ?? 'localhost',
    'user' => $_ENV['DATABASE_USER'] ?? 'root',
    'password' => $_ENV['DATABASE_PASSWORD'] ?? '',
    'dbname' => $_ENV['DATABASE_NAME'] ?? 'blog_animals',
];

$entityManager = \Doctrine\ORM\EntityManager::create($connectionParams, $config);

// Types d'animaux à insérer
$types = [
    'Félins',
    'Poissons', 
    'Oiseaux',
    'Reptiles',
    'Amphibiens',
    'Mammifères marins',
    'Primates',
    'Rongeurs',
    'Carnivores',
    'Herbivores',
    'Insectes',
    'Arachnides',
    'Mollusques',
    'Crustacés',
    'Céphalopodes',
    'Échinodermes',
    'Cnidaires',
    'Vers',
    'Annélides',
    'Arthropodes'
];

echo "🐾 Chargement des types d'animaux...\n\n";

$count = 0;
foreach ($types as $typeName) {
    // Vérifier si le type existe déjà
    $existingType = $entityManager->getRepository(Type::class)
        ->findOneBy(['name' => $typeName]);

    if (!$existingType) {
        $type = new Type();
        $type->setName($typeName);
        
        $entityManager->persist($type);
        $count++;
        
        echo "✓ Ajouté: {$typeName}\n";
    } else {
        echo "⚠ Déjà existant: {$typeName}\n";
    }
}

$entityManager->flush();

echo "\n🎉 Chargement terminé ! {$count} nouveaux types ajoutés.\n";

<?php

namespace App\Command;

use App\Entity\Type;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:check-types',
    description: 'Vérifie et charge les types d\'animaux si nécessaire',
)]
class CheckTypesCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Vérifier si des types existent
        $existingTypes = $this->entityManager->getRepository(Type::class)->findAll();
        
        if (empty($existingTypes)) {
            $io->warning('Aucun type d\'animal trouvé. Chargement des types...');
            
            // Charger les types
            $types = [
                'Félins', 'Poissons', 'Oiseaux', 'Reptiles', 'Amphibiens',
                'Mammifères marins', 'Primates', 'Rongeurs', 'Carnivores', 'Herbivores',
                'Insectes', 'Arachnides', 'Mollusques', 'Crustacés', 'Céphalopodes',
                'Échinodermes', 'Cnidaires', 'Vers', 'Annélides', 'Arthropodes'
            ];

            foreach ($types as $typeName) {
                $type = new Type();
                $type->setName($typeName);
                $this->entityManager->persist($type);
            }

            $this->entityManager->flush();
            $io->success('Types d\'animaux chargés avec succès !');
        } else {
            $io->info(sprintf('✅ %d types d\'animaux trouvés dans la base de données.', count($existingTypes)));
            
            // Afficher les types existants
            $io->section('Types disponibles :');
            foreach ($existingTypes as $type) {
                $io->text("• {$type->getName()}");
            }
        }

        return Command::SUCCESS;
    }
}

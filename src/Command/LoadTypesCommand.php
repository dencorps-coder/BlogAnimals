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
    name: 'app:load-types',
    description: 'Charge les types d\'animaux dans la base de données',
)]
class LoadTypesCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Liste des 20 types d'animaux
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

        $io->title('Chargement des types d\'animaux...');

        $count = 0;
        foreach ($types as $typeName) {
            // Vérifier si le type existe déjà
            $existingType = $this->entityManager->getRepository(Type::class)
                ->findOneBy(['name' => $typeName]);

            if (!$existingType) {
                $type = new Type();
                $type->setName($typeName);
                
                $this->entityManager->persist($type);
                $count++;
                
                $io->text("✓ Ajouté: {$typeName}");
            } else {
                $io->text("⚠ Déjà existant: {$typeName}");
            }
        }

        $this->entityManager->flush();

        $io->success("Chargement terminé ! {$count} nouveaux types ajoutés.");

        return Command::SUCCESS;
    }
}

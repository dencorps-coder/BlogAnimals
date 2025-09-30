<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250101000005 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Changement du champ image vers imageName pour l\'upload de fichiers';
    }

    public function up(Schema $schema): void
    {
        // Supprimer l'ancien champ image s'il existe
        $this->addSql('ALTER TABLE animals DROP COLUMN IF EXISTS image');
        
        // Ajouter le nouveau champ imageName s'il n'existe pas
        $this->addSql('ALTER TABLE animals ADD imageName VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE animals DROP COLUMN imageName');
        $this->addSql('ALTER TABLE animals ADD image VARCHAR(255) DEFAULT NULL');
    }
}

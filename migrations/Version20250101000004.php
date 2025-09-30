<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250101000004 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout du champ created_at pour le timestamp';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE animals ADD created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE animals DROP created_at');
    }
}

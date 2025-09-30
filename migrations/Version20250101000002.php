<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration pour ajouter les nouvelles fonctionnalités du blog d'animaux
 */
final class Version20250101000002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout des fonctionnalités blog : images, commentaires, dates';
    }

    public function up(Schema $schema): void
    {
        // Supprimer les anciennes tables
        $this->addSql('DROP TABLE IF EXISTS animals');
        $this->addSql('DROP TABLE IF EXISTS comment');
        $this->addSql('DROP TABLE IF EXISTS type');

        // Recréer la table type
        $this->addSql('CREATE TABLE type (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Recréer la table comment avec la nouvelle structure
        $this->addSql('CREATE TABLE comment (id INT AUTO_INCREMENT NOT NULL, animal_id INT NOT NULL, content LONGTEXT NOT NULL, author_name VARCHAR(255) NOT NULL, author_email VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', is_approved TINYINT(1) NOT NULL, INDEX IDX_9474526C8E962C16 (animal_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Recréer la table animals avec la nouvelle structure
        $this->addSql('CREATE TABLE animals (id INT AUTO_INCREMENT NOT NULL, type_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, image_name VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_966C69DD714819A0 (type_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Contraintes de clés étrangères
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526C8E962C16 FOREIGN KEY (animal_id) REFERENCES animals (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD714819A0 FOREIGN KEY (type_id) REFERENCES type (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE comment DROP FOREIGN KEY FK_9474526C8E962C16');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD714819A0');
        $this->addSql('DROP TABLE comment');
        $this->addSql('DROP TABLE animals');
        $this->addSql('DROP TABLE type');
    }
}

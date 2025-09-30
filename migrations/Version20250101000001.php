<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration pour créer les tables des entités Animals, Type et Comment
 */
final class Version20250101000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des tables animals, type et comment avec les bonnes relations';
    }

    public function up(Schema $schema): void
    {
        // Table type
        $this->addSql('CREATE TABLE type (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Table comment
        $this->addSql('CREATE TABLE comment (id INT AUTO_INCREMENT NOT NULL, comment_text VARCHAR(2000) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Table animals
        $this->addSql('CREATE TABLE animals (id INT AUTO_INCREMENT NOT NULL, type_id INT DEFAULT NULL, comment_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, description VARCHAR(1000) NOT NULL, INDEX IDX_966C69DD714819A0 (type_id), INDEX IDX_966C69DDF8697D13 (comment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Contraintes de clés étrangères
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD714819A0 FOREIGN KEY (type_id) REFERENCES type (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DDF8697D13 FOREIGN KEY (comment_id) REFERENCES comment (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD714819A0');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DDF8697D13');
        $this->addSql('DROP TABLE animals');
        $this->addSql('DROP TABLE comment');
        $this->addSql('DROP TABLE type');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250930075501 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animals CHANGE id id INT AUTO_INCREMENT NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD714819A0 FOREIGN KEY (type_id_id) REFERENCES type (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DDF8697D13 FOREIGN KEY (comment_id) REFERENCES comment (id)');
        $this->addSql('CREATE INDEX IDX_966C69DD714819A0 ON animals (type_id_id)');
        $this->addSql('CREATE INDEX IDX_966C69DDF8697D13 ON animals (comment_id)');
        $this->addSql('ALTER TABLE comment DROP comment_id, CHANGE id id INT AUTO_INCREMENT NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE type CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE id id BIGINT AUTO_INCREMENT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animals MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD714819A0');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DDF8697D13');
        $this->addSql('DROP INDEX IDX_966C69DD714819A0 ON animals');
        $this->addSql('DROP INDEX IDX_966C69DDF8697D13 ON animals');
        $this->addSql('DROP INDEX `primary` ON animals');
        $this->addSql('ALTER TABLE animals CHANGE id id INT NOT NULL');
        $this->addSql('ALTER TABLE comment MODIFY id INT NOT NULL');
        $this->addSql('DROP INDEX `primary` ON comment');
        $this->addSql('ALTER TABLE comment ADD comment_id INT DEFAULT NULL, CHANGE id id INT NOT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE id id BIGINT NOT NULL');
        $this->addSql('ALTER TABLE type CHANGE id id INT NOT NULL');
    }
}

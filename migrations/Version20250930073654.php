<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250930073654 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DDF8697D13');
        $this->addSql('DROP INDEX IDX_966C69DDF8697D13 ON animals');
        $this->addSql('ALTER TABLE animals CHANGE comment_id animal_comment_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD259CA5F7 FOREIGN KEY (animal_comment_id) REFERENCES comment (id)');
        $this->addSql('CREATE INDEX IDX_966C69DD259CA5F7 ON animals (animal_comment_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD259CA5F7');
        $this->addSql('DROP INDEX IDX_966C69DD259CA5F7 ON animals');
        $this->addSql('ALTER TABLE animals CHANGE animal_comment_id comment_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DDF8697D13 FOREIGN KEY (comment_id) REFERENCES comment (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_966C69DDF8697D13 ON animals (comment_id)');
    }
}

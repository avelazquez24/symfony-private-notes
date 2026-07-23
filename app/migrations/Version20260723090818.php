<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260723090818 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add note_related_note join table to link notes together';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE note_related_note (note_id INT NOT NULL, related_note_id INT NOT NULL, INDEX IDX_5344EF98CFBDF6ED (note_id), INDEX IDX_5344EF9862BB78E1 (related_note_id), PRIMARY KEY(note_id, related_note_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE note_related_note ADD CONSTRAINT FK_5344EF98CFBDF6ED FOREIGN KEY (note_id) REFERENCES note (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE note_related_note ADD CONSTRAINT FK_5344EF9862BB78E1 FOREIGN KEY (related_note_id) REFERENCES note (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE note_related_note DROP FOREIGN KEY FK_5344EF98CFBDF6ED');
        $this->addSql('ALTER TABLE note_related_note DROP FOREIGN KEY FK_5344EF9862BB78E1');
        $this->addSql('DROP TABLE note_related_note');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260723101500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename note_related_note indexes to match Doctrine naming strategy';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE note_related_note RENAME INDEX IDX_5344EF98CFBDF6ED TO IDX_B95B902926ED0855');
        $this->addSql('ALTER TABLE note_related_note RENAME INDEX IDX_5344EF9862BB78E1 TO IDX_B95B902919F4C2');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE note_related_note RENAME INDEX IDX_B95B902926ED0855 TO IDX_5344EF98CFBDF6ED');
        $this->addSql('ALTER TABLE note_related_note RENAME INDEX IDX_B95B902919F4C2 TO IDX_5344EF9862BB78E1');
    }
}

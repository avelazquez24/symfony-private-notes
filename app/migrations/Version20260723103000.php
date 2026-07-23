<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260723103000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix truncated related_note_id index name on note_related_note';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE note_related_note RENAME INDEX IDX_B95B902919F4C2 TO IDX_B95B902919F4C2F0');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE note_related_note RENAME INDEX IDX_B95B902919F4C2F0 TO IDX_B95B902919F4C2');
    }
}

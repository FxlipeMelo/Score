<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230094239 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE game_statistics (id INT AUTO_INCREMENT NOT NULL, home_score INT NOT NULL, away_score INT NOT NULL, metrics JSON NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE game ADD statistics_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE game ADD CONSTRAINT FK_232B318C9A2595B2 FOREIGN KEY (statistics_id) REFERENCES game_statistics (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_232B318C9A2595B2 ON game (statistics_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE game DROP FOREIGN KEY FK_232B318C9A2595B2');
        $this->addSql('DROP INDEX UNIQ_232B318C9A2595B2 ON game');
        $this->addSql('ALTER TABLE game DROP statistics_id');
        $this->addSql('DROP TABLE game_statistics');
    }
}

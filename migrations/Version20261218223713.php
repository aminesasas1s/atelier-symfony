<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218223713 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE intervention ADD COLUMN description VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE machine ADD COLUMN serie VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE machine ADD COLUMN marque VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE piece ADD COLUMN nom VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__intervention AS SELECT id, statut, date, machine_id FROM intervention');
        $this->addSql('DROP TABLE intervention');
        $this->addSql('CREATE TABLE intervention (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, statut VARCHAR(255) NOT NULL, date DATETIME NOT NULL, machine_id INTEGER DEFAULT NULL, CONSTRAINT FK_D11814ABF6B75B26 FOREIGN KEY (machine_id) REFERENCES machine (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO intervention (id, statut, date, machine_id) SELECT id, statut, date, machine_id FROM __temp__intervention');
        $this->addSql('DROP TABLE __temp__intervention');
        $this->addSql('CREATE INDEX IDX_D11814ABF6B75B26 ON intervention (machine_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__machine AS SELECT id, personne_id FROM machine');
        $this->addSql('DROP TABLE machine');
        $this->addSql('CREATE TABLE machine (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, personne_id INTEGER DEFAULT NULL, CONSTRAINT FK_1505DF84A21BD112 FOREIGN KEY (personne_id) REFERENCES personne (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO machine (id, personne_id) SELECT id, personne_id FROM __temp__machine');
        $this->addSql('DROP TABLE __temp__machine');
        $this->addSql('CREATE INDEX IDX_1505DF84A21BD112 ON machine (personne_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__piece AS SELECT id FROM piece');
        $this->addSql('DROP TABLE piece');
        $this->addSql('CREATE TABLE piece (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL)');
        $this->addSql('INSERT INTO piece (id) SELECT id FROM __temp__piece');
        $this->addSql('DROP TABLE __temp__piece');
    }
}

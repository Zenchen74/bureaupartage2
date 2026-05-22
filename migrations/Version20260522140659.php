<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260522140659 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE num_velo (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reservation_velo (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, velo_id INT NOT NULL, date DATE NOT NULL, INDEX IDX_2370BC9DA76ED395 (user_id), INDEX IDX_2370BC9DEC6AC5BD (velo_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_velo (id INT AUTO_INCREMENT NOT NULL, type_velo_id INT NOT NULL, nom_type VARCHAR(255) NOT NULL, INDEX IDX_E246B4FDC44BAA48 (type_velo_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE velo (id INT AUTO_INCREMENT NOT NULL, num_velo VARCHAR(255) NOT NULL, date_mise_en_circulation DATE NOT NULL, en_maintenance TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE reservation_velo ADD CONSTRAINT FK_2370BC9DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE reservation_velo ADD CONSTRAINT FK_2370BC9DEC6AC5BD FOREIGN KEY (velo_id) REFERENCES velo (id)');
        $this->addSql('ALTER TABLE type_velo ADD CONSTRAINT FK_E246B4FDC44BAA48 FOREIGN KEY (type_velo_id) REFERENCES type_velo (id)');
        $this->addSql('ALTER TABLE salle ADD reservable TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation_velo DROP FOREIGN KEY FK_2370BC9DA76ED395');
        $this->addSql('ALTER TABLE reservation_velo DROP FOREIGN KEY FK_2370BC9DEC6AC5BD');
        $this->addSql('ALTER TABLE type_velo DROP FOREIGN KEY FK_E246B4FDC44BAA48');
        $this->addSql('DROP TABLE num_velo');
        $this->addSql('DROP TABLE reservation_velo');
        $this->addSql('DROP TABLE type_velo');
        $this->addSql('DROP TABLE velo');
        $this->addSql('ALTER TABLE salle DROP reservable');
    }
}

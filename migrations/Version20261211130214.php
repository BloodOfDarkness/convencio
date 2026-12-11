<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211130214 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE internship_session (id INT AUTO_INCREMENT NOT NULL, school_year VARCHAR(20) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contract ADD internship_session_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F2859F95F6108 FOREIGN KEY (internship_session_id) REFERENCES internship_session (id)');
        $this->addSql('CREATE INDEX IDX_E98F2859F95F6108 ON contract (internship_session_id)');
        $this->addSql('ALTER TABLE internship_date DROP FOREIGN KEY FK_E9B0A9AC5FB14BA7');
        $this->addSql('DROP INDEX IDX_E9B0A9AC5FB14BA7 ON internship_date');
        $this->addSql('ALTER TABLE internship_date CHANGE level_id internship_session_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE internship_date ADD CONSTRAINT FK_E9B0A9ACF95F6108 FOREIGN KEY (internship_session_id) REFERENCES internship_session (id)');
        $this->addSql('CREATE INDEX IDX_E9B0A9ACF95F6108 ON internship_date (internship_session_id)');
        $this->addSql('ALTER TABLE level ADD internship_session_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE level ADD CONSTRAINT FK_9AEACC13F95F6108 FOREIGN KEY (internship_session_id) REFERENCES internship_session (id)');
        $this->addSql('CREATE INDEX IDX_9AEACC13F95F6108 ON level (internship_session_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F2859F95F6108');
        $this->addSql('ALTER TABLE internship_date DROP FOREIGN KEY FK_E9B0A9ACF95F6108');
        $this->addSql('ALTER TABLE level DROP FOREIGN KEY FK_9AEACC13F95F6108');
        $this->addSql('DROP TABLE internship_session');
        $this->addSql('DROP INDEX IDX_E98F2859F95F6108 ON contract');
        $this->addSql('ALTER TABLE contract DROP internship_session_id');
        $this->addSql('DROP INDEX IDX_E9B0A9ACF95F6108 ON internship_date');
        $this->addSql('ALTER TABLE internship_date CHANGE internship_session_id level_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE internship_date ADD CONSTRAINT FK_E9B0A9AC5FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('CREATE INDEX IDX_E9B0A9AC5FB14BA7 ON internship_date (level_id)');
        $this->addSql('DROP INDEX IDX_9AEACC13F95F6108 ON level');
        $this->addSql('ALTER TABLE level DROP internship_session_id');
    }
}

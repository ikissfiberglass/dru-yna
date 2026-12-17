<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217171559 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add measurement definitions, related metadata and friend invitations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE category (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                name VARCHAR(100) NOT NULL,
                color VARCHAR(7) NOT NULL,
                owner_id INTEGER DEFAULT NULL,
                CONSTRAINT FK_64C19C17E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE INDEX IDX_64C19C17E3C61F9 ON category (owner_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE friendship (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                status VARCHAR(255) NOT NULL,
                pair_key VARCHAR(45) NOT NULL,
                requester_id INTEGER NOT NULL,
                recipient_id INTEGER NOT NULL,
                CONSTRAINT FK_7234A45FED442CF4 FOREIGN KEY (requester_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE,
                CONSTRAINT FK_7234A45FE92F8F78 FOREIGN KEY (recipient_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX uniq_friendship_pair ON friendship (pair_key)');
        $this->addSql('CREATE INDEX IDX_7234A45FED442CF4 ON friendship (requester_id)');
        $this->addSql('CREATE INDEX IDX_7234A45FE92F8F78 ON friendship (recipient_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE measurement_unit (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                symbol VARCHAR(24) NOT NULL,
                dimension VARCHAR(32) DEFAULT NULL,
                factor_to_base NUMERIC(18, 9) DEFAULT NULL,
                owner_id INTEGER DEFAULT NULL,
                CONSTRAINT FK_AF2DE8027E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE INDEX IDX_AF2DE8027E3C61F9 ON measurement_unit (owner_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE measurement_variable (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                name VARCHAR(100) NOT NULL,
                kind VARCHAR(32) NOT NULL,
                visibility VARCHAR(255) NOT NULL,
                pinned BOOLEAN NOT NULL,
                owner_id INTEGER NOT NULL,
                unit_id INTEGER NOT NULL,
                category_id INTEGER DEFAULT NULL,
                CONSTRAINT FK_FF009A2C7E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE,
                CONSTRAINT FK_FF009A2CF8BD700D FOREIGN KEY (unit_id) REFERENCES measurement_unit (id) ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE,
                CONSTRAINT FK_FF009A2C12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE INDEX IDX_FF009A2C7E3C61F9 ON measurement_variable (owner_id)');
        $this->addSql('CREATE INDEX IDX_FF009A2CF8BD700D ON measurement_variable (unit_id)');
        $this->addSql('CREATE INDEX IDX_FF009A2C12469DE2 ON measurement_variable (category_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE measurement_variable_tag (
                variable_id INTEGER NOT NULL,
                tag_id INTEGER NOT NULL,
                PRIMARY KEY (variable_id, tag_id),
                CONSTRAINT FK_79806C54F3037E8E FOREIGN KEY (variable_id) REFERENCES measurement_variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE,
                CONSTRAINT FK_79806C54BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE INDEX IDX_79806C54F3037E8E ON measurement_variable_tag (variable_id)');
        $this->addSql('CREATE INDEX IDX_79806C54BAD26311 ON measurement_variable_tag (tag_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE tag (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                name VARCHAR(100) NOT NULL,
                owner_id INTEGER NOT NULL,
                CONSTRAINT FK_389B7837E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX uniq_tag_pair ON tag (owner_id, name)');
        $this->addSql('CREATE INDEX IDX_389B7837E3C61F9 ON tag (owner_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE measurement_variable_tag');
        $this->addSql('DROP TABLE measurement_variable');
        $this->addSql('DROP TABLE measurement_unit');
        $this->addSql('DROP TABLE tag');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE friendship');
    }
}

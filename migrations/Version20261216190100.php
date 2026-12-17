<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216190100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'WYK-23 Add optional profile details to user accounts.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE "user" ADD COLUMN body_mass_kg NUMERIC(8, 3) DEFAULT NULL');
        $this->addSql('ALTER TABLE "user" ADD COLUMN height_cm NUMERIC(7, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE "user" ADD COLUMN profile_goal VARCHAR(24) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE "user" DROP COLUMN profile_goal');
        $this->addSql('ALTER TABLE "user" DROP COLUMN height_cm');
        $this->addSql('ALTER TABLE "user" DROP COLUMN body_mass_kg');
    }
}

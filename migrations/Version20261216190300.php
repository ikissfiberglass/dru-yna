<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216190300 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Assign independent profile photo keys to existing accounts.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE "user" ADD COLUMN avatar_key VARCHAR(39) DEFAULT NULL');
        $this->addSql('UPDATE "user" SET avatar_key = \'legacy_\' || LOWER(HEX(RANDOMBLOB(16)))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_AVATAR_KEY ON "user" (avatar_key)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_USER_AVATAR_KEY');
        $this->addSql('ALTER TABLE "user" DROP COLUMN avatar_key');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use App\Entity\User;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216190400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Enforce unique usernames regardless of letter case.';
    }

    public function up(Schema $schema): void
    {
        $owners = [];
        if ($this->connection->createSchemaManager()->tablesExist(['user'])) {
            foreach ($this->connection->iterateAssociative('SELECT id, username FROM "user" ORDER BY id') as $account) {
                $key = User::normalizeUsername($account['username']);
                if (isset($owners[$key])) {
                    $this->abortIf(true, sprintf(
                        'Duplicate username for accounts %d and %d. Resolve the duplicate before retrying.',
                        $owners[$key], $account['id'],
                    ));
                }
                $owners[$key] = $account['id'];
            }
        }

        $this->addSql('ALTER TABLE "user" ADD COLUMN username_key VARCHAR(180) DEFAULT NULL');
        foreach ($owners as $key => $id) {
            $this->addSql('UPDATE "user" SET username_key = ? WHERE id = ?', [(string) $key, $id]);
        }
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_USERNAME_KEY ON "user" (username_key)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_USER_USERNAME_KEY');
        $this->addSql('ALTER TABLE "user" DROP COLUMN username_key');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217213201 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Complete the shared data model and add Firebase notification registration';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE category_share (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, permission VARCHAR(255) NOT NULL, category_id INTEGER NOT NULL, grantee_id INTEGER NOT NULL, CONSTRAINT FK_735D21312469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_735D2139DB5A748 FOREIGN KEY (grantee_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_category_share_pair ON category_share (category_id, grantee_id)');
        $this->addSql('CREATE INDEX IDX_735D21312469DE2 ON category_share (category_id)');
        $this->addSql('CREATE INDEX IDX_735D2139DB5A748 ON category_share (grantee_id)');
        $this->addSql('CREATE TABLE goal (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, target_value NUMERIC(14, 4) NOT NULL, deadline DATE DEFAULT NULL, status VARCHAR(255) NOT NULL, achieved_at DATETIME DEFAULT NULL, manual_milestones BOOLEAN NOT NULL, variable_id INTEGER NOT NULL, CONSTRAINT FK_FCDCEB2EF3037E8E FOREIGN KEY (variable_id) REFERENCES measurement_variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_FCDCEB2EF3037E8E ON goal (variable_id)');
        $this->addSql('CREATE TABLE goal_milestone (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, target_value NUMERIC(14, 4) NOT NULL, goal_id INTEGER NOT NULL, CONSTRAINT FK_19AB3D34667D1AFE FOREIGN KEY (goal_id) REFERENCES goal (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_19AB3D34667D1AFE ON goal_milestone (goal_id)');
        $this->addSql('CREATE TABLE hidden_viewer (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, owner_id INTEGER NOT NULL, viewer_id INTEGER NOT NULL, CONSTRAINT FK_62E8BA527E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_62E8BA526C59C752 FOREIGN KEY (viewer_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_hidden_viewer_pair ON hidden_viewer (owner_id, viewer_id)');
        $this->addSql('CREATE INDEX IDX_62E8BA527E3C61F9 ON hidden_viewer (owner_id)');
        $this->addSql('CREATE INDEX IDX_62E8BA526C59C752 ON hidden_viewer (viewer_id)');
        $this->addSql('CREATE TABLE observation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, observed_on DATE NOT NULL, value NUMERIC(14, 4) NOT NULL, variable_id INTEGER NOT NULL, CONSTRAINT FK_C576DBE0F3037E8E FOREIGN KEY (variable_id) REFERENCES measurement_variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_observation_lookup ON observation (variable_id, observed_on)');
        $this->addSql('CREATE INDEX IDX_C576DBE0F3037E8E ON observation (variable_id)');
        $this->addSql('CREATE TABLE push_subscription (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, endpoint VARCHAR(2048) NOT NULL, public_key VARCHAR(255) NOT NULL, auth_token VARCHAR(255) NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_562830F3A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_562830F3C4420F7B ON push_subscription (endpoint)');
        $this->addSql('CREATE INDEX IDX_562830F3A76ED395 ON push_subscription (user_id)');
        $this->addSql('CREATE TABLE reminder (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, kind VARCHAR(255) NOT NULL, scheduled_at DATETIME NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_40374F40A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_reminder_lookup ON reminder (user_id, scheduled_at)');
        $this->addSql('CREATE INDEX IDX_40374F40A76ED395 ON reminder (user_id)');
        $this->addSql('CREATE TABLE training_session (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, activity_date DATE NOT NULL, activity_type VARCHAR(80) NOT NULL, description CLOB DEFAULT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_D7A45DAA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_training_session_lookup ON training_session (user_id, activity_date)');
        $this->addSql('CREATE INDEX IDX_D7A45DAA76ED395 ON training_session (user_id)');
        $this->addSql('CREATE TABLE user_block (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, blocker_id INTEGER NOT NULL, blocked_id INTEGER NOT NULL, CONSTRAINT FK_61D96C7A548D5975 FOREIGN KEY (blocker_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_61D96C7A21FF5136 FOREIGN KEY (blocked_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_user_block_pair ON user_block (blocker_id, blocked_id)');
        $this->addSql('CREATE INDEX IDX_61D96C7A548D5975 ON user_block (blocker_id)');
        $this->addSql('CREATE INDEX IDX_61D96C7A21FF5136 ON user_block (blocked_id)');
        $this->addSql('CREATE TABLE user_settings (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, language VARCHAR(5) NOT NULL, theme VARCHAR(16) NOT NULL, profile_visibility VARCHAR(255) NOT NULL, push_enabled BOOLEAN NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_5C844C5A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5C844C5A76ED395 ON user_settings (user_id)');
        $this->addSql('CREATE TABLE variable_template (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, kind VARCHAR(32) NOT NULL, unit_id INTEGER NOT NULL, category_id INTEGER DEFAULT NULL, CONSTRAINT FK_34B2FB4EF8BD700D FOREIGN KEY (unit_id) REFERENCES measurement_unit (id) ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_34B2FB4E12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_34B2FB4EF8BD700D ON variable_template (unit_id)');
        $this->addSql('CREATE INDEX IDX_34B2FB4E12469DE2 ON variable_template (category_id)');
        $this->addSql('ALTER TABLE "user" ADD COLUMN display_name VARCHAR(120) DEFAULT NULL');
        $this->addSql('ALTER TABLE "user" ADD COLUMN google_subject VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE "user" ADD COLUMN session_version INTEGER DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE "user" ADD COLUMN notification_token VARCHAR(4096) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D64958A03FC ON user (google_subject)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649998344C2 ON user (notification_token)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE category_share');
        $this->addSql('DROP TABLE goal_milestone');
        $this->addSql('DROP TABLE goal');
        $this->addSql('DROP TABLE hidden_viewer');
        $this->addSql('DROP TABLE observation');
        $this->addSql('DROP TABLE push_subscription');
        $this->addSql('DROP TABLE reminder');
        $this->addSql('DROP TABLE training_session');
        $this->addSql('DROP TABLE user_block');
        $this->addSql('DROP TABLE user_settings');
        $this->addSql('DROP TABLE variable_template');
        $this->addSql('DROP INDEX UNIQ_8D93D649998344C2');
        $this->addSql('DROP INDEX UNIQ_8D93D64958A03FC');
        $this->addSql('ALTER TABLE "user" DROP COLUMN notification_token');
        $this->addSql('ALTER TABLE "user" DROP COLUMN session_version');
        $this->addSql('ALTER TABLE "user" DROP COLUMN google_subject');
        $this->addSql('ALTER TABLE "user" DROP COLUMN display_name');
    }
}

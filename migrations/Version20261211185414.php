<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261211185414 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the Wykresix data model';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE app_user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, login VARCHAR(80) NOT NULL, email VARCHAR(180) NOT NULL, display_name VARCHAR(120) NOT NULL, password_hash VARCHAR(255) DEFAULT NULL, google_subject VARCHAR(255) DEFAULT NULL, avatar_path VARCHAR(255) DEFAULT NULL, body_mass_kg NUMERIC(8, 3) DEFAULT NULL, height_cm NUMERIC(7, 2) DEFAULT NULL, profile_goal VARCHAR(24) DEFAULT NULL, roles CLOB NOT NULL, session_version INTEGER NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_88BDF3E9AA08CB10 ON app_user (login)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_88BDF3E9E7927C74 ON app_user (email)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_88BDF3E958A03FC ON app_user (google_subject)');
        $this->addSql('CREATE TABLE category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, color VARCHAR(7) NOT NULL, owner_id INTEGER DEFAULT NULL, CONSTRAINT FK_64C19C17E3C61F9 FOREIGN KEY (owner_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_64C19C17E3C61F9 ON category (owner_id)');
        $this->addSql('CREATE TABLE category_share (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, permission VARCHAR(255) NOT NULL, category_id INTEGER NOT NULL, grantee_id INTEGER NOT NULL, CONSTRAINT FK_735D21312469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_735D2139DB5A748 FOREIGN KEY (grantee_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_category_share_pair ON category_share (category_id, grantee_id)');
        $this->addSql('CREATE INDEX IDX_735D21312469DE2 ON category_share (category_id)');
        $this->addSql('CREATE INDEX IDX_735D2139DB5A748 ON category_share (grantee_id)');
        $this->addSql('CREATE TABLE friendship (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, status VARCHAR(255) NOT NULL, requester_id INTEGER NOT NULL, recipient_id INTEGER NOT NULL, CONSTRAINT FK_7234A45FED442CF4 FOREIGN KEY (requester_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_7234A45FE92F8F78 FOREIGN KEY (recipient_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_friendship_pair ON friendship (requester_id, recipient_id)');
        $this->addSql('CREATE INDEX IDX_7234A45FED442CF4 ON friendship (requester_id)');
        $this->addSql('CREATE INDEX IDX_7234A45FE92F8F78 ON friendship (recipient_id)');
        $this->addSql('CREATE TABLE goal (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, target_value NUMERIC(14, 4) NOT NULL, deadline DATE DEFAULT NULL, status VARCHAR(255) NOT NULL, achieved_at DATETIME DEFAULT NULL, manual_milestones BOOLEAN NOT NULL, variable_id INTEGER NOT NULL, CONSTRAINT FK_FCDCEB2EF3037E8E FOREIGN KEY (variable_id) REFERENCES measurement_variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_FCDCEB2EF3037E8E ON goal (variable_id)');
        $this->addSql('CREATE TABLE goal_milestone (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, target_value NUMERIC(14, 4) NOT NULL, goal_id INTEGER NOT NULL, CONSTRAINT FK_19AB3D34667D1AFE FOREIGN KEY (goal_id) REFERENCES goal (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_19AB3D34667D1AFE ON goal_milestone (goal_id)');
        $this->addSql('CREATE TABLE hidden_viewer (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, owner_id INTEGER NOT NULL, viewer_id INTEGER NOT NULL, CONSTRAINT FK_62E8BA527E3C61F9 FOREIGN KEY (owner_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_62E8BA526C59C752 FOREIGN KEY (viewer_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_hidden_viewer_pair ON hidden_viewer (owner_id, viewer_id)');
        $this->addSql('CREATE INDEX IDX_62E8BA527E3C61F9 ON hidden_viewer (owner_id)');
        $this->addSql('CREATE INDEX IDX_62E8BA526C59C752 ON hidden_viewer (viewer_id)');
        $this->addSql('CREATE TABLE measurement_unit (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, symbol VARCHAR(24) NOT NULL, dimension VARCHAR(32) DEFAULT NULL, factor_to_base NUMERIC(18, 9) DEFAULT NULL, owner_id INTEGER DEFAULT NULL, CONSTRAINT FK_AF2DE8027E3C61F9 FOREIGN KEY (owner_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_AF2DE8027E3C61F9 ON measurement_unit (owner_id)');
        $this->addSql('CREATE TABLE measurement_variable (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, kind VARCHAR(32) NOT NULL, visibility VARCHAR(255) NOT NULL, pinned BOOLEAN NOT NULL, owner_id INTEGER NOT NULL, unit_id INTEGER NOT NULL, category_id INTEGER DEFAULT NULL, CONSTRAINT FK_FF009A2C7E3C61F9 FOREIGN KEY (owner_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_FF009A2CF8BD700D FOREIGN KEY (unit_id) REFERENCES measurement_unit (id) ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_FF009A2C12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_FF009A2C7E3C61F9 ON measurement_variable (owner_id)');
        $this->addSql('CREATE INDEX IDX_FF009A2CF8BD700D ON measurement_variable (unit_id)');
        $this->addSql('CREATE INDEX IDX_FF009A2C12469DE2 ON measurement_variable (category_id)');
        $this->addSql('CREATE TABLE measurement_variable_tag (variable_id INTEGER NOT NULL, tag_id INTEGER NOT NULL, PRIMARY KEY (variable_id, tag_id), CONSTRAINT FK_79806C54F3037E8E FOREIGN KEY (variable_id) REFERENCES measurement_variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_79806C54BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_79806C54F3037E8E ON measurement_variable_tag (variable_id)');
        $this->addSql('CREATE INDEX IDX_79806C54BAD26311 ON measurement_variable_tag (tag_id)');
        $this->addSql('CREATE TABLE observation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, observed_on DATE NOT NULL, value NUMERIC(14, 4) NOT NULL, variable_id INTEGER NOT NULL, CONSTRAINT FK_C576DBE0F3037E8E FOREIGN KEY (variable_id) REFERENCES measurement_variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_observation_lookup ON observation (variable_id, observed_on)');
        $this->addSql('CREATE INDEX IDX_C576DBE0F3037E8E ON observation (variable_id)');
        $this->addSql('CREATE TABLE push_subscription (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, endpoint VARCHAR(2048) NOT NULL, public_key VARCHAR(255) NOT NULL, auth_token VARCHAR(255) NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_562830F3A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_562830F3C4420F7B ON push_subscription (endpoint)');
        $this->addSql('CREATE INDEX IDX_562830F3A76ED395 ON push_subscription (user_id)');
        $this->addSql('CREATE TABLE reminder (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, kind VARCHAR(255) NOT NULL, scheduled_at DATETIME NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_40374F40A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_reminder_lookup ON reminder (user_id, scheduled_at)');
        $this->addSql('CREATE INDEX IDX_40374F40A76ED395 ON reminder (user_id)');
        $this->addSql('CREATE TABLE tag (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, owner_id INTEGER NOT NULL, CONSTRAINT FK_389B7837E3C61F9 FOREIGN KEY (owner_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_tag_pair ON tag (owner_id, name)');
        $this->addSql('CREATE INDEX IDX_389B7837E3C61F9 ON tag (owner_id)');
        $this->addSql('CREATE TABLE training_session (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, activity_date DATE NOT NULL, activity_type VARCHAR(80) NOT NULL, description CLOB DEFAULT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_D7A45DAA76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_training_session_lookup ON training_session (user_id, activity_date)');
        $this->addSql('CREATE INDEX IDX_D7A45DAA76ED395 ON training_session (user_id)');
        $this->addSql('CREATE TABLE user_block (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, blocker_id INTEGER NOT NULL, blocked_id INTEGER NOT NULL, CONSTRAINT FK_61D96C7A548D5975 FOREIGN KEY (blocker_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_61D96C7A21FF5136 FOREIGN KEY (blocked_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_user_block_pair ON user_block (blocker_id, blocked_id)');
        $this->addSql('CREATE INDEX IDX_61D96C7A548D5975 ON user_block (blocker_id)');
        $this->addSql('CREATE INDEX IDX_61D96C7A21FF5136 ON user_block (blocked_id)');
        $this->addSql('CREATE TABLE user_settings (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, language VARCHAR(5) NOT NULL, theme VARCHAR(16) NOT NULL, profile_visibility VARCHAR(255) NOT NULL, push_enabled BOOLEAN NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_5C844C5A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5C844C5A76ED395 ON user_settings (user_id)');
        $this->addSql('CREATE TABLE variable_template (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, kind VARCHAR(32) NOT NULL, unit_id INTEGER NOT NULL, category_id INTEGER DEFAULT NULL, CONSTRAINT FK_34B2FB4EF8BD700D FOREIGN KEY (unit_id) REFERENCES measurement_unit (id) ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_34B2FB4E12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_34B2FB4EF8BD700D ON variable_template (unit_id)');
        $this->addSql('CREATE INDEX IDX_34B2FB4E12469DE2 ON variable_template (category_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE measurement_variable_tag');
        $this->addSql('DROP TABLE observation');
        $this->addSql('DROP TABLE goal_milestone');
        $this->addSql('DROP TABLE goal');
        $this->addSql('DROP TABLE variable_template');
        $this->addSql('DROP TABLE measurement_variable');
        $this->addSql('DROP TABLE measurement_unit');
        $this->addSql('DROP TABLE category_share');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE friendship');
        $this->addSql('DROP TABLE hidden_viewer');
        $this->addSql('DROP TABLE push_subscription');
        $this->addSql('DROP TABLE reminder');
        $this->addSql('DROP TABLE tag');
        $this->addSql('DROP TABLE training_session');
        $this->addSql('DROP TABLE user_block');
        $this->addSql('DROP TABLE user_settings');
        $this->addSql('DROP TABLE app_user');
    }
}

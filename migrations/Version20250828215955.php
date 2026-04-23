<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250828215955 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE order_prod (id INT AUTO_INCREMENT NOT NULL, order_id INT DEFAULT NULL, product_id INT DEFAULT NULL, quantity INT NOT NULL, date VARCHAR(255) NOT NULL, INDEX IDX_F8452B808D9F6D38 (order_id), INDEX IDX_F8452B804584665A (product_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE order_prod ADD CONSTRAINT FK_F8452B808D9F6D38 FOREIGN KEY (order_id) REFERENCES orders (id)ON DELETE CASCADE');
        $this->addSql('ALTER TABLE order_prod ADD CONSTRAINT FK_F8452B804584665A FOREIGN KEY (product_id) REFERENCES product (id)ON DELETE CASCADE');

    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE order_prod DROP FOREIGN KEY FK_F8452B808D9F6D38');
        $this->addSql('ALTER TABLE order_prod DROP FOREIGN KEY FK_F8452B804584665A');
        $this->addSql('DROP TABLE order_prod');
    }
}

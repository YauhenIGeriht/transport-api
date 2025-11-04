<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251103000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create initial tables for Transport Park Management System';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE trucks (
            id CHAR(36) NOT NULL PRIMARY KEY,
            registration_number VARCHAR(50) NOT NULL UNIQUE,
            model VARCHAR(100) NOT NULL,
            brand VARCHAR(100) NOT NULL,
            in_service BOOLEAN NOT NULL DEFAULT FALSE,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->addSql('CREATE TABLE trailers (
            id CHAR(36) NOT NULL PRIMARY KEY,
            registration_number VARCHAR(50) NOT NULL UNIQUE,
            type VARCHAR(100) NOT NULL,
            capacity FLOAT NOT NULL,
            in_service BOOLEAN NOT NULL DEFAULT FALSE,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->addSql('CREATE TABLE fleet_sets (
            id CHAR(36) NOT NULL PRIMARY KEY,
            truck_id CHAR(36) NOT NULL,
            trailer_id CHAR(36) NOT NULL,
            drivers_count INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            FOREIGN KEY (truck_id) REFERENCES trucks(id),
            FOREIGN KEY (trailer_id) REFERENCES trailers(id),
            UNIQUE KEY unique_truck_trailer (truck_id, trailer_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->addSql('CREATE TABLE service_orders (
            id CHAR(36) NOT NULL PRIMARY KEY,
            order_number VARCHAR(50) NOT NULL UNIQUE,
            description TEXT NOT NULL,
            status VARCHAR(20) NOT NULL,
            truck_id CHAR(36) NULL,
            trailer_id CHAR(36) NULL,
            fleet_set_id CHAR(36) NULL,
            scheduled_date DATETIME NOT NULL,
            completed_date DATETIME NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            FOREIGN KEY (truck_id) REFERENCES trucks(id),
            FOREIGN KEY (trailer_id) REFERENCES trailers(id),
            FOREIGN KEY (fleet_set_id) REFERENCES fleet_sets(id),
            CHECK ((truck_id IS NOT NULL AND trailer_id IS NULL AND fleet_set_id IS NULL) OR
                   (truck_id IS NULL AND trailer_id IS NOT NULL AND fleet_set_id IS NULL) OR
                   (truck_id IS NULL AND trailer_id IS NULL AND fleet_set_id IS NOT NULL))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->addSql('CREATE INDEX idx_service_orders_status ON service_orders(status)');
        $this->addSql('CREATE INDEX idx_service_orders_scheduled_date ON service_orders(scheduled_date)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE service_orders');
        $this->addSql('DROP TABLE fleet_sets');
        $this->addSql('DROP TABLE trailers');
        $this->addSql('DROP TABLE trucks');
    }
}
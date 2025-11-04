<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Insert sample data for MVP demo purposes
 * 
 * Note: In production, use Doctrine Fixtures or external seeder
 * This approach is used for MVP simplicity
 */
final class Version20251103000002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Insert sample data for Transport Park Management System MVP';
    }

    public function up(Schema $schema): void
    {
        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

        // Trucks
        $this->addSql("INSERT INTO trucks (id, registration_number, model, brand, in_service, created_at, updated_at) VALUES
            ('550e8400-e29b-41d4-a716-446655440001', 'TRK-001', 'Actros', 'Mercedes-Benz', FALSE, '{$now}', '{$now}'),
            ('550e8400-e29b-41d4-a716-446655440002', 'TRK-002', 'TGX', 'MAN', FALSE, '{$now}', '{$now}'),
            ('550e8400-e29b-41d4-a716-446655440003', 'TRK-003', 'FH16', 'Volvo', TRUE, '{$now}', '{$now}'),
            ('550e8400-e29b-41d4-a716-446655440004', 'TRK-004', 'XF', 'DAF', FALSE, '{$now}', '{$now}'),
            ('550e8400-e29b-41d4-a716-446655440005', 'TRK-005', 'S-Series', 'Scania', FALSE, '{$now}', '{$now}')
        ");

        // Trailers
        $this->addSql("INSERT INTO trailers (id, registration_number, type, capacity, in_service, created_at, updated_at) VALUES
            ('650e8400-e29b-41d4-a716-446655440001', 'TRL-001', 'Refrigerated', 25000, FALSE, '{$now}', '{$now}'),
            ('650e8400-e29b-41d4-a716-446655440002', 'TRL-002', 'Flatbed', 28000, FALSE, '{$now}', '{$now}'),
            ('650e8400-e29b-41d4-a716-446655440003', 'TRL-003', 'Container', 30000, FALSE, '{$now}', '{$now}'),
            ('650e8400-e29b-41d4-a716-446655440004', 'TRL-004', 'Tanker', 22000, TRUE, '{$now}', '{$now}'),
            ('650e8400-e29b-41d4-a716-446655440005', 'TRL-005', 'Curtainside', 24000, FALSE, '{$now}', '{$now}')
        ");

        // Fleet Sets
        $this->addSql("INSERT INTO fleet_sets (id, truck_id, trailer_id, drivers_count, created_at, updated_at) VALUES
            ('750e8400-e29b-41d4-a716-446655440001', '550e8400-e29b-41d4-a716-446655440001', '650e8400-e29b-41d4-a716-446655440001', 2, '{$now}', '{$now}'),
            ('750e8400-e29b-41d4-a716-446655440002', '550e8400-e29b-41d4-a716-446655440002', '650e8400-e29b-41d4-a716-446655440002', 1, '{$now}', '{$now}'),
            ('750e8400-e29b-41d4-a716-446655440003', '550e8400-e29b-41d4-a716-446655440004', '650e8400-e29b-41d4-a716-446655440003', 0, '{$now}', '{$now}'),
            ('750e8400-e29b-41d4-a716-446655440004', '550e8400-e29b-41d4-a716-446655440005', '650e8400-e29b-41d4-a716-446655440005', 2, '{$now}', '{$now}')
        ");

        // Service Orders
        $scheduledDate = (new \DateTimeImmutable('+1 day'))->format('Y-m-d H:i:s');
        $completedDate = (new \DateTimeImmutable('-1 day'))->format('Y-m-d H:i:s');

        $this->addSql("INSERT INTO service_orders (id, order_number, description, status, truck_id, trailer_id, fleet_set_id, scheduled_date, completed_date, created_at, updated_at) VALUES
            ('850e8400-e29b-41d4-a716-446655440001', 'SO-2024-001', 'Regular maintenance - Engine oil change', 'in_progress', '550e8400-e29b-41d4-a716-446655440003', NULL, NULL, '{$scheduledDate}', NULL, '{$now}', '{$now}'),
            ('850e8400-e29b-41d4-a716-446655440002', 'SO-2024-002', 'Brake system inspection', 'pending', NULL, '650e8400-e29b-41d4-a716-446655440004', NULL, '{$scheduledDate}', NULL, '{$now}', '{$now}'),
            ('850e8400-e29b-41d4-a716-446655440003', 'SO-2024-003', 'Tire replacement', 'completed', '550e8400-e29b-41d4-a716-446655440001', NULL, NULL, '{$completedDate}', '{$completedDate}', '{$now}', '{$now}'),
            ('850e8400-e29b-41d4-a716-446655440004', 'SO-2024-004', 'Full fleet inspection', 'pending', NULL, NULL, '750e8400-e29b-41d4-a716-446655440002', '{$scheduledDate}', NULL, '{$now}', '{$now}')
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DELETE FROM service_orders');
        $this->addSql('DELETE FROM fleet_sets');
        $this->addSql('DELETE FROM trailers');
        $this->addSql('DELETE FROM trucks');
    }
}

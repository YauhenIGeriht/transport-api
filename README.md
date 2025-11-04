# Transport Park Management System API

REST API for transport park management, including trucks, trailers, fleet sets (truck+trailer combinations), and service orders management.

## Tech Stack

- **PHP 8.4** (latest stable)
- **Symfony 7.0**
- **Doctrine ORM**
- **MySQL 8.0**
- **Docker & Docker Compose**
- **PHPUnit** for testing

## Architecture

Built using **Clean Architecture** principles with clear layer separation:

- **Domain Layer** (`src/Domain/`) - Business logic, entities, repository interfaces, patterns
- **Application Layer** (`src/Application/`) - Use cases, query handlers, DTOs, builders
- **Infrastructure Layer** (`src/Infrastructure/`) - Repository implementations, controllers

### Design Patterns:
- **Factory Pattern** - Centralized object creation (`FleetSetFactory`)
- **Specification Pattern** - Composable business rules (`OperationalFleetSpecification`)
- **Strategy Pattern** - Pluggable algorithms (`FleetStatusStrategy`)
- **Builder Pattern** - Fluent query construction (`QueryCriteriaBuilder`)
- **CQRS** - Command/Query separation
- **Repository Pattern** - Data access abstraction
- **DTO Pattern** - Clean data transfer
- **Value Objects** - Domain concepts with validation

### SOLID Principles:
- **Single Responsibility** - Each class has one reason to change
- **Open/Closed** - Open for extension, closed for modification
- **Liskov Substitution** - All implementations honor contracts
- **Interface Segregation** - Focused interfaces
- **Dependency Inversion** - Depend on abstractions, not concretions

## Requirements

- Docker 20.10+
- Docker Compose 2.0+

OR for local development:
- PHP 8.4+
- MySQL 8.0+
- Composer 2.5+

## Installation & Setup

### Option 1: Using Docker (Recommended)

1. **Clone the repository:**
```bash
git clone <repository-url>
cd transport-park-api
```

2. **Create .env file (optional, .env.example will be used automatically):**
```bash
cp .env.example .env
# Edit .env if needed with your custom values
```

3. **Start containers:**
```bash
docker compose up -d
```

4. **Install dependencies:**
```bash
docker compose exec php composer install
```

5. **Run migrations:**
```bash
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction
```

6. **API is available at:** `http://localhost:8080`

### Option 2: Local Setup Without Docker

1. **Install dependencies:**
```bash
composer install
```

2. **Configure .env file:**
```env
DATABASE_URL="mysql://root:root@127.0.0.1:3306/transport_park?serverVersion=8.0&charset=utf8mb4"
```

3. **Create database:**
```bash
php bin/console doctrine:database:create
```

4. **Run migrations:**
```bash
php bin/console doctrine:migrations:migrate
```

5. **Start web server:**
```bash
symfony server:start
```
or
```bash
php -S localhost:8000 -t public/
```

## API Documentation

### Base URL
- **Docker:** `http://localhost:8080/api`
- **Local:** `http://localhost:8000/api`

### Endpoints

#### 1. Health Check

Check API health and database connection.

```http
GET /health
```

**Response (200 OK):**
```json
{
  "status": "ok",
  "timestamp": "2025-11-03T12:00:00+00:00",
  "checks": {
    "database": "ok"
  }
}
```

---

#### 2. Get Fleet List (Trucks, Trailers, Fleet Sets)

Returns list of all fleet units with pagination and filtering.

```http
GET /api/fleets
```

**Query Parameters:**

| Parameter | Type    | Description                                    | Default |
|-----------|---------|------------------------------------------------|---------|
| `status`  | string  | Filter by status: `works`, `free`, `downtime` | null    |
| `type`    | string  | Filter by type: `truck`, `trailer`, `fleet_set` | null  |
| `page`    | integer | Page number (>= 1)                            | 1       |
| `limit`   | integer | Items per page (1-100)                        | 20      |

**Request Examples:**

```bash
# Get all fleets (first page, 20 items)
curl http://localhost:8080/api/fleets

# Filter by "works" status
curl http://localhost:8080/api/fleets?status=works

# Filter by "truck" type
curl http://localhost:8080/api/fleets?type=truck

# Combined filters with pagination
curl "http://localhost:8080/api/fleets?status=free&type=fleet_set&page=1&limit=10"
```

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": "550e8400-e29b-41d4-a716-446655440001",
      "type": "truck",
      "status": "free",
      "details": {
        "registration_number": "TRK-001",
        "brand": "Mercedes-Benz",
        "model": "Actros",
        "in_service": false
      },
      "created_at": "2025-11-03T10:00:00+00:00",
      "updated_at": "2025-11-03T10:00:00+00:00"
    },
    {
      "id": "750e8400-e29b-41d4-a716-446655440001",
      "type": "fleet_set",
      "status": "works",
      "details": {
        "truck_id": "550e8400-e29b-41d4-a716-446655440001",
        "truck_registration": "TRK-001",
        "trailer_id": "650e8400-e29b-41d4-a716-446655440001",
        "trailer_registration": "TRL-001",
        "drivers_count": 2,
        "is_operational": true
      },
      "created_at": "2025-11-03T10:00:00+00:00",
      "updated_at": "2025-11-03T10:00:00+00:00"
    }
  ],
  "meta": {
    "total": 14,
    "page": 1,
    "limit": 20,
    "total_pages": 1,
    "filters": {
      "status": null,
      "type": null
    }
  }
}
```

**Fleet Statuses:**
- **`works`** - Working (for fleet_set: has drivers, vehicles operational)
- **`free`** - Free (not in service, no drivers assigned)
- **`downtime`** - Downtime (in service)

**Validation Errors (400 Bad Request):**
```json
{
  "error": "Invalid status. Allowed values: works, free, downtime"
}
```

---

#### 3. Get Service Orders List

Returns list of all service orders with pagination and filtering.

```http
GET /api/orders
```

**Query Parameters:**

| Parameter | Type    | Description                                         | Default |
|-----------|---------|-----------------------------------------------------|---------|
| `status`  | string  | Filter by status: `pending`, `in_progress`, `completed` | null    |
| `page`    | integer | Page number (>= 1)                                 | 1       |
| `limit`   | integer | Items per page (1-100)                             | 20      |

**Request Examples:**

```bash
# Get all orders
curl http://localhost:8080/api/orders

# Filter by "pending" status
curl http://localhost:8080/api/orders?status=pending

# With pagination
curl "http://localhost:8080/api/orders?page=1&limit=5"
```

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": "850e8400-e29b-41d4-a716-446655440001",
      "order_number": "SO-2024-001",
      "description": "Regular maintenance - Engine oil change",
      "status": "in_progress",
      "service_target_type": "truck",
      "service_target_id": "550e8400-e29b-41d4-a716-446655440003",
      "scheduled_date": "2025-11-04T10:00:00+00:00",
      "completed_date": null,
      "created_at": "2025-11-03T10:00:00+00:00",
      "updated_at": "2025-11-03T10:00:00+00:00"
    }
  ],
  "meta": {
    "total": 4,
    "page": 1,
    "limit": 20,
    "total_pages": 1,
    "filters": {
      "status": null
    }
  }
}
```

**Order Statuses:**
- **`pending`** - Awaiting execution
- **`in_progress`** - In progress
- **`completed`** - Completed

**Service Target Types:**
- **`truck`** - Truck service
- **`trailer`** - Trailer service
- **`fleet_set`** - Complete fleet set service

---

## Data Structure

### Truck
- `id` (UUID) - Unique identifier
- `registration_number` (string) - Registration number
- `model` (string) - Model
- `brand` (string) - Brand
- `in_service` (boolean) - Under maintenance
- `created_at` (datetime) - Creation date
- `updated_at` (datetime) - Update date

### Trailer
- `id` (UUID) - Unique identifier
- `registration_number` (string) - Registration number
- `type` (string) - Type (Refrigerated, Flatbed, Container, Tanker, Curtainside)
- `capacity` (float) - Load capacity (kg)
- `in_service` (boolean) - Under maintenance
- `created_at` (datetime) - Creation date
- `updated_at` (datetime) - Update date

### Fleet Set
- `id` (UUID) - Unique identifier
- `truck_id` (UUID) - Truck ID
- `trailer_id` (UUID) - Trailer ID
- `drivers_count` (integer) - Number of drivers (0, 1, or 2)
- `created_at` (datetime) - Creation date
- `updated_at` (datetime) - Update date

**Business Rules:**
- Fleet set has `works` status if vehicles are operational AND there is at least 1 driver
- Fleet set has `free` status if vehicles are operational AND there are no drivers
- Fleet set has `downtime` status if truck OR trailer is under maintenance

### Service Order
- `id` (UUID) - Unique identifier
- `order_number` (string) - Order number
- `description` (text) - Work description
- `status` (enum) - Order status
- `service_target_type` (string) - Target type (truck/trailer/fleet_set)
- `service_target_id` (UUID) - Target ID
- `scheduled_date` (datetime) - Scheduled date
- `completed_date` (datetime, nullable) - Completion date
- `created_at` (datetime) - Creation date
- `updated_at` (datetime) - Update date

**Business Rules:**
- Order can be linked ONLY to one target (truck OR trailer OR fleet_set)

---

## Testing

### Running Tests

```bash
# With Docker
docker compose exec php vendor/bin/phpunit

# Locally
./vendor/bin/phpunit

# With coverage
./vendor/bin/phpunit --coverage-html coverage
```

### Testing Strategy

**No Mocks - Real Database Tests**

Tests use **real database** with transaction rollback for isolation. No mocks means:
- Tests actual behavior, not assumptions
- Catches database issues early
- Integration tests included
- Transaction-based test isolation

#### Test Structure

- **Unit Tests** (`tests/Unit/`) - Domain logic, entities, patterns
  - Entity business rules
  - Value objects validation
  - Factory creation logic
  - Specification composition
  - Strategy calculations
  - Builder fluent interface

- **Functional Tests** (`tests/Functional/`) - Full HTTP stack with real DB
  - API endpoints
  - Request validation
  - Response structure
  - Database integration

#### Example Tests
- `tests/Unit/Domain/Factory/FleetSetFactoryTest.php` - Factory pattern tests
- `tests/Unit/Domain/Specification/OperationalFleetSpecificationTest.php` - Specification tests
- `tests/Unit/Application/Builder/QueryCriteriaBuilderTest.php` - Builder pattern tests
- `tests/Functional/Controller/FleetControllerTest.php` - API integration tests
- `tests/DatabaseTestCase.php` - Base class with real DB support

---

## Development

### Useful Commands

```bash
# Validate database schema
docker compose exec php bin/console doctrine:schema:validate

# Create new migration
docker compose exec php bin/console make:migration

# Rollback migration
docker compose exec php bin/console doctrine:migrations:migrate prev

# Clear cache
docker compose exec php bin/console cache:clear

# Check routes
docker compose exec php bin/console debug:router

# Check services
docker compose exec php bin/console debug:container
```

### Adding New Entities

1. Create entity in `src/Domain/Entity/`
2. Create repository interface in `src/Domain/Repository/`
3. Implement repository in `src/Infrastructure/Repository/`
4. Create migration: `bin/console make:migration`
5. Apply migration: `bin/console doctrine:migrations:migrate`

### Code Style

The project follows standards:
- **PSR-12** - Code Style
- **PSR-4** - Autoloading
- **Symfony Best Practices**
- **Clean Architecture Principles**

---

## Production Deployment

### Build Production Image:

```bash
docker build --target production -t transport-park-api:latest .
```

### Production Optimizations:
- ✅ Multi-stage Docker build
- ✅ OPcache enabled
- ✅ Autoloader optimization
- ✅ No dev dependencies
- ✅ Doctrine metadata caching
- ✅ Query result caching (configurable via Redis)

### Environment Variables for Production:

```env
APP_ENV=prod
APP_SECRET=<strong-random-secret>
DATABASE_URL=mysql://user:password@host:3306/database?serverVersion=8.0
```

---

## Architecture Decisions

### 1. Clean Architecture
- Clear layer separation with one-directional dependencies
- Domain Layer doesn't depend on Infrastructure
- Interface-based dependency inversion

### 2. CQRS Pattern
- Separation of Query (read) and Command (write)
- Query Handlers for optimized data reading
- DTOs for data transfer between layers

### 3. Repository Pattern
- Data access abstraction via interfaces
- Optimized queries with JOIN to prevent N+1 problem
- SQL-level pagination

### 4. Value Objects
- UUID as Value Object with validation
- Immutable objects for consistency guarantees

### 5. Doctrine Lifecycle Callbacks
- Automatic `created_at` / `updated_at` management
- Business logic in lifecycle events

### 6. Symfony Validator
- Declarative validation via attributes
- Automatic Input DTO validation

### 7. Symfony Serializer
- Automatic JSON serialization
- Controlled date format and response structure

---

## Performance

### Optimizations:
- **Eager Loading** - preload relations via JOIN
- **Query Filtering** - SQL-level filtering, not in PHP
- **Pagination** - limit data fetching
- **OPcache** - PHP bytecode caching in production
- **Doctrine Query Cache** - query result caching

### Monitoring:
- Health check endpoint for Kubernetes/Docker Swarm
- Logging via Monolog (configurable)
- Metrics via Symfony Profiler (dev mode)

# Laravel Performance Test

Performance testing project with 1 million member records.

## Setup

### 1. Create .env File
```bash
cp .env.example .env
```

### 2. Start Docker Containers
```bash
docker compose up -d
```

### 3. Install Composer Dependencies
```bash
docker compose exec app composer install
```

### 4. Run Migrations
```bash
docker compose exec app php artisan migrate
```

### 5. Seed 1 Million Members
```bash
docker compose exec app php artisan db:seed --class=BulkMemberSeeder
```

## Usage

Performance test:
```
http://localhost:8000/performance-test
```

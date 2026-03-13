# Deals API

Minimal REST API for products and deals with categories and stock. **All JSON, no fluff.**

## Tech stack

- PHP 8.4
- Laravel 12
- PostgreSQL 17
- Docker & Docker Compose

## How to run

1. Start the stack:

   ```bash
   docker-compose up -d
   ```

2. Run migrations and seed the database:

   ```bash
   docker-compose exec app php artisan migrate --seed
   ```

3. API base URL: **http://localhost:8000/api**

   Available endpoints:
   - `GET /api/health` — health check
   - `GET /api/categories` — list categories
   - `GET /api/categories/{id}` — show category
   - `GET /api/products` — list products (paginated, optional `?category_id=`)
   - `GET /api/products/featured` — featured products
   - `GET /api/products/{id}` — show product
   - `POST /api/products` — create product
   - `PUT /api/products/{id}` — update product
   - `DELETE /api/products/{id}` — delete product

## How to test (Examples)

You can easily test the API using `curl` directly from your terminal. If you have `jq` installed, you can pipe the output for formatted JSON (e.g. `| jq`).

**Health Check:**
```bash
curl -s http://localhost:8000/api/health
```

**List all categories:**
```bash
curl -s http://localhost:8000/api/categories | jq
```

**List products (paginated):**
```bash
curl -s http://localhost:8000/api/products | jq
```

**Get featured products:**
```bash
curl -s http://localhost:8000/api/products/featured | jq
```

# BagPur leather and local bag store

A complete ecommerce store for handmade leather bags and local bags (ralli, ajrak, truck art, jute, kilim).
Every product belongs to a collection (`line`: `leather` or `local`); the shop has a Leather / Local switch
(`/shop?line=local`) and local bags can get a printed drawing (`pattern`) when they have no photo.

- `backend/` Laravel 13 REST API (PHP 8.3, MySQL 8, Sanctum tokens for the admin)
- `frontend/` Vue 3 + Vite + Vue Router + Pinia (storefront and admin panel in one app)
- `deploy/` Dockerfiles, nginx config and entrypoint; `docker-compose.yml` runs everything
- `legacy/index.html` the old single-page claude.ai artifact version, kept for reference

## What it does

Shop: landing page (hero, categories, bestsellers, premium spotlight, how COD works, craft, care, FAQ),
catalog with filters/search/sort, product page with gallery, colours, quantity, Buy now, related bags,
slide-out cart, full cart page, checkout with **Cash on Delivery**, discount codes, free-delivery threshold,
order confirmation page, order tracking (order number + phone), WhatsApp button.

Admin (`/admin`): dashboard (new orders, sales today/month, COD cash with couriers, 14-day chart, low stock,
best sellers), orders (filter by status, search, confirm → ship → deliver, cancel puts stock back,
WhatsApp confirm message, copy address for the courier, private notes), products (add/edit/hide/delete,
photo upload with cover photo, stock, sale price, bestseller, premium), discount codes, shop settings
(contact, delivery charge, free delivery over, delivery time, exchange policy, home page text), password change.

Orders are checked on the server: prices come from the database, stock is locked and reduced in one
transaction, so two people can't buy the last bag.

## Run locally (development)

```bash
# MySQL (any MySQL 8 works; this is the one used during development)
docker run -d --name bagpur-mysql -e MYSQL_ROOT_PASSWORD=bagpur_root -e MYSQL_DATABASE=bagpur \
  -e MYSQL_USER=bagpur -e MYSQL_PASSWORD=bagpur_pass -p 127.0.0.1:3311:3306 -v bagpur-mysql-data:/var/lib/mysql mysql:8.0

cd backend
composer install
cp .env.example .env   # then set DB_* (port 3311), ADMIN_EMAIL, ADMIN_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8010

cd ../frontend
npm install
npm run dev            # http://localhost:5173, proxies /api and /storage to :8010
```

The seeder creates the admin user from `ADMIN_EMAIL` / `ADMIN_PASSWORD` and six sample leather bags
(only if there are no products yet), plus six sample local bags once (tracked by the `seeded_local` setting). Replace the sample bags in Admin → Products.

## Deploy (Docker)

```bash
cp .env.example .env   # fill in APP_URL, APP_KEY, DB passwords, ADMIN_PASSWORD
docker compose -p bagpur up -d --build
```

The site listens on `127.0.0.1:${WEB_PORT}` (default 3010). Put Caddy or nginx in front for the domain and HTTPS,
for example in a Caddyfile:

```
bagpur.example.com {
    reverse_proxy 127.0.0.1:3010
}
```

Data lives in two Docker volumes: `mysql-data` (database) and `uploads` (product photos). Back them up.
Migrations and the (safe, idempotent) seeder run on every container start.

## API

Public: `GET /api/settings`, `GET /api/products`, `GET /api/products/{slug}`, `POST /api/coupons/check`,
`POST /api/orders`, `POST /api/orders/track`.
Admin (Bearer token from `POST /api/admin/login`): `/api/admin/dashboard`, `/api/admin/products` (+ `/images`),
`/api/admin/orders`, `/api/admin/coupons`, `/api/admin/settings`, `/api/admin/password`.

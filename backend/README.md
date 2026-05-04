# Techmart Backend

This backend folder contains a simple PHP/MySQL API for dynamic products, categories, and brand data.

## Setup

1. Copy `backend/config.sample.php` to `backend/config.php` and update your MySQL credentials.
2. Import the schema and sample data into MySQL:
   ```sql
   SOURCE backend/db.sql;
   ```
3. Start the PHP server from the project root or backend folder:
   ```bash
   php -S 127.0.0.1:8000 -t backend
   ```
4. Start the frontend:
   ```bash
   npm run dev
   ```

## API Endpoints

- `/api.php?resource=products`
- `/api.php?resource=product&id=1`
- `/api.php?resource=categories`
- `/api.php?resource=brands`

## Admin Dashboard

Open `backend/admin.php` in your browser after starting the PHP server to manage categories, subcategories, and products.
The admin page uses a simple login form. Set your credentials in `backend/config.php` using the following variables:

```php
$adminUser = 'admin';
$adminPassword = 'secret-password';
```

### Example

- `http://127.0.0.1:8000/admin.php`

### Admin Actions

- Add new categories
- Add subcategories linked to categories
- Add or update products
- Delete categories, subcategories, or products

### Filters

- `/api.php?resource=products&filter=new`
- `/api.php?resource=products&filter=deals`
- `/api.php?resource=products&filter=featured`
- `/api.php?resource=products&category=smartphones`
- `/api.php?resource=products&subcategory=iphone-cases`
- `/api.php?resource=products&brand=Apple`
- `/api.php?resource=products&search=watch`

## Notes

- The frontend will automatically use this API when running in development.
- The backend is intentionally read-only for now; you can add new data through MySQL or any database administration tool.

After installation, start the application with `npm run dev` (or `php artisan serve`) and visit http://localhost:8000.

### Storefront (Public)

- **Homepage** – `/` – Featured products and categories.
- **Product Listing** – `/products` – Browse all products; filter by category.
- **Product Detail** – `/products/{id}` – View product details, add to cart.
- **Search** – `/search?q=...` – Search products by name or description.
- **Cart** – `/cart` – View and update cart items.
- **Checkout** – `/checkout` – Enter shipping/billing info and place order. Requires authentication.
- **Orders** – `/orders` – View order history for authenticated users.

### Admin Panel

Visit `/admin`. Login with the seeded credentials: `admin@example.com` / `password`. Admin pages include:

- **Dashboard** – `/admin`
- **Products Management** – `/admin/products` – Create, edit, delete products.
- **Categories Management** – `/admin/categories` – Manage product categories.
- **Orders Management** – `/admin/orders` – View and update order statuses.

### Example cURL Requests

- Browse products:
  ```sh
  curl -s http://localhost:8000/products
  ```
- Search for "phone":
  ```sh
  curl -s "http://localhost:8000/search?q=phone"
  ```
- Access admin (after login):
  ```sh
  curl -s http://localhost:8000/admin
  ```
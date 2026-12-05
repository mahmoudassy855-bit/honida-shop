# Honida Shop

A storefront and order-management app for a handmade embroidery business, built with Laravel and Blade. Customers browse products, add them to a cart, and send an order with their details. The owner manages orders and products from an admin dashboard.

This is a training and portfolio project. It runs locally, has no real customers, and the orders in the screenshots are demo data.

## Features

**Storefront**
- Product listing with categories (baby sets, wedding-book napkin sets, kids' outfits)
- Product cards with price and add-to-cart
- Cart drawer with quantities and a running total
- Order form: name, phone, governorate/address, occasion date, notes, and an optional upload of a design image
- Light and dark mode
- Responsive layout for mobile
- WhatsApp contact button

**Admin dashboard**
- Stats: new orders, today's orders, total orders, and completed revenue
- Orders list with customer details, items, totals and the uploaded design image
- Order status: new, done, cancelled, with filter tabs
- Products management
- Toggle for a sound notification on new orders

## Tech stack

- PHP and Laravel (MVC, routing, Eloquent ORM, migrations, validation)
- Blade templates
- MySQL
- Vite for asset bundling
- HTML, CSS and JavaScript

## Run locally

Requirements: PHP 8.1+, Composer, Node.js and npm, and MySQL.

```bash
git clone https://github.com/mahmoudassy855-bit/honida-shop.git
cd honida-shop

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set your database details in `.env`, then:

```bash
php artisan migrate
npm run build
php artisan serve
```

Open http://127.0.0.1:8000

## What I built

I built this project myself to practice backend development with Laravel. My work covers:

- The database tables and migrations for products, categories and orders
- Models, controllers and routes for the storefront and the cart
- The order flow, including validation of the customer details and the optional image upload
- The admin area: order list, status changes, stats and product management
- The Blade views, the light and dark themes, and the responsive layout

## What I learned

- How a request moves from route to controller to view in Laravel
- Modeling related data with Eloquent and migrations
- Handling file uploads and form validation
- Keeping admin screens separate from the public store

## Next steps

- Admin login and roles
- Online payment
- Automated tests

## Author

Mahmoud Abdelshafy — GitHub: [@mahmoudassy855-bit](https://github.com/mahmoudassy855-bit)
<img width="1280" height="1500" alt="4936387165667658999_119" src="https://github.com/user-attachments/assets/5db81d7b-7a6f-4603-8bac-5fbbc11a75bf" />
<img width="1100" height="620" alt="4938638965481344251_121" src="https://github.com/user-attachments/assets/a09a40b8-6267-4569-87f5-b4d3f0c525ef" />
<img width="1920" height="917" alt="Screenshot 2026-12-05 170600" src="https://github.com/user-attachments/assets/7658464c-8658-45e2-81a3-0b9950798b9f" />
<img width="1920" height="908" alt="Screenshot 2026-12-05 170544" src="https://github.com/user-attachments/assets/597ce889-6c87-429e-9641-f4d276c4d36c" />
<img width="1920" height="907" alt="Screenshot 2026-12-05 164213" src="https://github.com/user-attachments/assets/4e76c38d-f9f5-4bb8-a34a-d4e71b52c395" />
<img width="1200" height="1000" alt="4936387165667658997_121" src="https://github.com/user-attachments/assets/0937c4a7-bebb-4324-bdb2-d19eb111a21e" />
<img width="390" height="1600" alt="4938638965481344249_119" src="https://github.com/user-attachments/assets/d21dc12e-9b8a-46e8-84dd-9a0eac66910d" />
<img width="390" height="1500" alt="4938638965481344250_119" src="https://github.com/user-attachments/assets/fd5ef906-7d38-4da7-a810-f32123f7a1dc" />



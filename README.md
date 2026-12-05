Honida Shop
A storefront for handmade products, built with Laravel and Blade. It has a product listing, a shopping cart, an admin dashboard, and light and dark mode.
This is a training and portfolio project. It is not launched, has no real customers, and has no real orders.
Features
Storefront
Product listing page
Shopping cart: add items, change quantities, remove items
Light and dark mode
Admin dashboard
Manage products (add, edit, delete)
Dashboard view for store management
Tech stack
PHP and Laravel (MVC, routing, Eloquent ORM, migrations)
Blade templates
MySQL (or SQLite) for the database
HTML, CSS and JavaScript on the front end
Composer and npm for dependencies
Screenshots
Home / product list
Cart
Product list
Cart
Admin dashboard
Dark mode
Admin dashboard
Dark mode
Run locally
Requirements: PHP 8.1+, Composer, Node.js and npm, and MySQL or SQLite.
git clone https://github.com/mahmoudassy855-bit/honida-shop.git
cd honida-shop

composer install
npm install

cp .env.example .env
php artisan key:generate
Set your database details in .env, then run:
php artisan migrate
npm run build
php artisan serve
Open http://127.0.0.1:8000 in your browser.
What I built
I built this project myself to practice backend development with Laravel. My work covers:
Designing the database tables and writing the migrations
Models, controllers and routes for products and the cart
The cart logic
The admin area for managing products
The Blade views and the light and dark mode styling
What I learned
How a Laravel request moves from route to controller to view
Modeling data with Eloquent and migrations
Building CRUD features and keeping admin pages separate from the public store
Next steps
Checkout and order storage
Admin login protection and roles
Automated tests
Author
Mahmoud Abdelshafy. GitHub: @mahmoudassy855-bit
<img width="1280" height="1500" alt="4936387165667658999_119" src="https://github.com/user-attachments/assets/5db81d7b-7a6f-4603-8bac-5fbbc11a75bf" />
<img width="1100" height="620" alt="4938638965481344251_121" src="https://github.com/user-attachments/assets/a09a40b8-6267-4569-87f5-b4d3f0c525ef" />
<img width="1920" height="917" alt="Screenshot 2026-12-05 170600" src="https://github.com/user-attachments/assets/7658464c-8658-45e2-81a3-0b9950798b9f" />
<img width="1920" height="908" alt="Screenshot 2026-12-05 170544" src="https://github.com/user-attachments/assets/597ce889-6c87-429e-9641-f4d276c4d36c" />
<img width="1920" height="907" alt="Screenshot 2026-12-05 164213" src="https://github.com/user-attachments/assets/4e76c38d-f9f5-4bb8-a34a-d4e71b52c395" />
<img width="1200" height="1000" alt="4936387165667658997_121" src="https://github.com/user-attachments/assets/0937c4a7-bebb-4324-bdb2-d19eb111a21e" />
<img width="390" height="1600" alt="4938638965481344249_119" src="https://github.com/user-attachments/assets/d21dc12e-9b8a-46e8-84dd-9a0eac66910d" />
<img width="390" height="1500" alt="4938638965481344250_119" src="https://github.com/user-attachments/assets/fd5ef906-7d38-4da7-a810-f32123f7a1dc" />



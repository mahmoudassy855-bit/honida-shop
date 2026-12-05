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
<img width="1280" height="1500" alt="4936387165667658999_119" src="https://github.com/user-attachments/assets/e4ab89e4-6577-45f9-acc2-7e9da788fe12" />
<img width="1100" height="620" alt="4938638965481344251_121" src="https://github.com/user-attachments/assets/2b00b2f4-f59b-4b0d-bb23-1a84f2c5d27f" />
<img width="1920" height="1020" alt="Screenshot 2026-12-05 164213" src="https://github.com/user-attachments/assets/fee37d8b-3e9d-4901-a25b-fa9de2101c29" />
<img width="1200" height="1000" alt="4936387165667658997_121" src="https://github.com/user-attachments/assets/740f9df8-9c2b-45e4-9e90-508e0ef943f3" />
<img width="390" height="1600" alt="4938638965481344249_119" src="https://github.com/user-attachments/assets/ccf76676-4b2d-47bc-b5aa-5a4f2e33f90a" />
<img width="390" height="1500" alt="4938638965481344250_119" src="https://github.com/user-attachments/assets/73a462a6-e222-4c0f-9c23-4bcbb35c3115" />

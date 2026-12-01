# VandalSwap — Student Secondhand Marketplace

## Project Overview

VandalSwap is a student-focused secondhand marketplace developed for the Database Systems Lab project at the University of Idaho.

The purpose of this application is to provide a platform where students can buy and sell used items such as textbooks, electronics, furniture, and other everyday essentials at affordable prices.

The application uses HTML, CSS, JavaScript, PHP, and MySQL to provide user authentication, product listings, and database operations.

## Features

- **User Registration:** Create an account using a name, email, and password.
- **User Login:** Log in using registered credentials.
- **Marketplace:** View available secondhand products.
- **Add Product:** Post an item with its name, category, price, condition, and description.
- **Search and Filter:** Search products and filter them by category.
- **Update Product Status:** Mark a product as Sold or Available.
- **Delete Product:** Remove products posted by the logged-in user.
- **Logout:** End the user's session.

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Webpage structure and forms |
| CSS | Website design and styling |
| JavaScript | Search and category filtering |
| PHP | Backend processing, authentication, and database operations |
| MySQL | Database management and storage |
| phpMyAdmin | Creating and managing database tables |
| XAMPP | Local Apache and MySQL server |
| Visual Studio Code | Code development |

## Project Files

```text
VandalSwap/
├── index.php
├── register.php
├── marketplace.php
├── add.php
├── update.php
├── delete.php
├── logout.php
├── db.php
├── database.sql
├── style.css
└── script.js
```

## How to Run the Project

### Step 1: Install XAMPP

Install XAMPP, which provides Apache, PHP, and MySQL.

### Step 2: Download the Project

Clone the repository:

```bash
git clone https://github.com/AanaStha16/VandalSwap.git
```

Place the project folder inside the XAMPP `htdocs` directory.

For macOS, the default location is generally:

```text
/Applications/XAMPP/xamppfiles/htdocs/VandalSwap
```

### Step 3: Start Apache and MySQL

Open XAMPP and start the Apache and MySQL services.

### Step 4: Create the Database

1. Open `http://localhost/phpmyadmin`.
2. Create a database named `vandalswap`.
3. Select the database.
4. Click the **Import** tab.
5. Import the `database.sql` file included in the repository.

The database contains two main tables:

- **users:** Stores user account information.
- **products:** Stores product details and identifies the user who posted each product.

Each product is associated with a user through a foreign key.

### Step 5: Configure Database Connection

Open `db.php` and verify the database settings match your local MySQL installation.

For a default local XAMPP installation:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "vandalswap";
```

### Step 6: Run the Application

Open the following URL in your browser:

```text
http://localhost/VandalSwap/index.php
```

The Login page will appear.

## How to Use VandalSwap

1. Click **Register here** to create a new account.
2. Enter your name, email, and password.
3. Return to the Login page and sign in.
4. Browse the products available in the marketplace.
5. Use the search bar or category filter to find items.
6. Click **Sell an Item** to post a product.
7. Enter the product name, category, price, condition, and description.
8. Submit the form to save the product in the MySQL database.
9. Use **Mark Sold** or **Delete** to manage your own listings.
10. Click **Logout** when finished.

## Database Design

The application uses the `vandalswap` MySQL database.

### Users Table

| Column | Description |
|---|---|
| id | Primary key |
| name | User's full name |
| email | Unique email address |
| password | Hashed password |

### Products Table

| Column | Description |
|---|---|
| id | Primary key |
| user_id | Foreign key referencing users |
| product_name | Name of the item |
| category | Product category |
| price | Selling price |
| item_condition | Condition of the item |
| description | Additional product information |
| status | Available or Sold |
| created_at | Date and time the listing was created |

**Relationship:** One user can create multiple product listings, but each listing belongs to one user.

## Database Operations

VandalSwap demonstrates CRUD operations:

- **Create:** Register users and add product listings.
- **Read:** Retrieve product information from MySQL and display it in the marketplace.
- **Update:** Change a product's availability status.
- **Delete:** Remove product listings.

PHP processes the requests, executes SQL queries, and displays the resulting information in the browser.

## Current Limitations

- The application runs locally using XAMPP.
- Product image uploading is not implemented.
- Online payments and buyer-seller messaging are not implemented.
- The project is intended for educational demonstration rather than public production use.

## GitHub Repository

https://github.com/AanaStha16/VandalSwap

## Developer

**Ananda Lakshmi Shrestha**

University of Idaho

Database Systems Lab — Mini Lab Project Demo 2

November 2026

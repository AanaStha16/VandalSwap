
# VandalSwap — Student Secondhand Marketplace

## Project Overview

VandalSwap is a student-focused secondhand marketplace developed for the Database Systems Lab project at the University of Idaho.

The purpose of this application is to provide a platform where students can buy and sell used items such as textbooks, electronics, furniture, and other everyday essentials at affordable prices.

VandalSwap allows sellers to create product listings, upload images, manage their products, and respond to interested buyers. Buyers can browse available items, submit purchase-interest requests, and communicate with sellers after their requests are accepted.

The application uses HTML, CSS, JavaScript, PHP, and MySQL to provide user authentication, product management, buyer-seller communication, and database operations.

## Features

### 1. User Registration and Login
- Create an account using a name, email, and password.
- Log in using registered credentials.
- Secure password storage using PHP password hashing.
- PHP session-based authentication.
- Show or hide passwords on login and registration forms.
- Log out securely.

### 2. User Profile Management
- View registered account information.
- Update full name and email address.
- Change the account password.
- Verify the current password before saving changes.

### 3. Product Management
- Create listings for secondhand items.
- Enter product name, category, price, condition, and description.
- Upload product images in JPG, PNG, or WebP format.
- View products dynamically from the MySQL database.
- Search for products by keyword.
- Filter listings by category.
- Mark owned products as Sold or Available.
- Delete owned product listings.

### 4. Buyer Interest and Seller Requests
- Buyers can click "I'm Interested" on available products.
- Requests are saved in MySQL with a Pending status.
- Sellers can view requests for their products.
- Sellers can accept or decline requests.
- Accepted requests reserve the corresponding item.
- Buyers can view the status of their requests.
- Duplicate requests for the same buyer and product are prevented.

### 5. Private Buyer-Seller Messaging
- Buyers and sellers can communicate after a request is accepted.
- Only the buyer and seller associated with the request can access its conversation.
- Messages are stored in the MySQL database.
- Messages display the sender's name and timestamp.
- Users can refresh the conversation page to view new replies.
- Buyers and sellers can discuss availability, payment preferences, and pickup arrangements.

Payment and physical item exchanges are handled outside the application.

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Webpage structure and forms |
| CSS | Interface styling and responsive layout |
| JavaScript | Search, category filtering, password visibility, and user interactions |
| PHP | Backend logic, authentication, sessions, uploads, and database operations |
| MySQL | Database storage and relational data management |
| phpMyAdmin | Database creation, management, and SQL queries |
| XAMPP | Local Apache, PHP, and MySQL environment |
| Visual Studio Code | Source code development |
| GitHub | Source code hosting and version control |


### Main Files

- `index.php` — User login
- `register.php` — New account registration
- `logout.php` — End user session
- `profile.php` — Update account information and password
- `marketplace.php` — Display products and buyer-interest actions
- `add.php` — Create product listings and upload images
- `update.php` — Update product availability
- `delete.php` — Delete owned products
- `requests.php` — Display buyer and seller requests
- `request_action.php` — Create, accept, or decline requests
- `conversation.php` — Private messaging between accepted buyers and sellers
- `db.php` — Database connection and session initialization
- `database.sql` — MySQL database schema
- `style.css` — Website styling
- `script.js` — Frontend interactions
- `uploads/` — Storage for uploaded product images

## How to Run the Project

### Step 1: Install XAMPP

Install XAMPP, which provides Apache, PHP, and MySQL.

### Step 2: Download the Project

Clone the GitHub repository:

```bash
git clone https://github.com/AanaStha16/VandalSwap.git
```

Move the downloaded `VandalSwap` folder into the XAMPP `htdocs` directory.

For macOS, the default location is generally:

```text
/Applications/XAMPP/xamppfiles/htdocs/VandalSwap
```

### Step 3: Start Apache and MySQL

Open the XAMPP Manager and start:

- Apache
- MySQL

### Step 4: Create the Database

1. Open `http://localhost/phpmyadmin`.
2. Select the Import tab.
3. Import the `database.sql` file containing the complete VandalSwap schema.
4. Verify that the `vandalswap` database contains four tables.

The required tables are:

- `users`
- `products`
- `inquiries`
- `inquiry_messages`

Use a fresh-install schema for a new installation. Do not reimport table-creation statements over an existing database containing data without checking for conflicts.

### Step 5: Configure Database Connection

Open `db.php` and verify that the database settings match your local MySQL installation.

Example local XAMPP settings:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "vandalswap";
```

These are example local-development credentials. Use the actual credentials configured for your MySQL server.

### Step 6: Configure Product Image Uploads

Ensure the project contains an `uploads` folder:

```text
VandalSwap/uploads/
```

The Apache/PHP process must have permission to write files to this directory.

Uploaded images are saved in this folder, while their relative paths are stored in MySQL.

### Step 7: Run the Application

Open the following URL in your browser:

```text
http://localhost/VandalSwap/index.php
```

The Login page will appear.

## How to Use VandalSwap

### Register and Log In

1. Open the application.
2. Click "Register here."
3. Enter your name, email, and password.
4. Submit the registration form.
5. Log in using your registered credentials.

### Post an Item

1. Log in to VandalSwap.
2. Click "Sell an Item."
3. Enter the product name, category, price, condition, and description.
4. Optionally upload a product image.
5. Click "Post Item."
6. The listing will appear on the Marketplace page.

### Request an Item

1. Log in as a different user.
2. Browse the Marketplace.
3. Find an available product.
4. Click "I'm Interested."
5. Open Requests to view the Pending request.

### Accept or Decline a Request

1. Log in as the seller.
2. Open the Requests page.
3. Find the buyer's request.
4. Click Accept or Decline.
5. The buyer can view the updated request status.

### Communicate with a Buyer or Seller

1. Open an accepted request.
2. Click "Open Conversation."
3. Enter a message.
4. Click "Send Message."
5. Refresh the page to view new replies.

### Manage Your Account

1. Click "My Profile."
2. Update your name or email if needed.
3. Optionally enter a new password and confirm it.
4. Enter your current password.
5. Click "Save Changes."

### Manage Product Listings

Sellers can mark their products as Sold or Available and delete their own listings.

## Database Design

The application uses a MySQL database named `vandalswap`.

### 1. Users Table

| Column | Description |
|---|---|
| id | Primary key |
| name | User's full name |
| email | Unique email address |
| password | Hashed password |

### 2. Products Table

| Column | Description |
|---|---|
| id | Primary key |
| user_id | Foreign key referencing users |
| product_name | Product name |
| category | Product category |
| price | Selling price |
| item_condition | Condition of the item |
| description | Additional information |
| status | Available or Sold |
| created_at | Listing creation timestamp |
| image_path | Path to the uploaded product image |

### 3. Inquiries Table

| Column | Description |
|---|---|
| id | Primary key |
| product_id | Foreign key referencing products |
| buyer_id | Foreign key referencing users |
| status | Pending, Accepted, or Declined |
| created_at | Request creation timestamp |

### 4. Inquiry Messages Table

| Column | Description |
|---|---|
| id | Primary key |
| inquiry_id | Foreign key referencing inquiries |
| sender_id | Foreign key referencing users |
| body | Message content |
| created_at | Message creation timestamp |

### Database Relationships

- One user can create multiple product listings.
- Each product belongs to one seller.
- One product can receive requests from multiple buyers.
- Each inquiry belongs to a specific buyer and product.
- Each accepted inquiry can have multiple conversation messages.
- Each message is associated with a sender.

Primary keys and foreign keys maintain relationships between the database tables.

## Database Operations

VandalSwap demonstrates the four CRUD operations.

### Create
- Register new users.
- Add product listings.
- Submit buyer-interest requests.
- Send private messages.

### Read
- Display marketplace products.
- Retrieve seller information.
- View buyer and seller requests.
- Display saved conversation messages.

### Update
- Update user profile information.
- Change account passwords.
- Change product availability.
- Accept or decline buyer requests.

### Delete
- Remove product listings owned by the logged-in user.
- Delete related inquiries and messages when their product is deleted.

The application also demonstrates SQL JOIN operations, prepared statements, and foreign-key relationships.

## Application Security

The application includes basic security features such as:

- Password hashing and verification.
- PHP session-based authentication.
- Prepared SQL statements.
- Server-side form validation.
- HTML output escaping.
- CSRF protection on newer forms.
- Product ownership checks.
- Access restrictions for private conversations.
- File type and size validation for uploaded images.

The application is an educational project and has not undergone a complete production security audit.

## Current Limitations

- The application is currently configured to run locally using XAMPP.
- Private messages require users to refresh the page to see new replies.
- The website does not process online payments.
- Pickup and payment arrangements happen outside the website.
- Email notifications and real-time messaging are not implemented.
- Additional security testing and deployment configuration would be necessary before public production use.

## Future Improvements

Possible future improvements include:

- Notifications for new buyer requests and messages.
- Real-time messaging.
- Editing existing product details and photos.
- More advanced product search and filtering.
- Better mobile responsiveness.
- Buyer-request cancellation.
- Improved account and marketplace management tools.

## GitHub Repository

https://github.com/AanaStha16/VandalSwap

The GitHub repository contains the application source code. Running PHP and MySQL requires a compatible server environment.

## Developer

**Ananda Lakshmi Shrestha**


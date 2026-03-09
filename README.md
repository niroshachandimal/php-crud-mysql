# PHP CRUD with MySQL

A simple **CRUD** (Create, Read, Update, Delete) web application built with **PHP** and **MySQL**. This project lets you manage client records with fields for name, email, phone, and address. It uses **Bootstrap 5** for the UI and is a good starting point for learning PHP–MySQL integration and basic database operations.

## Features

- **Create** – Add new clients with name, email, phone, and address
- **Read** – View all clients in a table with ID, details, and timestamps
- **Update** – Edit existing client records
- **Delete** – Remove clients with a confirmation step

## Tech Stack

- **PHP** (with MySQLi)
- **MySQL**
- **Bootstrap 5** (via CDN)

## Project Structure

```
php-crud-mysql/
├── index.php      # List all clients
├── create.php     # Add new client
├── edit.php       # Edit existing client
├── delete.php     # Delete client (with confirmation)
├── database.sql   # Database & table setup script
└── README.md
```

## Setup on XAMPP

### 1. Install XAMPP

- Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
- Install it and open **XAMPP Control Panel**

### 2. Start Apache and MySQL

- In XAMPP Control Panel, click **Start** for **Apache** and **MySQL**
- Ensure both show a green “Running” status

### 3. Create the database and table

**Option A – Using phpMyAdmin**

1. Open a browser and go to: **http://localhost/phpmyadmin**
2. Click **New** to create a database
3. Set database name to **`myshop`** and click **Create**
4. Select the **myshop** database, then open the **SQL** tab
5. Paste and run the contents of **`database.sql`** (or the SQL below):

```sql
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Option B – Using MySQL command line**

```bash
mysql -u root -p
```

Then run:

```sql
CREATE DATABASE myshop;
USE myshop;

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Put the project in XAMPP

- Copy the **php-crud-mysql** folder (or clone this repo) into your XAMPP **htdocs** directory  
  - Typical path: **`C:\xampp\htdocs`**
- Rename the folder to **`myshop`**,  
  **or** keep the name **php-crud-mysql** and see the note below about URLs.

So you should have either:

- **`C:\xampp\htdocs\myshop\`** (recommended), or  
- **`C:\xampp\htdocs\php-crud-mysql\`**

### 5. Database credentials

The app uses these defaults (same as XAMPP’s default MySQL):

- **Host:** `localhost`
- **Username:** `root`
- **Password:** *(empty)*
- **Database:** `myshop`

If your MySQL user or password is different, update `$servername`, `$username`, `$password`, and `$database` in:

- `index.php`
- `create.php`
- `edit.php`
- `delete.php`

### 6. Run the application

- If the folder in **htdocs** is **myshop**:  
  **http://localhost/myshop/**
- If the folder is **php-crud-mysql**:  
  **http://localhost/php-crud-mysql/**

If you use **php-crud-mysql** as the folder name, you must replace every **`/myshop/`** in the code with **`/php-crud-mysql/`** (in `index.php`, `create.php`, `edit.php`, `delete.php`) so links and redirects work correctly.

## Usage

1. **List clients** – Open the app URL; you’ll see the client list (empty at first).
2. **Add client** – Click “Add New Client”, fill the form, and submit.
3. **Edit client** – Click “Edit” on a row, change the data, and submit.
4. **Delete client** – Click “Delete”, then confirm in the next screen.

## License

This project is open source and available under the [MIT License](LICENSE).

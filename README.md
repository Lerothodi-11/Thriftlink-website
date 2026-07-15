# ThriftLink

ThriftLink is a simple PHP + MySQL web app for buying and selling second-hand clothing within a community. Buyers browse and search listings, sellers list items, and an admin dashboard handles user verification and management.

## Features

- **Homepage / marketplace** (`index.php`) — browse clothing listings with search and category filters (Tops, Bottoms, Dresses, Shoes, Outerwear), view seller name/location, and add items to a cart (JS modal with a PHP fallback for no-JS clients).
- **User registration** (`register.php`) — buyers and sellers can create an account. New accounts are unverified until approved by an admin.
- **User login** (`login.php`) — session-based login for buyers/sellers; blocked until the account is verified.
- **Admin login** (`admin_login.php`) — separate authentication for administrators.
- **Admin dashboard** (`admin_dashboard.php`) — view all users, verify pending registrations, add/edit/delete users.
- **Database setup scripts**:
  - `loadClothingStore.php` — drops and recreates all tables (`tblAdmin`, `tblUser`, `tblClothes`, `tblOrder`, `tblMessage`) and seeds sample data, including a default admin account.
  - `createTable.php` — rebuilds just `tblUser` and imports rows from a `userdata.txt` file (`FullName|Email|PasswordHash|PhoneNumber|Location|AccountType` per line).
  - `clothingstore.sql` — a full SQL dump of the `ClothingStore` database schema and sample data, importable directly via phpMyAdmin/MySQL CLI.

## Tech Stack

- **Backend:** PHP (procedural, `mysqli` extension)
- **Database:** MySQL / MariaDB
- **Frontend:** Server-rendered HTML/CSS with vanilla JavaScript for interactive elements (cart modal)

## Database Schema

The `ClothingStore` database has five tables:

| Table | Purpose |
|---|---|
| `tblAdmin` | Administrator accounts |
| `tblUser` | Buyer/seller accounts (`AccountType`: `buyer` or `seller`; `IsVerified` flag gates login) |
| `tblClothes` | Clothing listings, linked to a seller via `SellerID` |
| `tblOrder` | Purchases, linking buyer, seller, and clothing item, with payment/delivery status |
| `tblMessage` | Messages between users |

## Getting Started

### Prerequisites

- PHP 7.4+ with the `mysqli` extension enabled
- MySQL or MariaDB
- A local server stack such as XAMPP, WAMP, or MAMP (recommended for quick setup)

### Setup

1. Clone or copy the project into your server's document root (e.g. `htdocs/` for XAMPP).
2. Start your Apache and MySQL services.
3. Create the database and import the schema. Either:
   - Import `clothingstore.sql` into a database named `ClothingStore` via phpMyAdmin or the MySQL CLI, **or**
   - Visit `loadClothingStore.php` in your browser to have it create the database tables and seed sample data automatically.

## Project Structure

```
Thriftlink/
├── admin_dashboard.php     # Admin panel: verify/add/edit/delete users
├── admin_login.php         # Admin authentication
├── clothingstore.sql       # Full database dump (schema + sample data)
├── createTable.php         # Rebuilds tblUser from userdata.txt
├── DBConn.php               # Database connection config
├── index.php                # Storefront: listings, search, filters, cart
├── loadClothingStore.php   # Rebuilds and seeds all database tables
├── login.php                # User login
├── register.php             # User registration
└── images/                  # Product images used on the storefront
```

## Notes & Known Limitations

This appears to be a learning/coursework-style project. Before using it beyond local development, be aware of:

- **Passwords are hashed with MD5**, which is not considered secure for production use. Consider `password_hash()`/`password_verify()` (bcrypt/argon2) instead.
- **SQL queries are built with direct string interpolation in places** (e.g. `index.php`'s add-to-cart handler, `admin_dashboard.php`'s verify/delete actions), which is vulnerable to SQL injection. Prefer prepared statements (`mysqli` prepared statements or PDO) throughout.
- **No CSRF protection** on state-changing admin actions (verify/delete via GET links).
- Database credentials in `DBConn.php` are plaintext defaults (`root` / no password) suited only for local development.

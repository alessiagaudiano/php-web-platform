# php-web-platform

A dynamic web platform built with **CodeIgniter**, developed as part of a university web development course. The project covers the full lifecycle of a PHP MVC application: database design, authentication, role-based access control, CRUD operations, and secure data handling.

---

## Technical Highlights

- **MVC architecture** enforced by CodeIgniter 4's structure (Controllers, Models, Views)
- **Authentication & session management** via CodeIgniter Shield: email/password login, bcrypt password hashing (`$2y$12$` cost factor), login history tracking
- **Role-based access control** with `admin` and `user` roles managed through Shield's groups system
- **Relational database design**: normalized schema with foreign keys, cascading deletes, and a many-to-many join table (`recipe_ingredients`)
- **BLOB image storage** directly in MySQL
- **Environment-based configuration** via `.env` — credentials kept out of source control
- **Web root isolation**: `index.php` served exclusively from `public/`, keeping application logic and framework internals unexposed

---

## Tech Stack

| Layer        | Technology              |
|--------------|-------------------------|
| Framework    | CodeIgniter 4           |
| Auth         | CodeIgniter Shield      |
| Database     | MySQL                   |
| Language     | PHP 8.2+                |
| Frontend     | HTML, CSS, JavaScript   |
| Dependency management | Composer       |
------------------------------------------
---



## Project Structure

```
php-web-platform/
├── app/
│   ├── Controllers/   # Request handling and routing logic
│   ├── Models/        # Data access layer (Query Builder)
│   ├── Views/         # PHP templates
│   └── Config/        # App, database, auth configuration
├── public/            # Web root — only this folder is exposed
├── system/            # CodeIgniter 4 core (unmodified)
├── tests/             # PHPUnit test suite
├── vendor/            # Composer-managed dependencies
├── writable/          # Runtime: logs, cache, uploads
├── mi_base.sql        # Full schema + seed data
├── composer.json
├── env                # Environment config template
└── spark              # CodeIgniter CLI tool
```

---

## Setup

### Requirements

- PHP **8.2+**
- MySQL / MariaDB
- Composer
- PHP extensions: `intl`, `mbstring`, `mysqlnd`, `json`

### Installation

```bash
git clone https://github.com/alessiagaudiano/php-web-platform.git
cd php-web-platform
composer install
cp env .env
```

Edit `.env`:

```ini
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = mi_base
database.default.username = your_user
database.default.password = your_password
database.default.DBDriver = MySQLi
```

Import the schema:

```bash
mysql -u your_user -p mi_base < mi_base.sql
```

Start the dev server:

```bash
php spark serve
```

### Web Server

Point the document root to `public/`:

```apache
<VirtualHost *:80>
    DocumentRoot /path/to/php-web-platform/public
    ServerName php-web-platform.local
</VirtualHost>
```


## Academic Note

This repository serves as a public technical showcase for academic project at **Universidad de Cádiz**. The project was developed in collaboration with:
* **CasMicMue**
* **FranNavarroTH**
* **amancio-gutierrez**


---


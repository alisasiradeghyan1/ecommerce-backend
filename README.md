# Ecommerce Backend

A modern PHP-based e-commerce backend application built with **Laravel 13** and **Filament 5**. This project provides a robust API and admin panel for managing e-commerce operations including products, orders, payments, and user management.

## 🎯 Project Overview

This repository contains the backend infrastructure for an e-commerce platform, featuring:

- **Laravel 13 Framework** - A powerful PHP web framework
- **Filament Admin Panel** - A modern admin interface for content management
- **Stripe Integration** - Payment processing and management
- **Laravel Sanctum** - API token authentication
- **Docker Support** - Containerized deployment
- **PostgreSQL Support** - Database with Docker compatibility

## 🛠️ Tech Stack

| Technology | Version | Purpose |
|-----------|---------|---------|
| PHP | 8.3+ | Programming Language |
| Laravel | 13.0 | Web Framework |
| Filament | 5.0 | Admin Panel |
| Laravel Sanctum | 4.0 | API Authentication |
| Laravel Breeze | 2.0 | Authentication Scaffolding |
| Stripe | 20.1 | Payment Processing |
| Guzzle HTTP | 7.2 | HTTP Client |
| Docker | - | Containerization |
| PostgreSQL | - | Database (in Docker) |

**Language Composition:**
- PHP: 99.7%
- Dockerfile: 0.3%

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.3** or higher
- **Composer** - PHP dependency manager
- **Node.js** and **npm** - For frontend assets
- **Docker** and **Docker Compose** (optional, for containerized setup)
- **PostgreSQL** or **MySQL** - Database server
- **Redis** (optional) - For caching and queue management

## 🚀 Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/alisasiradeghyan1/ecommerce-backend.git
cd ecommerce-backend
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

Copy the example environment file:

```bash
cp .env.example .env
```

Update `.env` with your configuration:

```env
APP_NAME=YourAppName
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Stripe Configuration
STRIPE_SECRET=your_stripe_secret_key
STRIPE_PUBLIC=your_stripe_public_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Seed the Database (Optional)

```bash
php artisan db:seed
```

### 7. Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 🐳 Docker Setup

### Using Docker Compose

1. **Build the Docker image:**

   ```bash
   docker build -t ecommerce-backend .
   ```

2. **Run with Docker Compose:**

   ```bash
   docker-compose up -d
   ```

### Dockerfile Overview

The project includes a `Dockerfile` configured with:

- **Base Image:** PHP 8.5 FPM
- **Extensions:** PDO, PostgreSQL, Intl, Zip, Redis
- **Composer:** Latest version installed
- **Working Directory:** `/var/www`

## 📚 Project Structure

```
ecommerce-backend/
├── app/                    # Application code
│   ├── Models/            # Eloquent models
│   ├── Http/              # Controllers and middleware
│   └── Services/          # Business logic
├── config/                # Configuration files
├── database/              # Migrations and seeders
├── routes/                # API and web routes
├── storage/               # Logs and file storage
├── tests/                 # Unit and feature tests
├── bootstrap/             # Laravel bootstrap files
├── resources/             # Views and assets
├── composer.json          # PHP dependencies
├── Dockerfile             # Docker configuration
├── .env.example           # Environment variables template
└── README.md              # This file
```

## 🔐 Key Features

### Authentication

- **Laravel Sanctum** - Token-based API authentication
- **Laravel Breeze** - User authentication scaffolding
- Built-in user registration and login

### Payment Processing

- **Stripe Integration** - Secure payment handling
- Webhook support for payment events
- Order payment management

### Admin Panel

- **Filament Admin Dashboard** - Modern admin interface
- Resource management
- Built-in CRUD operations

### API

- RESTful API endpoints
- Token-based authentication
- Error handling and validation

## 🧪 Testing

Run tests using PHPUnit:

```bash
php artisan test
```

For code style checking:

```bash
composer run-script pint
```

## 📦 Key Dependencies

| Package | Purpose |
|---------|---------|
| `laravel/framework` | Core framework |
| `filament/filament` | Admin panel |
| `laravel/sanctum` | API authentication |
| `stripe/stripe-php` | Payment processing |
| `guzzlehttp/guzzle` | HTTP requests |
| `laravel/breeze` | Auth scaffolding |

### Development Dependencies

| Package | Purpose |
|---------|---------|
| `phpunit/phpunit` | Testing framework |
| `laravel/pint` | Code styling |
| `laravel/sail` | Docker development environment |
| `fakerphp/faker` | Data generation for testing |

## 🔧 Configuration

### Database

Configure your database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

### Cache & Session

```env
CACHE_DRIVER=file
SESSION_DRIVER=file
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### Mail

```env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS=hello@example.com
```

## 📝 Environment Variables

Key environment variables to configure:

| Variable | Description | Example |
|----------|-------------|---------|
| `APP_ENV` | Application environment | `local` or `production` |
| `APP_DEBUG` | Debug mode | `true` or `false` |
| `DB_CONNECTION` | Database type | `mysql` or `pgsql` |
| `STRIPE_SECRET` | Stripe secret key | `sk_test_...` |
| `STRIPE_PUBLIC` | Stripe public key | `pk_test_...` |

## 🚢 Deployment

### Prerequisites

- PHP 8.3+ on server
- Composer installed
- Web server (Apache/Nginx)
- PostgreSQL/MySQL database

### Steps

1. Clone repository to production server
2. Install dependencies: `composer install --no-dev`
3. Set `.env` with production values
4. Run migrations: `php artisan migrate --force`
5. Clear cache: `php artisan cache:clear`
6. Set permissions: `chmod -R 775 storage bootstrap/cache`
7. Configure web server to point to `public/` directory

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 📧 Support

For support or questions, please open an issue on the GitHub repository.

## 👤 Author

**Alisa Siradeghyan**
- GitHub: [@alisasiradeghyan1](https://github.com/alisasiradeghyan1)

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)
- [Stripe API Documentation](https://stripe.com/docs/api)
- [Docker Documentation](https://docs.docker.com/)

---

**Created:** May 2026
**Last Updated:** May 12, 2026

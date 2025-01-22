# Darsya Peduli

## About

Darsya Peduli is a donation management system built with Laravel that helps track and manage donation boxes placed in various locations. The system helps officers efficiently collect and record donations from these boxes through a QR code-based tracking system.

## Features

- Donation Box Management
  - Track donation boxes across multiple locations
  - Generate unique QR codes for each donation box
  - Record collection history and amounts
- Officer Management
  - Assign officers to specific collection routes/areas
  - Track officer collection activities
- QR Code System
  - Generate unique QR codes for each donation box
  - Quick scanning for efficient collection recording
  - Batch printing of QR codes for new donation boxes
- Collection Tracking
  - Record collection dates and amounts
  - Track donation trends by location
  - Generate collection reports
- Admin Dashboard (Filament)
  - Comprehensive management interface
  - Real-time collection statistics
  - Report generation
- Modern UI with Tailwind CSS

## System Workflow

1. Admin creates donation box entries in the system
2. System generates unique QR codes for each box
3. QR codes are printed and attached to physical donation boxes
4. Officers scan QR codes during collection rounds
5. System records collection details (amount, date, officer)
6. Admin can monitor collections and generate reports

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM/PNPM
- MySQL/PostgreSQL

## Installation

1. Clone the repository:
```bash
git clone https://github.com/yourusername/darsya-peduli.git
cd darsya-peduli
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install JavaScript dependencies:
```bash
pnpm install
```

4. Set up environment variables:
```bash
cp .env.example .env
php artisan key:generate
```

5. Configure your database in the `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. Run migrations:
```bash
php artisan migrate
```

7. Build assets:
```bash
pnpm run build
```

## Usage

1. Start the development server:
```bash
php artisan serve
```

2. Access the admin dashboard at `http://localhost:8000/admin`

3. For QR code generation:
```
/qr/{box_id}.svg
```

4. For batch QR code printing:
```
/qr/print
```

5. Officer collection interface:
```
/collect
```

## Dependencies

- [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) - For QR code generation
- [Filament](https://filamentphp.com/) - Admin panel and UI components
- Laravel Framework 11.x
- Tailwind CSS

## License

This project is private project for Darsya Peduli.

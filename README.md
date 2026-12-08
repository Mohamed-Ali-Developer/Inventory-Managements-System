<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Medicine Inventory System
 
A Laravel web application for managing a medicine inventory: batches with expiry dates, storage locations, sales, stock counts, damaged medicines, purchase orders, and automatic reports.
 
> **Status:** work in progress. The database layer (migrations, models, factories, seeders) is finished and tested. Business rules and the user interface are planned.
 
## Features
 
### Done
 
- Database schema with 20 tables (migrations) and Eloquent models
- Soft delete for master data (employees, medicines, locations, suppliers, customers, batches, reports), so history stays intact
- Factories for all models
- Seeded system data: System employee (ID 1), "Stock Count Adjustment" supplier (ID 1), and default settings
- Automated tests for the database layer
 
### Planned
 
- Sales with FEFO batch selection (earliest expiry first) and all-or-nothing rejection
- Expiry alerts (60 and 30 days) and low-stock order alerts
- Stock counts with manager approval
- Controlled-medicine monthly limit per customer
- Automatic PDF reports every 12 hours and a CEO dashboard
- Arabic and English interface, responsive on desktop and mobile
 
## Roles
 
CEO, Sales Manager, Sales Employee, Warehouse Manager, Warehouse Employee, and a special System employee used for automatic records. The System employee cannot log in.
 
## Requirements
 
- PHP and Composer (see `composer.json` for the required version)
- MySQL
- Node.js and npm (for Vite)
 
## Installation
 
```bash
git clone <your-repository-url>
cd <project-folder>
 
composer install
npm install
 
cp .env.example .env
php artisan key:generate
```
 
Open `.env` and set your database settings (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Then create the tables and the seed data:
 
```bash
php artisan migrate --seed
```
 
## Running the tests
 
The tests use a **separate MySQL database**. They rebuild it on every run, so never point it at your real data.
 
1. Create an empty MySQL database for tests (the project uses `medicine_inventory_test`).
2. Check that `phpunit.xml` uses that database name.
3. Run:
 
```bash
php artisan test
```
 
To run one test file:
 
```bash
php artisan test --filter=ConstraintsTest
```
 
### What the tests cover
 
| Area | What is tested |
|------|----------------|
| Factories | Every factory creates a valid record |
| Seeders | System employee, system supplier, default settings, safe to run twice |
| Constraints | Unique batch number, one user per employee, required columns, valid roles, foreign key restrict, no negative quantity |
| Models | Soft delete keeps history, relationships, stock count discrepancy |
 
Why MySQL for tests: SQLite does not enforce `unsigned` columns, so a negative quantity would not be rejected there.
 
## Project structure
 
```
app/Models/            Eloquent models
database/migrations/   Table definitions
database/factories/    Test data generators
database/seeders/      System data (System employee, settings)
tests/Feature/         Database, factory, seeder and model tests
```
 
## Key design rules
 
- Master records are never hard-deleted. They are deactivated with Laravel soft delete.
- Transaction records (sales, damage, transfers, counts) are never deleted.
- A sale copies the medicine price at sale time, so later price changes do not affect old sales.
- `batch_number` is unique across the whole system.
- Stock updates must be atomic, so two employees can never sell more than the available quantity.
 
## License
 
Add a license here (for example MIT), or remove this section.
 

# DiBella

A lightweight print production assistant for web. Upload a print file, preview it, and configure finishing options with business rules enforced on the backend.

Built with Laravel. This is a workflow tool inspired by real print production environments: quick turnaround, clear file inspection, and options that only apply when the material qualifies for them.

## Features (v1)

- Upload a print file (poster, flyer, etc.) and view it in the browser
- Display file metadata: filename, file size, pixel dimensions, and DPI
- Color / black-and-white preview toggle
- Lamination finish selection (gloss, matte, or none) with a visual overlay preview
- Business rules: lamination is only available for qualifying sizes and material types (validated server-side, reflected dynamically in the UI)
- Quantity input
- Uploaded files and their metadata are persisted to the database

## Planned (future versions)

- Price quoting based on size, material, finish, and quantity
- Multi-page PDF support
- Job status workflow (received, proofing, printed, completed)
- Admin dashboard with job history, filtering, and search

## Tech Stack

- PHP 8+ / Laravel
- MySQL
- Blade templates
- Alpine.js for lightweight UI interactivity (toggle states, conditional option visibility)
- Vanilla JavaScript fetch for any live server calculations

## Requirements

- PHP 8.2+
- Composer
- MySQL
- Node.js and npm (for asset compilation)

## Installation

```bash
git clone [https://github.com/malachiperrin/Dibella.git]
cd dibella
composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`, then run:

```bash
php artisan migrate
php artisan serve
```

## Architecture Notes

- File uploads are stored in `storage/app/uploads` with metadata persisted to an `uploads` table (filename, path, size, dimensions, DPI, MIME type).
- Finishing rules (which sizes and material types qualify for lamination) live in database lookup tables, not hardcoded in the views.
- Validation is enforced server-side in Laravel form requests. Client-side behavior only controls visibility and feedback, never correctness.

## License

GNU GENERAL PUBLIC LICENSE

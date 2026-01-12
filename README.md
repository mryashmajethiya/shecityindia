# SheCity India - Laravel Application

This is a Laravel-based website for SheCity India, converted from Next.js/React to a pure Laravel application.

## Requirements

- PHP >= 8.1
- Composer
- Node.js >= 18 (for building assets)
- MySQL/PostgreSQL/SQLite

## Installation

1. **Install PHP dependencies:**
   ```bash
   composer install
   ```

2. **Install Node.js dependencies:**
   ```bash
   npm install
   ```

3. **Copy environment file:**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

5. **Configure your database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=shecity
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations (if you have any):**
   ```bash
   php artisan migrate
   ```

7. **Build assets:**
   ```bash
   npm run build
   ```

   Or for development:
   ```bash
   npm run dev
   ```

## Development

To run the development server:

```bash
php artisan serve
```

And in another terminal, run Vite for hot module replacement:

```bash
npm run dev
```

The application will be available at `http://localhost:8000`

## Project Structure

- `resources/views/` - Blade templates
- `resources/views/layouts/` - Main layout file
- `resources/views/partials/` - Reusable Blade components
- `resources/css/app.css` - Tailwind CSS styles
- `resources/js/app.js` - JavaScript functionality
- `routes/web.php` - Web routes
- `public/` - Public assets (images, etc.)

## Features

- Responsive design with Tailwind CSS
- Modern UI components
- Mobile-friendly navigation
- Banner slider
- Contact forms
- Podcast video section
- Statistics counter
- And more...

## Notes

- All images are currently using external URLs (Unsplash). You may want to replace these with local images.
- The contact form currently doesn't have backend processing. You'll need to add a controller to handle form submissions.
- Some interactive features use vanilla JavaScript instead of React.

## License

This project is proprietary.

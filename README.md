# Laravel Weather

A Laravel application for retrieving, processing, and displaying daily weather data for different cities.

The application uses the [Open-Meteo API](https://open-meteo.com/) to retrieve weather information and stores the processed data in an SQLite database.

## Features

- Retrieve and parse weather data from Open-Meteo.
- Store daily weather information in the database.
- Manage cities through an administration panel.
- View weather information by city and date.
- Admin authentication.
- API authentication and token management for administrative operations.
- Public REST API endpoint for retrieving weather data.

## Admin Panel

The application includes an administration panel with the following features:

- Admin authentication.
- Add and manage cities.
- View weather information for selected cities and dates.
- Run the weather parser to retrieve and update weather data.
- Edit weather records.

## Weather Information

The application stores the following daily weather information:

- Average temperature
- Maximum temperature
- Minimum temperature
- Humidity
- Wind speed
- Precipitation
- Weather code

## Weather Parser

The application includes an Artisan command for retrieving and updating weather data.

To parse weather data for all configured cities:

```bash
php artisan weather:parse
```

To parse weather data for a specific city:

```bash
php artisan weather:parse {city_id}
```

## Technologies

- PHP 8.3+
- Laravel 13
- SQLite
- Open-Meteo API
- Laravel Sanctum

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/grairsah-ops/laravel_weather.git
   cd laravel_weather
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

3. Create your environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, use:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Configure the database in `.env`:

   ```env
   DB_CONNECTION=sqlite
   ```

   Create the SQLite database file if it does not exist:

   ```powershell
   New-Item database/database.sqlite -ItemType File
   ```

6. Set a secure administrator password in `.env`:

   ```env
   ADMIN_PASSWORD=your_secure_password
   ```

7. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

The application will be available at:

`http://127.0.0.1:8000`

## API

The application provides a public endpoint for retrieving weather information.

**Endpoint:**

```http
GET /api/weather
```

**Query parameters:**

| Parameter | Description |
|---|---|
| `city` | City name |
| `date` | Date in YYYY-MM-DD format |

**Example request:**

```http
GET http://127.0.0.1:8000/api/weather?city=Buenos%20Aires&date=2026-11-11
```

The endpoint returns weather data in JSON format.

If the requested city or date is not found, the API returns a 404 response.

## Weather Data Source

Weather data is retrieved from [Open-Meteo](https://open-meteo.com/).

No API key is required for the Open-Meteo service used by this project.
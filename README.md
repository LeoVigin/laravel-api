# Laravel

This is a repository for the Laravel assignment

## Installation & Start

- Download the folder or clone the repository using

```bash
git clone https://github.com/LeoVigin/laravel-api.git
```

- Open the project in any local development server
- Install the dependencies and the vendor folder:

```bash
composer install
npm install
```

- Make a copy of the .env.example:

```bash
copy .env.example .env
```

- Generate your key:

```bash
php artisan key:generate
```

- Remove cache with:

```bash
php artisan config:clear
```

- Use the last migration:

```bash
php artisan migrate
```

- Send data to your database with:

```bash
php artisan db:seed
```

- Access the app at localhost:8000. Localhost:5173 is used for the assets, you do not need to open it
- Start the project using those commands on separate terminals:

```bash
php artisan serve
npm run dev
```

## Pages

You now have access to those different pages:

- `/` : the existing tracks
- `/register` : to create your account
- `/login` : log in to your account
- `/playlists` : (*only available when logged in*) create, view and manage your playlists
- `/api-keys` : (*only available when logged in*) create and manage your API keys

## Export / Get playlists' data

Returns all the playlists of the key's owner, with their tracks, as JSON.

```bash
curl -H "x-api-key: YOUR_KEY" -H "Accept: application/json" \
http://localhost:8000/api/playlists
```

## Authors

@LeoVigin <br>

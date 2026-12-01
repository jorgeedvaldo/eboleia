# eBoleia — Transportes & Entregas

Site institucional da app **eBoleia** (Angola). Por agora mostra uma página "Brevemente"
com o formulário de registo de motoristas.

- Laravel 9.x (mesma versão do `angola-emprego`), PHP ^8.0.2
- Sem build de front-end: CSS/JS em `public/css/site.css` e `public/js/site.js`
- Registos guardados na tabela `driver_applications`

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
# configurar DB_* no .env
php artisan migrate
php artisan serve
```

## Estrutura

- `resources/views/home.blade.php` — página inicial
- `resources/views/partials/driver-form.blade.php` — modal do formulário
- `app/Http/Controllers/DriverApplicationController.php` / `app/Http/Requests/StoreDriverApplicationRequest.php`
- `app/Models/DriverApplication.php`

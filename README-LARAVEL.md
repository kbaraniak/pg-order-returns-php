Laravel 13 setup (Nix shell)

Inside the project directory run:

```bash
nix-shell
# in the shell (first start will bootstrap composer locally):
# start local postgres (optional)
pg-start

# create laravel 13 project
composer create-project laravel/laravel myapp "13.*"

# install JS deps and build
cd myapp
pnpm install # or yarn install
pnpm run build

# serve app for development
php artisan serve --host=127.0.0.1 --port=8000
```

Notes:
- Composer is bootstrapped into `.composer/` inside the workspace (no system composer required).
- PHP 8.3 + common extensions for Laravel (mbstring, bcmath, intl, fileinfo, zip, xml, curl, pgsql) are enabled in the nix shell.
- Use `pg-start` to init/start a local PostgreSQL cluster in `.pgdata` with a project-local socket directory `.pgsocket`.

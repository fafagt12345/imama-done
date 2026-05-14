web: php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
worker: php artisan queue:work --verbose --tries=3 --timeout=90
release: php artisan migrate --force
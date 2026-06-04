setup: up composer-install artisan-key-generate artisan-storage-link

composer-install:
	docker compose exec app composer install

artisan-key-generate:
	docker compose exec app php artisan key:generate

artisan-storage-link:
	docker compose exec app php artisan storage:link

up:
	docker compose up -d

ps:
	docker compose ps

down:
	docker compose down

fix:
	docker compose exec app bash -c "./vendor/bin/pint"

lint:
	docker compose exec app bash -c "./vendor/bin/phpstan"

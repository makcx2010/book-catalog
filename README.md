## Каталог книг

Yii2-приложение для учета книг, авторов, гостевых подписок и отчета ТОП-10 авторов.

Стек: PHP 8.3, Yii2, MariaDB, Nginx, Docker.

### Запуск
С помощью Docker можно быстро запустить и проверить локально.

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php yii migrate --interactive=0
docker compose exec app php yii user/create demo demo123
```

Приложение доступно на `http://localhost:8080`.

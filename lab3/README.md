# ЛР №3 · АвтоДоба

Дядюренко Валерія Василівна, група 6.1263. Варіант 2 — оренда автомобілів.
Тема market-grid зі стартера ЗНУ збережена з ЛР №2. Три категорії оренди та чотири комплектації в кожній. Дані й контакти навчальні.

## Запуск

У Windows запустити Docker Desktop у режимі Linux containers. У каталозі lab3 відкрити start-lab3.cmd або виконати команди нижче. Для наявного .env пропустити копіювання, для наявного APP_KEY пропустити генерацію ключа.

```sh
cp .env.example .env
docker compose config --quiet
docker compose up -d
docker compose logs mysql
docker compose exec --user application app sh
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan migrate:status
php artisan model:show Category
php artisan model:show Product
php artisan db:show --counts
php artisan db:seed
php artisan db:show --counts
php artisan route:list
exit
```

MySQL 8.4 зберігає дані в mysql-data. Перевірка готовності БД виконується перед запуском app. На обох перевірках очікується 3 категорії і 12 продуктів. Фабрики створюють моделі в пам’яті, firstOrCreate шукає запис за slug, тому повторний запуск не перезаписує дані. Якщо 8183 зайнятий, узгодити APP_PORT і APP_URL у .env та base_url у Postman.

## Браузер

- http://localhost:8183/ — три рекомендації та пошук.
- http://localhost:8183/catalog — 9 авто на першій сторінці, 3 на другій.
- http://localhost:8183/catalog/terra-x-city — оголошення.
- http://localhost:8183/catalog?q=Terra&sort=price_asc — пошук і ціни за зростанням.
- http://localhost:8183/catalog?q=absent-lab3-product — порожній результат.
- http://localhost:8183/catalog?sort=invalid — помилка біля поля після повернення до форми.

## Postman

Import → postman/lab3.postman_collection.json. У Variables колекції перевірити base_url = http://localhost:8183 без кінцевого слеша. Спочатку виконати запит 1, який записує змінні для наступних перевірок. У колекції вибрати Run collection → Run manually, залишити всі 16 запитів у початковому порядку, 1 ітерація, Run. Перевірки охоплюють типи полів, вибірку, порядок цін, сторінки, 422 та 404. Очікується 48 успішних перевірок.

## Завершення

З каталогу lab3 виконати docker compose stop. Для повторного запуску docker compose start. Не видаляти том mysql-data.

# Лабораторна робота №4 — API та OpenAPI

Дядюренко Валерія Василівна, група 6.1263, варіант 2. Предметна область: оренда автомобілів («АвтоДоба»).

Проєкт розвиває каталог ЛР №3. Laravel 13, MySQL 8.4 і Scramble запускаються в окремому Docker Compose проєкті `lab4` з власним томом даних. Порт застосунку: `http://localhost:8184`.

## Запуск на Windows

Запустіть Docker Desktop і файл `start-lab4.cmd`. Скрипт створить `.env`, якщо його немає, запустить контейнери, встановить залежності, виконає міграції та початкове заповнення, згенерує `api.json`.

Альтернативно в PowerShell з цієї папки:

```powershell
Copy-Item .env.example .env
docker compose up -d
docker compose exec -T --user application app composer install
docker compose exec -T --user application app php artisan key:generate
docker compose exec -T --user application app php artisan migrate --seed
docker compose exec -T --user application app php artisan scramble:export --path=api.json
```

Якщо `.env` вже створений, повторно генерувати ключ не потрібно. Початкові дані: 3 категорії та 12 автомобілів. Том `valeriia-lab4_mysql-data` не залежить від ЛР №3.

## API та документація

- `http://localhost:8184/docs/api` — інтерактивна документація Scramble.
- `http://localhost:8184/docs/api.json` — актуальна OpenAPI специфікація.
- `api.json` — збережений експорт специфікації.
- `http://localhost:8184/catalog` — HTML каталог з ЛР №3.

| Маршрут | Методи | Призначення |
| --- | --- | --- |
| `/api/products` | GET, POST | Список і створення автомобілів |
| `/api/products/{product}` | GET, PUT/PATCH, DELETE | Деталі, зміна та видалення |
| `/api/categories` | GET, POST | Список і створення категорій |
| `/api/categories/{category}` | GET, PUT/PATCH, DELETE | Деталі, зміна та видалення |
| `/api/catalog`, `/api/catalog/{slug}` | GET | Публічний каталог ЛР №3 |

Успішне створення повертає 201, видалення — 204. Помилки валідації повертають 422, відсутній ресурс — 404. Видалення категорії, що містить автомобілі, повертає 409 з поясненням. Запити перевіряють поля, сервіси обробляють записи, ресурси формують відповіді.

## Перевірка

Скрипт `verify_api.py` перевіряє 14 API запитів та HTML каталог. Він створює тимчасові категорію й автомобіль, перевіряє CRUD, 422, 404 і 409, видаляє створені записи й підтверджує початкові кількості 3/12. Запуск з кореня робочої папки: `python verify_api.py`. Результат зберігається в `lab4-results.json` поруч зі скриптом.

Для зупинки без втрати даних: `docker compose stop`. Для повторного запуску: `docker compose start`.

Дядюренко Валерія Василівна, група 6.1263. Варіант 2.

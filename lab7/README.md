# Лабораторна робота №7. Аутентифікація та авторизація

Дядюренко Валерія Василівна, група 6.1263. Каталог «АвтоДоба».

Запустіть Docker Desktop. У каталозі lab7 виконайте start-lab7.cmd. Потрібен Node.js 24 або новіший із підтримкою Vite 8. Скрипт збирає React, запускає окремі контейнери, встановлює PHP-залежності та застосовує міграції.

Створіть локальні облікові записи. Команда запросить пароль без відображення введення.

```powershell
docker compose exec app php artisan catalog:user editor@autodoba.test editor
docker compose exec app php artisan catalog:user viewer@autodoba.test viewer
```

- http://localhost:8187/catalog — публічний каталог.
- http://localhost:8187/login — форма входу.
- http://localhost:8187/admin — адмінпанель редактора.
- http://localhost:8187/docs/api — контракт API.

Fortify обробляє вхід і вихід. Sanctum використовує сесію для запитів із React. Для змін React передає CSRF-токен. Правило manage-catalog діє для сторінок адмінпанелі й API товарів та категорій. Гість отримує 401 від захищеного API, а користувач із роллю viewer — 403.

Після роботи виконайте docker compose stop.

Дядюренко Валерія Василівна, група 6.1263. Варіант 2.

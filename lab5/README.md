# Лабораторна робота №5. Основи React

Дядюренко Валерія Василівна, група 6.1263. Варіант 2, каталог автомобілів «АвтоДоба».

У Windows запустіть Docker Desktop і відкрийте start-lab5.cmd. Скрипт встановлює залежності, збирає ресурси Vite, запускає Docker Compose та готує базу даних. Потрібен Node.js 24 або новіший із підтримкою Vite 8.

- http://localhost:8185/admin — огляд каталогу.
- http://localhost:8185/admin/products — таблиця автомобілів із пагінацією.
- http://localhost:8185/admin/categories — таблиця категорій.
- http://localhost:8185/catalog — публічний каталог.

Blade формує навігацію, React монтується в #admin-content. Дані надходять із GET /api/products (8 позицій на сторінку, загальна кількість у meta.total) і GET /api/categories. Після роботи виконайте docker compose stop у каталозі lab5.

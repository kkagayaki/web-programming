# Лабораторна робота №8. Черги та WebSocket

Дядюренко Валерія Василівна, група 6.1263. Каталог «АвтоДоба».

Кластер оберіть у власному застосунку Pusher Channels.

1. Увімкніть Docker Desktop. Створіть застосунок AutoDoba Lab 8 у Pusher Channels. Скопіюйте .env.example до .env, якщо файл ще не створений. Укажіть PUSHER_APP_ID, PUSHER_APP_KEY, PUSHER_APP_SECRET і PUSHER_APP_CLUSTER зі вкладки App Keys. Браузерна збірка використовує тільки ключ і кластер.
2. Запустіть start-lab8.cmd. Скрипт збирає React, запускає контейнери, встановлює залежності PHP та застосовує міграції. Вебзастосунок доступний на http://localhost:8188, Mailpit — на http://127.0.0.1:8125.
3. Створіть локального редактора командою docker compose exec app php artisan catalog:user editor@autodoba.test editor. Команда запитає пароль.
4. Запустіть обидва обробники в окремих терміналах з каталогу lab8.

```powershell
docker compose exec app php artisan queue:work --queue=mail --tries=3 --backoff=5 --timeout=60
docker compose exec app php artisan queue:work --queue=broadcasts --tries=3 --backoff=5 --timeout=60
```

Відкрийте публічний /catalog в окремому вікні та створіть автомобіль через /admin/products. Після фіксації запису Laravel ставить поштове завдання в mail і незалежну подію в broadcasts. Шапка каталогу отримує подію products / product.created через Echo. Поштову скриньку перевіряйте в Mailpit.

За зупиненого обробника mail записи видно у таблиці jobs. Для контрольованого збою пошти запустіть поштового обробника з docker compose exec -e MAIL_PORT=1026 app php artisan queue:work --queue=mail. Після трьох спроб перевірте php artisan queue:failed. Зупиніть цей процес, запустіть обробник зі звичайним портом і виконайте php artisan queue:retry з UUID завдання.

Завершіть обробники через Ctrl+C і виконайте docker compose stop. Дані MySQL залишаться в окремому томі.

Дядюренко Валерія Василівна, група 6.1263. Варіант 2.

# АвтоДоба · Лабораторна робота №2

Дядюренко Валерія Василівна, 6.1263. Варіант 2 — оренда автомобілів.
Тема market-grid з [комплекту ЗНУ](https://github.com/lisnayk/znu-lab-starters).
Однакове розташування добової ціни, коробки передач і застави спрощує порівняння авто.
12 оголошень, 3 рекомендації, демонстраційні контакти. Faker uk_UA, seed 2102.
Кнопка огляду відкриває поштовий клієнт. Сповіщення статичні.

## Локальний запуск (PHP 8.3+, Composer 2)

З кореня репозиторію:

```sh
cd lab2
composer install --no-dev
cp .env.example .env
php artisan key:generate
php artisan route:list
php artisan serve
```

У PowerShell замість cp можна використати Copy-Item. База даних та збірка JS не потрібні.
Перевірка: http://127.0.0.1:8000/ та /catalog, /catalog/terra-x-city,
 /css/styles.css повертають 200. /catalog/missing-item і /missing/page повертають 404.
Після перезапуску дані Terra X City мають збігатися.

## AWS Academy Learner Lab

Ubuntu 24.04 LTS, t3.micro, ключ SSH. Дозволити TCP 22 лише зі своєї адреси /32,
TCP 80 з 0.0.0.0/0. Підключитися через ssh -i key.pem ubuntu@PUBLIC_IPV4.
На новому сервері замінити PUBLIC_IPV4 на адресу вузла:

```sh
sudo apt update
sudo apt install -y nginx git unzip composer php8.3-fpm php8.3-cli php8.3-curl php8.3-mbstring php8.3-xml php8.3-zip
cd /var/www
sudo git clone https://github.com/kkagayaki/web-programming.git
sudo chown -R ubuntu:www-data web-programming
cd web-programming/lab2
composer install --no-dev --optimize-autoloader
cp .env.example .env
sed -i 's/^APP_ENV=.*/APP_ENV=production/;s/^APP_DEBUG=.*/APP_DEBUG=false/;s|^APP_URL=.*|APP_URL=http://PUBLIC_IPV4|' .env
php artisan key:generate
php artisan optimize
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
sudo cp deploy/nginx.conf /etc/nginx/sites-available/lab2
sudo ln -s /etc/nginx/sites-available/lab2 /etc/nginx/sites-enabled/lab2
sudo unlink /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

Повторити перевірки через публічну IPv4-адресу. Після фіксації результатів завершити тимчасовий інстанс (Terminate), перевірити стан Terminated і прибрати окрему групу безпеки.

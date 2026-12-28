# BillWithMe (frontend)

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan serve

Buka http://127.0.0.1:8000. Belum perlu database atau npm.

- Halaman: resources/views
- Gaya dan interaksi: public/css/app.css, public/js/app.js
- Data contoh: config/dummy.php (sebagian masih ditulis langsung di halaman)
- Rute: routes/web.php

<?php

/*
|--------------------------------------------------------------------------
| Registry Modul
|--------------------------------------------------------------------------
|
| Daftar modul yang aktif. ModuleServiceProvider akan me-load Routes/web.php
| dan Routes/api.php dari tiap modul terdaftar. Menambah modul baru cukup
| menambah folder di app/Modules/{Nama} lalu mendaftarkan namanya di sini.
|
*/

return [

    'enabled' => [
        'Auth',
        'Dashboard',
        'Leads',
        'Clients',
        'Packages',
        'Vendors',
        'Payments',
        'Documents',
        'Spreadsheets',
        'Notifications',
        'Settings',
    ],

];

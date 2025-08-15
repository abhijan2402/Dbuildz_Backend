 <?php
// routes/web.php
// Route::get('/{any}', function () {
//     return file_get_contents(public_path('index.html'));
// })->where('any', '^(?!api).*$');


use Illuminate\Support\Facades\Route;

// API routes handled separately in routes/api.php

Route::get('/{any}', function () {
    return file_get_contents(base_path('../public_html/index.html'));
})->where('any', '^(?!api).*$');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageList\PageController;


Route::get('login', [PageController::class, 'Login'] );
Route::get('signup', [PageController::class, 'Signup'] );

// web.php (fichier de routes Laravel)
Route::get('/logout', [PageController::class, 'logout'])->name('logout');


Route::get('dashboard', [PageController::class, 'Dashboard'] );
Route::get('organiser', [PageController::class, 'Organiser'] );
Route::get('list_jour', [PageController::class, 'List_reunion_jour'] );
Route::get('list_prochain', [PageController::class, 'List_reunion_prochain'] );
Route::get('list_pass', [PageController::class, 'List_reunion_pass'] );

Route::get('rejoindre', [PageController::class, 'Rejoindre'] );
Route::get('room', [PageController::class, 'Room'] );



Route::get('administrateurpagelogin', [PageController::class, 'AdminLogin'] );

Route::get('administrateurpagesign', [PageController::class, 'AdminSign'] );

Route::get('accueil', [PageController::class, 'AdminAccueil'] );

Route::get('list_reunion', [PageController::class, 'AdminList'] );

Route::get('reunion', [PageController::class, 'Reunion'] );





Route::get('/', function () {
    return file_get_contents(public_path('index.html'));
});

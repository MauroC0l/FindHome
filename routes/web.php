<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/* Rotte per le case */
Route::match(['get', 'post'], '/houses/ricerca', [App\Http\Controllers\HouseController::class, 'ricerca'])->name('houses.ricerca');
Route::resource('houses', App\Http\Controllers\HouseController::class)->except('destroy', 'manage', 'show');
Route::get('/houses/manage/{id_proprietario}', [App\Http\Controllers\HouseController::class, 'manage']);
Route::get('/houses/{house}', [App\Http\Controllers\HouseController::class, 'show'])->name('houses.show');
Route::get('/houses/{house}/destroy', [App\Http\Controllers\HouseController::class, 'destroy']);
/* Rotta per eliminare un'immagine */
Route::get('/destroyimage', [App\Http\Controllers\HouseController::class, 'deleteImage'])->name('houses.delete_image');
/* Rotta per aggiornare la posizione di due immagini */
Route::get('/reorderimages', [App\Http\Controllers\HouseController::class, 'changePosition'])->name('houses.reorder_images');
/* Rotta per aggiungere foto alla casa dall'edit */
Route::post('/uploadimages', [App\Http\Controllers\HouseController::class, 'uploadImages'])->name('houses.upload_images');

/* Rotte il mercatino di scambio */
Route::match(['get', 'post'], '/marketplace/ricerca', [App\Http\Controllers\MarketplaceController::class, 'ricerca'])->name('marketplace.ricerca');
Route::get('/marketplace/create_libro', [App\Http\Controllers\MarketplaceController::class, 'create_libro'])->name('marketplace.create_libro');
Route::get('/marketplace/create_appunti', [App\Http\Controllers\MarketplaceController::class, 'create_appunti'])->name('marketplace.create_appunti');
Route::get('marketplace/download/{id}', [App\Http\Controllers\MarketplaceController::class, 'download'])->name('marketplace.download');
Route::patch('/marketplace/{marketplace}', [App\Http\Controllers\MarketplaceController::class, 'update'])->name('marketplace.update');
Route::get('/marketplace/{marketplace}/edit_libro', [App\Http\Controllers\MarketplaceController::class, 'edit_libri'])->name('marketplace.edit_libro');
Route::get('/marketplace/{marketplace}/edit_appunti', [App\Http\Controllers\MarketplaceController::class, 'edit_appunti'])->name('marketplace.edit_appunti');
Route::get('/marketplace/appunti/{marketplace}', [App\Http\Controllers\MarketplaceController::class, 'show_appunti'])->name('marketplace.show_appunti');
Route::get('/marketplace/libro/{marketplace}', [App\Http\Controllers\MarketplaceController::class, 'show_libro'])->name('marketplace.show_libro');
Route::resource('marketplace', App\Http\Controllers\MarketplaceController::class)->except('destroy', 'edit', 'show');
Route::get('/marketplace/manage/{user_id}', [App\Http\Controllers\MarketplaceController::class, 'manage'])->name('marketplace.manage');
Route::get('/marketplace/{marketplace}/destroy', [App\Http\Controllers\MarketplaceController::class, 'destroy'])->name('marketplace.destroy');


/* Rotta per il pagamento con chiamata AJAX */
Route::post('/marketplace/pagamento', [App\Http\Controllers\PaymentController::class, 'pagamento'])->name('marketplace.pagamento');
Route::post('/marketplace/saldo', [App\Http\Controllers\PaymentController::class, 'saldo'])->name('marketplace.saldo');

/* Rotte per i preferiti del marketplace (AJAX) */
Route::post('/favorite', [App\Http\Controllers\FavoriteController::class, 'set_preferito'])->name('favorite.set_preferito');
Route::post('/favorite/remove', [App\Http\Controllers\FavoriteController::class, 'remove_preferito'])->name('favorite.remove_preferito');

/* Rotta per le impostazioni dell'utente */
Route::get('/settings', [App\Http\Controllers\SettingController::class, 'settings'])->name('settings');
Route::patch('/settings/{user}', [App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

/* Rotta per andare su FindPlaces */
Route::get('/findplaces', [App\Http\Controllers\FindPlacesController::class, 'index'])->name('findplaces.index');

/* Rotte per la bacheca */
Route::get('/board', [App\Http\Controllers\BoardController::class, 'index'])->name('board.index');
/* Creazione */
Route::get('/board/create', [App\Http\Controllers\BoardController::class, 'create'])->name('board.create');
Route::post('/board/add', [App\Http\Controllers\BoardController::class, 'store'])->name('board.store');
/* Modifica */
Route::get('/board/{board}/edit', [App\Http\Controllers\BoardController::class, 'edit'])->name('board.edit');
Route::patch('/board/update/{board}', [App\Http\Controllers\BoardController::class, 'update'])->name('board.update');
/* Eliminazione */
Route::get('/board/{board}/destroy', [App\Http\Controllers\BoardController::class, 'destroy'])->name('board.destroy');
/* Eliminazione degli annunci più vecchi di 30 giorni */
Route::get('/board/destroy_old', [App\Http\Controllers\BoardController::class, 'deleteOldAnnunci'])->name('board.destroy_old');
/* Visualizzazione di solo i propri annunci */
Route::get('/board/my-posts', [App\Http\Controllers\BoardController::class, 'getMyPosts'])->name('board.my');

/* Rotte che riguardano il login ecc */
Auth::routes();
Route::get('/roleselect', [App\Http\Controllers\Auth\RegisterController::class, 'roleSelect'])->name('auth.roleselect');
Route::get('/registerstudent', [App\Http\Controllers\Auth\RegisterController::class, 'studentRegisterForm'])->name('auth.registerstudent');
Route::get('/registernonstudent', [App\Http\Controllers\Auth\RegisterController::class, 'nonStudentRegisterForm'])->name('auth.registernonstudent');

/* Rotte che riguardano il pannello admin */
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');

Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/users/delete/{id}', [App\Http\Controllers\AdminController::class, 'delete_user'])->name('admin.delete_user');
Route::get('/admin/users/edit/{id}', [App\Http\Controllers\AdminController::class, 'edit_user'])->name('admin.edit_user');
Route::patch('/admin/users/update/{id}', [App\Http\Controllers\AdminController::class, 'update_user'])->name('admin.update_user');

Route::get('/admin/houses', [App\Http\Controllers\AdminController::class, 'houses'])->name('admin.houses');
Route::get('/admin/houses/delete/{id}', [App\Http\Controllers\AdminController::class, 'delete_house'])->name('admin.delete_house');
Route::get('/admin/houses/edit/{id}', [App\Http\Controllers\AdminController::class, 'edit_house'])->name('admin.edit_house');
Route::patch('/admin/houses/update/{id}', [App\Http\Controllers\AdminController::class, 'update_house'])->name('admin.update_house');

Route::get('/admin/marketplace', [App\Http\Controllers\AdminController::class, 'market'])->name('admin.market');
Route::get('/admin/marketplace/delete/{id}', [App\Http\Controllers\AdminController::class, 'delete_market'])->name('admin.delete_market');
Route::get('/admin/marketplace/edit_libro/{id}', [App\Http\Controllers\AdminController::class, 'edit_market_libro'])->name('admin.edit_market_libro');
Route::get('/admin/marketplace/edit_appunti/{id}', [App\Http\Controllers\AdminController::class, 'edit_market_appunti'])->name('admin.edit_market_appunti');
Route::patch('/admin/marketplace/update/{id}', [App\Http\Controllers\AdminController::class, 'update_market'])->name('admin.update_market');

Route::get('/admin/board', [App\Http\Controllers\AdminController::class, 'board'])->name('admin.board');
Route::get('/admin/board/delete/{id}', [App\Http\Controllers\AdminController::class, 'delete_board'])->name('admin.delete_board');
Route::get('/admin/board/edit/{id}', [App\Http\Controllers\AdminController::class, 'edit_board'])->name('admin.edit_board');
Route::patch('/admin/board/update/{id}', [App\Http\Controllers\AdminController::class, 'update_board'])->name('admin.update_board');
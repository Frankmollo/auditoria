<?php

use App\Http\Controllers\AgregaradministradoreController;
use App\Http\Controllers\AgregarvendedoreController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DescuentoController;
use App\Http\Controllers\DeseoController;
use App\Http\Controllers\DetalleproductoController;
use App\Http\Controllers\DetalleventaController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\GestionaradministradoreController;
use App\Http\Controllers\GestionarclienteController;
use App\Http\Controllers\GestionarvendedoreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\NotaventaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TallaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\NotaingresoController;
use App\Http\Controllers\DetalleNotaIngresoController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\FrontalController;
use App\Http\Controllers\VistasController;
use App\Models\Deseo;
use FrontalController as GlobalFrontalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/', function () {
    $deseo = Deseo::all();
    return view('welcome'); //RETORNA LA VISTA WELCOME
});

Auth::routes();
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');




Route::get('auth/facebook', [SocialController::class, 'redirectFacebook']);
Route::get('auth/facebook/callback', [SocialController::class, 'callbackFacebook']);

Route::get('/quienesSomos', [HomeController::class, 'quienesSomos'])->name('quienesSomos');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/inicio', [HomeController::class, 'create'])->name('inicio');




Route::resource('tallas', TallaController::class)->names('tallas');

Route::resource('marcas', MarcaController::class)->names('marcas');

Route::resource('descuentos', DescuentoController::class)->names('descuentos');

Route::resource('inventarios', InventarioController::class)->names('inventarios');

Route::resource('productos', ProductoController::class)->names('productos');

Route::resource('users', UserController::class)->names('users');

Route::resource('notaventas', NotaventaController::class)->names('notaventas');

Route::resource('detalleventas', DetalleventaController::class)->names('detalleventas');

Route::resource('bitacora', BitacoraController::class)->names('bitacora');

Route::resource('roles', RoleController::class)->names('roles');

Route::resource('facturas', FacturaController::class)->names('facturas');

Route::resource('ventas', VentaController::class)->names('ventas');
Route::resource('reportes', ReporteController::class)->names('reportes');
// RUTAS DE LA VISTA USUARIO WELCOME - INTERFAZ

Route::resource('deseos', DeseoController::class)->names('deseos');

Route::resource('compras', VentaController::class)->names('compras');

Route::resource('promocion', PromocionController::class)->names('promocion');

Route::resource('contactos', ContactoController::class)->names('contactos');

Route::resource('catalogos', CatalogoController::class)->names('catalogos');

Route::resource('carritos', CarritoController::class)->names('carritos');

Route::resource('mensajes', MensajeController::class)->names('mensajes');

Route::resource('detalleproductos', DetalleproductoController::class)->names('detalleproductos');

/////////////////////////////////////////////////////
/////////////////////////////////////////////////////
/////////////////////////////////////////////////////

Route::get('/hola/v1', [VistasController::class, 'index1'])->name('vistas.index1');
Route::get('/hola/v2', [VistasController::class, 'index2'])->name('vistas.index2');

Route::get('/carrito', [FrontalController::class, 'carrito_index'])->name('frontal.carrito_index');
Route::get('/notaventa', [FrontalController::class, 'notaventa_index'])->name('frontal.notaventa_index');


Route::resource('notaingresos', NotaingresoController::class)->names('notaingreso');
Route::resource('detallenotaingreso', DetalleNotaIngresoController::class)->names('detallenotaingreso');
Route::resource('proveedor', ProveedorController::class)->names('proveedor');
Route::resource('front', FrontController::class)->names('front');

Route::resource('envio', EnvioController::class)->names('envio');
Route::get('/detallenotaingreso', 'DetalleNotaIngresoController@create');
/////////////////////////////////////////////////////
/////////////////////////////////////////////////////

Route::get('perfil', [UserController::class, 'indexPerfil'])->name('perfil.index');
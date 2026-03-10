<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\Product;
use App\Http\Middleware\AuthMiddlleWare;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\Traits\RouteTrait;

Route::get('/', function () {
    return view('welcome');
});


Route::get("/products", [Product::class, "showMaster"])->name("products_list")->middleware(AuthMiddlleWare::class);
Route::get("/products/create", [Product::class, "showCreate"])->name("products_create")->middleware(AuthMiddlleWare::class);
Route::get("/products/edit/{id}", [Product::class, "showEdit"])->name("products_edit")->middleware(AuthMiddlleWare::class);
Route::get("/products/delete", [Product::class, "showDelete"])->name("products_delete")->middleware(AuthMiddlleWare::class);

Route::post("/products/post", [Product::class, "store"])->name("products_post")->middleware(AuthMiddlleWare::class);
Route::get("/delete/{id}", [Product::class, "delete"])->name("products_delete")->middleware(AuthMiddlleWare::class);
Route::post("/products/update/{id}", [Product::class, "update"])->name("products_update")->middleware(AuthMiddlleWare::class);

Route::post('/products/multiple-delete', [Product::class, 'multipleDelete'])->name('products.multiple.delete')->middleware(AuthMiddlleWare::class);
Route::get("product/pdf/{id}", [Product::class, "downloadPDF"])->name('download.pdf')->middleware(AuthMiddlleWare::class);


//Authentication Routes
Route::get('/register', [AuthenticationController::class, "showRegister"])->name('register');
Route::post("/register/post", [AuthenticationController::class, "register"])->name("register.post");
Route::get("/login", [AuthenticationController::class, "showLogin"])->name("login");
Route::post("/login/post", [AuthenticationController::class, "login"])->name("login.post");
Route::get("/signout", [AuthenticationController::class, "signOut"])->name("signout");


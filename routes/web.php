<?php

use Illuminate\Support\Facades\Route;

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

// User
Route::get('/', 'frontendcontroller@index');
Route::get('/menuDetail', 'frontendcontroller@menu');
Route::get('/eventDetail', 'frontendcontroller@event');
Route::get('/announcementDetail', 'frontendcontroller@announcement');

Route::get('/login-admin', function () {
    return view('admin/login');
});

// Admin
Route::post('/postlogin','admincontroller@login');
Route::group(["middleware" => "main"],function() {
    Route::get('/history', 'admincontroller@tmpHistory');

    Route::get('/admin', function() {
        return view('admin/dashboard');
    });
    Route::get('/test', function() {
        return view('admin/test');
    });
    Route::get('/logout', 'admincontroller@logout');

    // Promo
    Route::post('/postPromo','admincontroller@postPromo');
    Route::post('/statusPromo','admincontroller@statusPromo');
    Route::get('/promo', 'admincontroller@tmpPromo');

    // Event
    Route::get('/event', 'admincontroller@tmpEvent');
    Route::post('/postEvent','admincontroller@postEvent');
    Route::post('/ubhEvent','admincontroller@ubhEvent');
    Route::post('/hpsEvent','admincontroller@hpsEvent');


    //Menu
    Route::get('/menuCafe', 'admincontroller@tmpMenu');
    Route::post('/postMenu','admincontroller@postMenu');
    Route::post('/ubhMenu','admincontroller@ubhMenu');
    Route::post('/hpsMenu','admincontroller@hpsMenu');

    //Menu
    Route::get('/createUser', 'admincontroller@tmpUser');
    Route::post('/postUser','admincontroller@postUser');
    Route::post('/ubhUser','admincontroller@ubhUser');
    Route::post('/hpsUser','admincontroller@hpsUser');

    //Announcement
    Route::get('/announcement', 'admincontroller@tmpAnnouncement');
    Route::post('/postAnnouncement','admincontroller@postAnnouncement');
    Route::post('/hpsAnnouncement','admincontroller@hpsAnnouncement');
    Route::post('/ubhAnnouncement','admincontroller@ubhAnnouncement');
});
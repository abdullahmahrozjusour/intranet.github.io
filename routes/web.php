<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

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

include('website/index.php');

Route::get('/switch-lang/{lang}', function ($lang) {
    if (! in_array($lang, ['en', 'ar'])) {
        abort(400);
    }
 
    session()->put('locale', $lang);
    App::setLocale($lang);
    return redirect()->back();
})->name('switch.lang');

Route::group(['as' => 'admin.', 'prefix' => 'admin'], function () {
    include('admin/auth.php');

    Route::get('/',function(){
        return redirect('admin/dashboard');
    });

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('audit/{id}/{name}', [DashboardController::class, 'audit'])->name('audit.show');

        Route::group(['as' => 'home.', 'prefix' => 'home'], function () {
            include('admin/ceoMessage.php');
            include('admin/announcement.php');
            include('admin/link.php');
            include('admin/event.php');
            include('admin/news.php');
            include('admin/modal.php');
        });

        Route::group(['as' => 'administration.', 'prefix' => 'administration'], function () {
            include('admin/user.php');
            include('admin/role.php');
            include('admin/contact.php');
            include('admin/subscriber.php');
        });

        Route::group(['as' => 'request.', 'prefix' => 'request'], function () {
            include('admin/request.php');
        });

        Route::group(['as' => 'pages.', 'prefix' => 'pages'], function () {
            include('admin/missionVision.php');
            include('admin/director.php');
            include('admin/downloadCenter.php');
            include('admin/organization.php');
            include('admin/usefulContact.php');
        });

        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});

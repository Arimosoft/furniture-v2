<?php

use App\Http\Controllers\admin\AboutController;
use App\Http\Controllers\admin\Action_stepsController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ArticleController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\admin\CountriesController;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\Manual_statisticsController;
use App\Http\Controllers\admin\News_tickerController;
use App\Http\Controllers\admin\OpinionsController;
use App\Http\Controllers\admin\Photo_gallerysController;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\SliderController;
use App\Http\Controllers\front\AboutFrontController;
use App\Http\Controllers\front\ArticlesFrontController;
use App\Http\Controllers\front\contectsFrontController;
use App\Http\Controllers\front\HomeFrontController;
use App\Http\Controllers\front\photo_gallerysFrontController;
use App\Http\Controllers\front\ServicesFrontController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

// Front End

// Route::get('/',function(){
//     return view('front.main');
// });

Route::get('/', [HomeFrontController::class, 'home'])->name('home');
Route::get('/about', [AboutFrontController::class, 'index'])->name('index.front.about');


Route::get('/services', [ServicesFrontController::class, 'index'])->name('index.front.services');
Route::get('/services/{id}/{link_title}', [ServicesFrontController::class, 'show'])->name('show.front.services');

Route::get('/contacts', [contectsFrontController::class, 'index'])->name('index.front.contacts');


Route::get('/articles', [ArticlesFrontController::class, 'index'])->name('index.front.articles');
Route::get('/articles/{id}/{link_title}', [ArticlesFrontController::class, 'show'])->name('show.front.articles');

Route::get('/photo_gallerys', [photo_gallerysFrontController::class, 'index'])->name('index.front.photo_gallerys');


Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
// admin && auth && status
Route::middleware('admin.guest')->group(function () {
    Route::get('matrixzone/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('matrixzone/login', [AuthController::class, 'login'])->name('admin.login.post');
});

Route::middleware(['admin.auth', 'checkAdminStatus'])->group(function () {
    // dashboard
    Route::get('matrixzone/dashboard', [HomeController::class, 'index'])->name('dashboard.index');
    Route::get('matrixzone/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // countries
    Route::get('matrixzone/countries', [CountriesController::class, 'index'])->name('countries.index');
    Route::get('matrixzone/countries/create', [CountriesController::class, 'create'])->name('countries.create');
    Route::post('matrixzone/countries/store', [CountriesController::class, 'store'])->name('countries.store');
    Route::get('matrixzone/countries/show/{id}', [CountriesController::class, 'show'])->name('countries.show');
    Route::post('matrixzone/countries/update/{id}', [CountriesController::class, 'update'])->name('countries.update');
    Route::delete('matrixzone/countries/destroy/{id}', [CountriesController::class, 'destroy'])->name('countries.destroy');

    // admins
    Route::get('matrixzone/admins', [AdminController::class, 'index'])->name('admin.index');
    Route::get('matrixzone/admins/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('matrixzone/admins/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('matrixzone/admins/show/{id}', [AdminController::class, 'show'])->name('admin.show');
    Route::post('matrixzone/admins/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('matrixzone/admins/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::get('matrixzone/admins/profile', [AdminController::class, 'profile'])->name('admin.profile');

    // settings
    Route::get('matrixzone/settings', [SettingsController::class, 'settings'])->name('settings.index');
    Route::get('matrixzone/settings/show', [SettingsController::class, 'show'])->name('settings.show');
    Route::post('matrixzone/settings/update', [SettingsController::class, 'updateSettings'])->name('settings.update');

    // pages settings
    Route::get('matrixzone/page/about', [AboutController::class, 'index'])->name('about.index');
    Route::get('matrixzone/page/about/show', [AboutController::class, 'show'])->name('about.show');
    Route::post('matrixzone/page/about/update', [AboutController::class, 'updateAbout'])->name('about.update');

    // contacts
    Route::get('matrixzone/page/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('matrixzone/page/contacts/show/{id}', [ContactController::class, 'showContact'])->name('contacts.show');
    Route::post('matrixzone/page/contacts/update/{id}', [ContactController::class, 'updateContact'])->name('contacts.update');

    // services
    Route::get('matrixzone/page/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('matrixzone/page/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('matrixzone/page/services/store', [ServiceController::class, 'store'])->name('services.store');
    Route::get('matrixzone/page/services/show/{id}', [ServiceController::class, 'show'])->name('services.show');
    Route::post('matrixzone/page/services/update/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('matrixzone/page/services/destroy/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // articles
    Route::get('matrixzone/page/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('matrixzone/page/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('matrixzone/page/articles/store', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('matrixzone/page/articles/show/{id}', [ArticleController::class, 'show'])->name('articles.show');
    Route::post('matrixzone/page/articles/update/{id}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('matrixzone/page/articles/destroy/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // sliders
    Route::get('matrixzone/home/sliders', [SliderController::class, 'index'])->name('sliders.index');
    Route::get('matrixzone/home/sliders/create', [SliderController::class, 'create'])->name('sliders.create');
    Route::post('matrixzone/home/sliders/store', [SliderController::class, 'store'])->name('sliders.store');
    Route::get('matrixzone/home/sliders/show/{id}', [SliderController::class, 'show'])->name('sliders.show');
    Route::put('matrixzone/home/sliders/update/{id}', [SliderController::class, 'update'])->name('sliders.update');
    Route::delete('matrixzone/home/sliders/destroy/{id}', [SliderController::class, 'destroy'])->name('sliders.destroy');

    // photo_gallerys
    Route::get('matrixzone/home/photo_gallerys', [Photo_gallerysController::class, 'index'])->name('photo_gallerys.index');
    Route::get('matrixzone/home/photo_gallerys/create', [Photo_gallerysController::class, 'create'])->name('photo_gallerys.create');
    Route::post('matrixzone/home/photo_gallerys/store', [Photo_gallerysController::class, 'store'])->name('photo_gallerys.store');
    Route::get('matrixzone/home/photo_gallerys/show/{id}', [Photo_gallerysController::class, 'show'])->name('photo_gallerys.show');
    Route::put('matrixzone/home/photo_gallerys/update/{id}', [Photo_gallerysController::class, 'update'])->name('photo_gallerys.update');
    Route::delete('matrixzone/home/photo_gallerys/destroy/{id}', [Photo_gallerysController::class, 'destroy'])->name('photo_gallerys.destroy');

    // opinions
    Route::get('matrixzone/home/opinions', [OpinionsController::class, 'index'])->name('opinions.index');
    Route::get('matrixzone/home/opinions/create', [OpinionsController::class, 'create'])->name('opinions.create');
    Route::post('matrixzone/home/opinions/store', [OpinionsController::class, 'store'])->name('opinions.store');
    Route::get('matrixzone/home/opinions/show/{id}', [OpinionsController::class, 'show'])->name('opinions.show');
    Route::post('matrixzone/home/opinions/update/{id}', [OpinionsController::class, 'update'])->name('opinions.update');
    Route::delete('matrixzone/home/opinions/destroy/{id}', [OpinionsController::class, 'destroy'])->name('opinions.destroy');


    // manual statistics
    Route::get('matrixzone/home/manual_statistics', [Manual_statisticsController::class, 'index'])->name('manual_statistics.index');
    Route::get('matrixzone/home/manual_statistics/create', [Manual_statisticsController::class, 'create'])->name('manual_statistics.create');
    Route::post('matrixzone/home/manual_statistics/store', [Manual_statisticsController::class, 'store'])->name('manual_statistics.store');
    Route::get('matrixzone/home/manual_statistics/show/{id}', [Manual_statisticsController::class, 'show'])->name('manual_statistics.show');
    Route::post('matrixzone/home/manual_statistics/update/{id}', [Manual_statisticsController::class, 'update'])->name('manual_statistics.update');
    Route::delete('matrixzone/home/manual_statistics/destroy/{id}', [Manual_statisticsController::class, 'destroy'])->name('manual_statistics.destroy');

    // news_tickers
    Route::get('matrixzone/home/news_tickers', [News_tickerController::class, 'index'])->name('news_tickers.index');
    Route::get('matrixzone/home/news_tickers/create', [News_tickerController::class, 'create'])->name('news_tickers.create');
    Route::post('matrixzone/home/news_tickers/store', [News_tickerController::class, 'store'])->name('news_tickers.store');
    Route::get('matrixzone/home/news_tickers/show/{id}', [News_tickerController::class, 'show'])->name('news_tickers.show');
    Route::post('matrixzone/home/news_tickers/update/{id}', [News_tickerController::class, 'update'])->name('news_tickers.update');
    Route::delete('matrixzone/home/news_tickers/destroy/{id}', [News_tickerController::class, 'destroy'])->name('news_tickers.destroy');

    // Action steps
    Route::get('matrixzone/home/action_steps', [Action_stepsController::class, 'index'])->name('action_steps.index');
    Route::get('matrixzone/home/action_steps/show/{id}', [Action_stepsController::class, 'show'])->name('action_steps.show');
    Route::post('matrixzone/home/action_steps/update/{id}', [Action_stepsController::class, 'update'])->name('action_steps.update');

});


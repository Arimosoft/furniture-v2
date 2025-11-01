<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Article;
use App\Models\Countrie;
use App\Models\Manual_statistic;
use App\Models\News_ticker;
use App\Models\Opinion;
use App\Models\Photo_gallery;
use App\Models\Service;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalAdmins = Admin::count(); // عدد المشرفين
        $totalUsers  = User::count();  // عدد المستخدمين
        $totalCountries = Countrie::count(); // عدد الدول
        $totalservices = Service::count();
        $totalblogs = Article::count();
        $totalslider = Slider::count();
        $totalGphoto = Photo_gallery::count();
        $totalopinions = Opinion::count();
        $totalmanuals = Manual_statistic::count();
        $totalnews_tickers = News_ticker::count();

        return view('admin.home.home', compact('totalAdmins', 'totalUsers', 'totalCountries','totalservices','totalblogs','totalslider','totalGphoto','totalopinions','totalmanuals','totalnews_tickers'));
    }
}

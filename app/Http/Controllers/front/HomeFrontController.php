<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Action_step;
use App\Models\Manual_statistic;
use App\Models\News_ticker;
use App\Models\Opinion;
use App\Models\Photo_gallery;
use App\Models\Service;
use App\Models\Slider;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Notifications\Action;

class HomeFrontController extends Controller
{
    public function home()
    {
        $data = DB::table('settings')->first();
        $slider = Slider::all();
        $about = About::first();
        $services = Service::all();
        $manual_statistics = Manual_statistic::all();
        $news_tickers = News_ticker::all();
        $action_steps1 = Action_step::find(1);
        $action_steps2 = Action_step::find(2);
        $action_steps3 = Action_step::find(3);
        $action_steps4 = Action_step::find(4);
        $opinions = Opinion::all();
        return view('front.home.index', compact(
            'data',
            'slider',
            'about',
            'services',
            'manual_statistics',
            'news_tickers',
            'action_steps1',
            'action_steps2',
            'action_steps3',
            'action_steps4',
            'opinions'
        ));
    }
}

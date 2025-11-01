<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Slider;
use Illuminate\Http\Request;

class AboutFrontController extends Controller
{
    public function index(){
        $about = About::first();
        $slider = Slider::inRandomOrder()->take(1)->get();
        return view('front.about.index',compact('about','slider'));
    }
}

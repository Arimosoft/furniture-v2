<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Photo_gallery;
use App\Models\Slider;
use Illuminate\Http\Request;

class photo_gallerysFrontController extends Controller
{
    public function index()
    {
        $photos = Photo_gallery::all();
        $slider = Slider::inRandomOrder()->take(1)->get();
        return view('front.photo_gallerys.index', compact('photos', 'slider'));
    }
}

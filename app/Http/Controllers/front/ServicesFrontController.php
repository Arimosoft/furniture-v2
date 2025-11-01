<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Slider;
use Illuminate\Http\Request;

class ServicesFrontController extends Controller
{
    public function index()
    {
        $services = Service::all();
        $slider = Slider::inRandomOrder()->take(1)->get();
        return view('front.services.index', compact('services', 'slider'));
    }

    public function show($id, $link_title)
    {
        $service = Service::where('id', $id)
            ->where('link_title', $link_title)
            ->firstOrFail();
        $slider = Slider::inRandomOrder()->take(1)->get();
        return view('front.services.edit', compact('service', 'slider'));
    }
}

<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Slider;
use Illuminate\Http\Request;

class contectsFrontController extends Controller
{
    public function index()
    {
        $contacts = Contact::first();
        $slider = Slider::inRandomOrder()->take(1)->get();
        return view('front.contacts.index', compact('contacts', 'slider'));
    }
}

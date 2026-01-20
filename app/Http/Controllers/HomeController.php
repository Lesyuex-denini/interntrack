<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index()
   {
    $title = "InternTrack System";
    $description = "A simple intern management system built with laravel.";

    return view('home', [
        'title' => $title ,
        'description' => $description
    ]);
   }

   public function about()
   {
    return view('about', [
        'title' => 'About InterTrack' ,
        'description' => 'InternTracks helps manage intern activities and daily logs.'
    ]);
   }
}

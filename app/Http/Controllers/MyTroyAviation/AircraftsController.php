<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AircraftsController extends Controller
{
    
    public function aircraftIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Products/Aircrafts/Index', [


        ]);
    }
}

<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CommercialFlightController extends Controller
{
    //

    public function cargoSite(Request $request)
    {
        
        return Inertia::render('Site/Cargo', [


        ]);
    }

    public function commercialSite(Request $request)
    {
        return Inertia::render('Site/Commercial', [
            
        ]);
    }

    public function comercialIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Products/Commercials/Index', [


        ]);
    }
}

<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProductsController extends Controller
{
    public function productIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Products/List', [


        ]);
    }

    public function privateJetIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Products/PrivateJet/Index', [


        ]);
    }

    public function cargoIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Products/Cargo/Index', [


        ]);
    }

    public function dronesIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Products/Drones/Index', [


        ]);
    }

    

    

    

}

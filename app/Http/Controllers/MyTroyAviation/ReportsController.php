<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;


class ReportsController extends Controller
{
    

    public function reportIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/Reports/Index', [


        ]);
    }

}

<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SocialMediaController extends Controller
{
    
    public function newsIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/SocialMedia/News/Index', [


        ]);
    }

    public function eventIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/SocialMedia/Events/Index', [


        ]);
    }

    public function publicationIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/SocialMedia/Publications/Index', [


        ]);
    }


    public function faqsIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/SocialMedia/Faqs/Index', [


        ]);
    }

    

    

    

}

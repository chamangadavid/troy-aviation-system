<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\MyTroyAviation\TeamMember;
use Inertia\Inertia;

class AboutUsController extends Controller
{
    public function aboutIndex(Request $request)
    {
        
        return Inertia::render('MyTroy-Aviation/About/Index', [


        ]);
    }

    public function aboutSite(Request $request)
    {
        
        return Inertia::render('Site/About', [


        ]);
    }

    //  public function teamSite(Request $request)
    // {
        
    //     return Inertia::render('Site/Team', [


    //     ]);
    // }



    
    /*
    |--------------------------------------------------------------------------
    | PUBLIC TEAM PAGE
    |--------------------------------------------------------------------------
    */

    public function teamSite()
    {
        $teamMembers = TeamMember::query()
            ->active()
            ->ordered()
            ->get();

        return Inertia::render('Site/Team', [
            'teamMembers' => $teamMembers,
        ]);
    }

}

<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TroyAviationUsersController extends Controller
{
    
/**
     * All Users
     */
    public function index()
    {
        return Inertia::render('MyTroy-Aviation/Users/Index');
    }

    /**
     * Create User
     */
    public function create()
    {
        return Inertia::render('MyTroy-Aviation/Users/Create');
    }

    /**
     * Roles & Permissions
     */
    public function roles()
    {
        return Inertia::render('MyTroy-Aviation/Users/Roles');
    }
}

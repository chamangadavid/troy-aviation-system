<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class DashboardController extends Controller
{
    

    // public function fashionDashboard()
    // {
    //     return Inertia::render('MyFashions/Dashboard');
    // }


public function index()
{
    $user = auth()->user();

    $cart = $user->cart()
        ->with('items.product')
        ->first();

    $orders = $user->orders()
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'total' => $order->total,
                'items_count' => $order->items()->count(),
                'created_at' => $order->created_at->format('d M Y'),
            ];
        });

    $payments = $user->payments()
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($payment) {
            return [
                'id' => $payment->id,
                'reference' => $payment->reference,
                'amount' => $payment->amount,
                'payment_method' => $payment->payment_method,
                'status' => $payment->status,
            ];
        });

    return Inertia::render('UserDashboard', [



    ]);
}



public function dashboard(Request $request)
{
    $user = $request->user();

    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */

    $roles = method_exists($user, 'getRoleNames')
        ? $user->getRoleNames()->values()->toArray()
        : [];


    /*
    |--------------------------------------------------------------------------
    | PERMISSIONS
    |--------------------------------------------------------------------------
    */

    $permissions = method_exists($user, 'getAllPermissions')
        ? $user->getAllPermissions()
            ->pluck('name')
            ->values()
            ->toArray()
        : [];


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD TYPE
    |--------------------------------------------------------------------------
    */

    $isUser = in_array(
        'Users',
        $roles,
        true
    );

    $isSuperAdmin = in_array(
        'Super Admin',
        $roles,
        true
    );

    $isAdminOrStaff =
        $isSuperAdmin ||
        in_array('manage access control', $permissions, true) ||
        in_array('manage staff access control', $permissions, true);


    /*
    |--------------------------------------------------------------------------
    | RETURN DASHBOARD
    |--------------------------------------------------------------------------
    */

    return Inertia::render('Dashboard', [

        'auth' => [
            'user' => $user,
            'roles' => $roles,
            'permissions' => $permissions,

        ],

        'dashboard_type' =>
            $isUser
                ? 'user'
                : ($isAdminOrStaff ? 'admin' : 'none'),

    ]);
}




}

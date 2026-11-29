<?php

namespace App\Http\Middleware;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        
        return [
            ...parent::share($request),

            'auth' => [
                'user' => $request->user()
                    ? [
                        ...$request->user()->toArray(),
                        'roles' => $request->user()->getRoleNames(),
                    ]
                    : null,

                'permissions' => $request->user()
                    ? $request->user()->getAllPermissions()->pluck('name')
                    : [],
            ],


        ];
    }

    // public function share(Request $request): array
    // {
        

    //     return [
    //         ...parent::share($request),
    //         'auth' => [
    //             //'user' => $request->user(),
    //             'user' => $request->user() ? [
    //             ...$request->user()->toArray(),
    //             'roles' => $request->user()->getRoleNames() // Add this line
    //             ] : null,
                
    //             'permissions' => $request->user()
    //             ? $request->user()->getAllPermissions()->pluck('name')
    //             : [],
    //         ],
    //     ];
    // }
}

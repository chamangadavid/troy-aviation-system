<?php


use App\Http\Controllers\Audit\AuditLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\Staff\StaffsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyTroyAviation\AboutUsController;
use App\Http\Controllers\MyTroyAviation\ContactController;
use App\Http\Controllers\MyTroyAviation\DocumentsController;
use App\Http\Controllers\MyTroyAviation\ProductsController;
use App\Http\Controllers\MyTroyAviation\SocialMediaController;
use App\Http\Controllers\MyTroyAviation\GalleryController;
use App\Http\Controllers\MyTroyAviation\ReportsController;
use App\Http\Controllers\MyTroyAviation\SettingController;
use App\Http\Controllers\MyTroyAviation\TroyAviationUsersController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

    /*
    |--------------------------------------------------------------------------
    | Public Routes
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
        ]);
    })->name('welcome');


    //Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Site Pages Public pages
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | PUBLIC DOCUMENT REPOSITORY API
    |--------------------------------------------------------------------------
    */

    Route::get('/api/public/documents/folders', [DocumentsController::class, 'publicFolders'])->name('public.documents.folders');
    Route::get('/api/public/gallery', [GalleryController::class, 'publicGallery'])->name('public.gallery');
    
    Route::get('/api/public-welcome/gallery', [GalleryController::class, 'publicWelcomeGallery'])->name('public-welcome.gallery');

    Route::get('/api/public/documents/folders/{id}', [DocumentsController::class, 'publicFolderDocuments'])->name('public.documents.folder');
    Route::get('/api/public/documents/download/{id}', [DocumentsController::class, 'downloadPublicDocument'])->name('public.documents.download');


    /*
    |--------------------------------------------------------------------------
    | PUBLIC CONTACT FORM
    |--------------------------------------------------------------------------
    */

    Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');


    Route::get('/contact-us', function () {
        return Inertia::render('Site/Contact');
    })->name('contactDetails');

    Route::get('/documents', function () {
        return Inertia::render('Site/Documents');
    })->name('documentDetails');

    Route::get('/gallery', function () {
        return Inertia::render('Site/Gallery');
    })->name('galleryDetails');

    Route::get('/news', function () {
        return Inertia::render('Site/News');
    })->name('newsDetails');

    Route::get('/events', function () {
        return Inertia::render('Site/Events');
    })->name('eventDetails');

    Route::get('/about-us', function () {
        return Inertia::render('Site/About');
    })->name('aboutDetails');

    Route::get('/faqs', function () {
        return Inertia::render('Site/Faqs');
    })->name('faqDetails');

    Route::get('/pubications', function () {
        return Inertia::render('Site/Publications');
    })->name('publicationDetails');


    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */


    Route::middleware('auth')->group(function () {

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/roles-permissions', fn () => Inertia::render('RolesPermissions'))->name('roles.permissions');
        Route::get('/roles', [RolePermissionController::class, 'roles']);
        Route::post('/roles', [RolePermissionController::class, 'storeRole']);
        Route::get('/users', [RolePermissionController::class, 'users']);
        Route::put('/roles/{id}', [RolePermissionController::class, 'update']);
        Route::delete('/roles/{id}', [RolePermissionController::class, 'destroy']);
        Route::post('/roles/bulk-delete', [RolePermissionController::class, 'bulkDestroy']);
        Route::get('/permissions', [RolePermissionController::class, 'permissions']);
        Route::post('/permissions', [RolePermissionController::class, 'storePermission']);
        Route::get('/rolesAndPermission', [RolePermissionController::class, 'rolesAndPermission'])->name('admin.rolesAndPermission');
        Route::get('/staff-roles', [StaffsController::class, 'staffRoles'])->name('staff.index');
        Route::post('/add-users', [StaffsController::class, 'store']);
        Route::get('/get-staff-roles', [RolePermissionController::class, 'staffRoles']);
        

        /*
        |--------------------------------------------------------------------------
        | ABOUT US
        |--------------------------------------------------------------------------
        */

        Route::prefix('troy-aviation')->group(function () {
            
            /*
            |--------------------------------------------------------------------------
            | ABOUT US
            |--------------------------------------------------------------------------
            */

            Route::get('/about', [AboutUsController::class, 'aboutIndex'])->name('troy-aviation.about.index');


            /*
            |--------------------------------------------------------------------------
            | PRODUCTS
            |--------------------------------------------------------------------------
            */

            Route::get('/products', [ProductsController::class, 'productIndex'])->name('troy-aviation.products.product-index');
            Route::get('/private-jet', [ProductsController::class, 'privateJetIndex'])->name('troy-aviation.products.private-index');
            Route::get('/cargo', [ProductsController::class, 'cargoIndex'])->name('troy-aviation.products.cargo-index');
            Route::get('/drones', [ProductsController::class, 'dronesIndex'])->name('troy-aviation.products.drone-index');


            /*
            |--------------------------------------------------------------------------
            | SOCIAL MEDIA
            |--------------------------------------------------------------------------
            */

            Route::get('/lastest-news', [SocialMediaController::class, 'newsIndex'])->name('troy-aviation.media.news-index');
            Route::get('/latest-events', [SocialMediaController::class, 'eventIndex'])->name('troy-aviation.media.event-index');
            Route::get('/latest-publications', [SocialMediaController::class, 'publicationIndex'])->name('troy-aviation.media.publication-index');
            Route::get('/latest-faqs', [SocialMediaController::class, 'faqsIndex'])->name('troy-aviation.media.faqs-index');



            
            /*
            |--------------------------------------------------------------------------
            | GALLERY
            |--------------------------------------------------------------------------
            */

           // Route::get('/all-gallery', [GalleryController::class, 'galleryIndex'])->name('troy-aviation.gallery.index');
           
/*
|--------------------------------------------------------------------------
| GALLERY MANAGEMENT
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| GALLERY MANAGEMENT
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| GALLERY MANAGEMENT
|--------------------------------------------------------------------------
*/

Route::get('/all-gallery', [
    GalleryController::class,
    'galleryIndex'
])->name('troy-aviation.gallery.index');

Route::get('/gallery/{id}', [
    GalleryController::class,
    'viewCollection'
])->name('troy-aviation.gallery.view');

Route::post('/gallery/collections', [
    GalleryController::class,
    'storeCollection'
])->name('troy-aviation.gallery.collections.store');

Route::delete('/gallery/collections/{id}', [
    GalleryController::class,
    'deleteCollection'
])->name('troy-aviation.gallery.collections.delete');

// EDIT GALLERY
Route::get('/gallery/{id}/edit', [
    GalleryController::class,
    'editCollection'
])->name('troy.gallery.edit');

// UPDATE GALLERY COLLECTION
Route::put('/gallery/collections/{id}', [
    GalleryController::class,
    'updateCollection'
])->name('troy.gallery.update');

// UPLOAD ADDITIONAL PHOTOGRAPHS
Route::post('/gallery/collections/{id}/images', [
    GalleryController::class,
    'uploadImages'
])->name('troy-aviation.gallery.images.upload');

// DELETE PHOTOGRAPH
Route::delete('/gallery/images/{id}', [
    GalleryController::class,
    'deleteImage'
])->name('troy-aviation.gallery.images.delete');



// Route::get('/all-gallery', [
//     GalleryController::class,
//     'galleryIndex'
// ])->name('troy-aviation.gallery.index');

// Route::get('/gallery/{id}', [
//     GalleryController::class,
//     'viewCollection'
// ])->name('troy-aviation.gallery.view');


// Route::post('/gallery/collections', [
//     GalleryController::class,
//     'storeCollection'
// ])->name('troy-aviation.gallery.collections.store');

// Route::delete('/gallery/collections/{id}', [
//     GalleryController::class,
//     'deleteCollection'
// ])->name('troy-aviation.gallery.collections.delete');

// Route::post('/gallery/collections/{id}/images', [
//     GalleryController::class,
//     'uploadImages'
// ])->name('troy-aviation.gallery.images.upload');


// // GALLERY EDIT
// Route::get(
//     '/gallery/{id}/edit',
//     [GalleryController::class, 'editCollection']
// )->name('troy.gallery.edit');

// // UPDATE GALLERY COLLECTION
// Route::put(
//     '/gallery/collections/{id}',
//     [GalleryController::class, 'updateCollection']
// )->name('troy.gallery.update');

// Route::delete('/gallery/images/{id}', [
//     GalleryController::class,
//     'deleteImage'
// ])->name('troy-aviation.gallery.images.delete');




            /*
            |--------------------------------------------------------------------------
            | DOCUMENT REPOSITORY
            |--------------------------------------------------------------------------
            */

            // Main document repository
            Route::get('/all-documents', [DocumentsController::class, 'documentIndex'])->name('troy-aviation.documents.index');
            Route::post('/documents/folders', [DocumentsController::class, 'storeFolder'])->name('troy-aviation.documents.folders.store');
            Route::put('/documents/folders/{id}', [DocumentsController::class, 'renameFolder'])->name('troy-aviation.documents.folders.rename');
            Route::delete('/documents/folders/{id}', [DocumentsController::class, 'deleteFolder'])->name('troy-aviation.documents.folders.delete');
            Route::get('/documents/folders/{id}', [DocumentsController::class, 'openFolder'])->name('troy-aviation.documents.folders.open');
            Route::post('/documents/folders/{folderId}/upload', [DocumentsController::class, 'uploadDocument'])->name('troy-aviation.documents.upload');
            Route::get('/documents/download/{id}', [DocumentsController::class, 'downloadDocument'])->name('troy-aviation.documents.download');
            Route::delete('/documents/{id}', [DocumentsController::class, 'deleteDocument'])->name('troy-aviation.documents.delete');

            /*
            |--------------------------------------------------------------------------
            | CONTACT MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/all-contacts', [ContactController::class, 'contactIndex'])->name('troy-aviation.contact.index');
            Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('troy-aviation.contact.show');
            Route::post('/contacts/{id}/reply', [ContactController::class, 'reply'])->name('troy-aviation.contact.reply');
            Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('troy-aviation.contact.destroy');



            /*
            |--------------------------------------------------------------------------
            | REPORTS
            |--------------------------------------------------------------------------
            */

            Route::get('/all-reports', [ReportsController::class, 'reportIndex'])->name('troy-aviation.report.index');
           
            
            /*
            |--------------------------------------------------------------------------
            | USERS
            |--------------------------------------------------------------------------
            */

            Route::get('/users', [TroyAviationUsersController::class, 'index'])->name('troy-aviation.users.index');
            Route::get('/users/create', [TroyAviationUsersController::class, 'create'])->name('troy-aviation.users.create');
            Route::get('/users/roles', [TroyAviationUsersController::class, 'roles'])->name('troy-aviation.users.roles');
            Route::post('/users/assign-role', [RolePermissionController::class, 'assignRole']);

            /*
            |--------------------------------------------------------------------------
            | SETTINGS
            |--------------------------------------------------------------------------
            */

            Route::get('/settings', [SettingController::class, 'settingsIndex'])->name('troy-aviation.settings.index');
           


        });



    });







require __DIR__ . '/auth.php';

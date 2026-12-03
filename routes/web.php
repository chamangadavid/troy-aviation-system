<?php


use App\Http\Controllers\Audit\AuditLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\Staff\StaffsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyTroyAviation\AboutUsController;
use App\Http\Controllers\MyTroyAviation\AircraftsController;
use App\Http\Controllers\MyTroyAviation\BookingsController;
use App\Http\Controllers\MyTroyAviation\CommercialFlightController;
use App\Http\Controllers\MyTroyAviation\ContactController;
use App\Http\Controllers\MyTroyAviation\DocumentsController;
use App\Http\Controllers\MyTroyAviation\ProductsController;
use App\Http\Controllers\MyTroyAviation\SocialMediaController;
use App\Http\Controllers\MyTroyAviation\GalleryController;
use App\Http\Controllers\MyTroyAviation\ReportsController;
use App\Http\Controllers\MyTroyAviation\SettingController;
use App\Http\Controllers\MyTroyAviation\TroyAviationUsersController;
use App\Http\Controllers\MyTroyAviation\FlightScheduleController;
use App\Http\Controllers\MyTroyAviation\AircraftDocumentsController;
use App\Http\Controllers\MyTroyAviation\NewsArticlesController;
use App\Http\Controllers\MyTroyAviation\EventsController;
use App\Http\Controllers\MyTroyAviation\FaqController;
use App\Http\Controllers\MyTroyAviation\PartnersController;
use App\Http\Controllers\MyTroyAviation\TeamController;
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
    | PUBLIC  API
    |--------------------------------------------------------------------------
    */
    /*
|--------------------------------------------------------------------------
| PUBLIC TEAM PAGE
|--------------------------------------------------------------------------
*/

Route::get('/public/team', [
    TeamController::class,
    'publicTeamPage'
])->name('site.team');


    //Route::get('/our-team', [AboutUsController::class, 'teamSite'])->name('site.team');
    Route::get('/our-team', [AboutUsController::class, 'teamSite'])->name('site.team');
    Route::get('/about-us', [AboutUsController::class, 'aboutSite'])->name('site.about');
    Route::get('/commercial-services', [CommercialFlightController::class, 'commercialSite'])->name('site.commercial');
    Route::get('/cargo-services', [CommercialFlightController::class, 'cargoSite'])->name('site.cargo');
    Route::get('/api/public/documents/folders', [DocumentsController::class, 'publicFolders'])->name('public.documents.folders');
    Route::get('/api/public/gallery', [GalleryController::class, 'publicGallery'])->name('public.gallery');
    Route::get('/api/public-welcome/gallery', [GalleryController::class, 'publicWelcomeGallery'])->name('public-welcome.gallery');
    Route::get('/api/flight-schedules', [FlightScheduleController::class, 'publicSchedules'])->name('api.flight-schedules.index');
    Route::get('/all-bookings', [BookingsController::class, 'bookingsSite'])->name('troy-aviation.public-bookings');
    Route::get('/all-charter', [BookingsController::class, 'charterSite'])->name('troy-aviation.charter.site');
    Route::post('/bookings', [BookingsController::class, 'store'])->name('troy-aviation.bookings.store');
    Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');
    Route::post('/charter-requests', [BookingsController::class,  'storeCharter'])->name('troy-aviation.charter.store');
    Route::get('/flight-schedules', [FlightScheduleController::class, 'schedulesSite'])->name('site.schedules');
    Route::get('/api/public/news', [NewsArticlesController::class, 'publicNewsIndex'])->name('public.news.index');
    Route::get('/api/public/partners', [PartnersController::class, 'publicPartnersIndex'])->name('public.partners.index');

    /*
    |--------------------------------------------------------------------------
    | PUBLIC EVENTS API
    |--------------------------------------------------------------------------
    */

    Route::get('/api/public/faqs', [FaqController::class, 'publicFaqs'])->name('public.faqs');
    Route::get('/api/public/events', [EventsController::class, 'publicEventsIndex'])->name('public.events.index');
    Route::get('/events/{slug}', [EventsController::class, 'publicEventDetails'])->name('events.show');
    Route::get('/news/{slug}', [NewsArticlesController::class, 'showNewsBySlug'])->name('public.news.show');
    Route::get('/api/public/documents/folders/{id}', [DocumentsController::class, 'publicFolderDocuments'])->name('public.documents.folder');
    Route::get('/api/public/documents/download/{id}', [DocumentsController::class, 'downloadPublicDocument'])->name('public.documents.download');

 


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

    Route::get('/all-events', function () {
        return Inertia::render('Site/Events');
    })->name('eventDetails');


    Route::get('/faqs', function () {
        return Inertia::render('Site/Faqs');
    })->name('faqDetails');


    Route::get('/booking', function () {
        return Inertia::render('Site/Booking');
    })->name('site.booking');


   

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
            | TEAM
            |--------------------------------------------------------------------------
            */

           // Route::get('/team', [TeamController::class, 'teamIndex'])->name('team.index');



/*
|--------------------------------------------------------------------------
| TEAM MANAGEMENT
|--------------------------------------------------------------------------
*/

Route::get('/team', [TeamController::class, 'teamIndex'])
    ->name('troy-aviation.team.index');

Route::post('/team', [TeamController::class, 'storeTeam'])
    ->name('troy-aviation.team.store');

Route::get('/team/{id}', [TeamController::class, 'showTeam'])
    ->name('troy-aviation.team.show');

Route::get('/team/{id}/edit', [TeamController::class, 'editTeam'])
    ->name('troy-aviation.team.edit');

Route::post('/team/{id}', [TeamController::class, 'updateTeam'])
    ->name('troy-aviation.team.update');

Route::delete('/team/{id}', [TeamController::class, 'deleteTeam'])
    ->name('troy-aviation.team.destroy');

Route::patch('/team/{id}/status', [TeamController::class, 'toggleTeamStatus'])
    ->name('troy-aviation.team.status');





            /*
            |--------------------------------------------------------------------------
            | ABOUT US
            |--------------------------------------------------------------------------
            */
            Route::get('/about', [AboutUsController::class, 'aboutIndex'])->name('troy-aviation.about.index');




            Route::get('/latest-publications', [SocialMediaController::class, 'publicationIndex'])->name('troy-aviation.media.publication-index');



            /*
            |--------------------------------------------------------------------------
            | PARTNERS MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/partners', [PartnersController::class, 'partnersIndex'])->name('troy-aviation.partners.index');
            Route::get('/partners/data', [PartnersController::class, 'getPartners']);
            Route::post('/partners', [PartnersController::class, 'storePartner'])->name('troy-aviation.partners.store');
            Route::get('/partners/{id}', [PartnersController::class, 'showPartner'])->name('troy-aviation.partners.show');
            Route::get('/partners/{id}/edit', [PartnersController::class, 'editPartner'])->name('troy-aviation.partners.edit');
            Route::put('/partners/{id}', [PartnersController::class, 'updatePartner'])->name('troy-aviation.partners.update');
            Route::delete('/partners/{id}', [PartnersController::class, 'deletePartner'])->name('troy-aviation.partners.destroy');
            Route::patch('/partners/{id}/status', [PartnersController::class, 'togglePartnerStatus'])->name('troy-aviation.partners.status');


            /*
            |--------------------------------------------------------------------------
            | FAQ MANAGEMENT
            |--------------------------------------------------------------------------
            */
            Route::get('/latest-faqs', [FaqController::class, 'faqsIndex'])->name('media.faqs-index');
            Route::post('/faqs', [FaqController::class, 'store'])->name('media.faqs-store');
            Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('media.faqs-update');
            Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('media.faqs-destroy');

           
            /*
            |--------------------------------------------------------------------------
            | EVENT MANAGEMENT
            |--------------------------------------------------------------------------
            */
            Route::get('/latest-events', [EventsController::class, 'eventIndex'])->name('media.event-index');
            Route::get('/events', [EventsController::class, 'eventIndex'])->name('media.events-index');
            Route::post('/events', [EventsController::class, 'storeEvent'])->name('media.events.store');
            Route::get('/events/{id}', [EventsController::class, 'showEvent'])->name('media.events.show');
            Route::get('/events/{id}/edit', [EventsController::class, 'editEvent'])->name('media.events.edit');
            Route::put('/events/{id}', [EventsController::class, 'updateEvent'])->name('media.events.update');
            Route::delete('/events/{id}', [EventsController::class, 'deleteEvent'])->name('media.events.destroy');
            Route::patch('/events/{id}/status', [EventsController::class, 'toggleEventStatus'])->name('media.events.status');
                        
        
            /*
            |--------------------------------------------------------------------------
            | NEWS MANAGEMENT
            |--------------------------------------------------------------------------
            */


            Route::get('/latest-news', [NewsArticlesController::class, 'newsIndex'])->name('media.news-index');
            Route::post('/news', [NewsArticlesController::class, 'storeNews'])->name('media.news.store');
            Route::get('/news/{id}/details', [NewsArticlesController::class, 'showNews'])->name('media.news.show');
            Route::get('/news/{id}/edit', [NewsArticlesController::class, 'editNews'])->name('media.news.edit');
            Route::put('/news/{id}', [NewsArticlesController::class, 'updateNews'])->name('media.news.update');
            Route::delete('/news/{id}', [NewsArticlesController::class, 'deleteNews'])->name('media.news.destroy');
            Route::patch('/news/{id}/status', [NewsArticlesController::class, 'toggleNewsStatus'])->name('media.news.status');


      
           
            /*
            |--------------------------------------------------------------------------
            | TROY AVIATION - FLEET MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/aircraft', [AircraftsController::class, 'aircraftIndex'])->name('aircraft.index');
            Route::post('/aircraft', [AircraftsController::class,  'store'])->name('aircraft.store');
            Route::get('/aircraft/{aircraft}', [AircraftsController::class, 'show'])->name('aircraft.show');
            Route::put('/aircraft/{aircraft}', [AircraftsController::class, 'update'])->name('aircraft.update');
            Route::delete('/aircraft/{aircraft}', [AircraftsController::class, 'destroy' ])->name('aircraft.destroy');


            /*
            |--------------------------------------------------------------------------
            | AIRCRAFT DOCUMENT MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/aircraft/{aircraft}/documents', [AircraftDocumentsController::class, 'index'])->name('aircraft.documents.index');
            Route::post('/aircraft/{aircraft}/documents', [AircraftDocumentsController::class, 'store'])->name('aircraft.documents.store');
            Route::get('/aircraft/{aircraft}/documents/{document}/view', [AircraftDocumentsController::class, 'view'])->name('aircraft.documents.view');
            Route::get('/aircraft/{aircraft}/documents/{document}/download', [AircraftDocumentsController::class, 'download'])->name('aircraft.documents.download');
            Route::delete('/aircraft/{aircraft}/documents/{document}', [AircraftDocumentsController::class, 'destroy'])->name('aircraft.documents.destroy');


            /*
            |--------------------------------------------------------------------------
            | BOOKINGS
            |--------------------------------------------------------------------------
            */

            Route::get('/bookings', [BookingsController::class, 'bookingsIndex'])->name('troy-aviation.bookings.bookings-index');
            Route::get('/bookings/export/excel', [BookingsController::class, 'exportExcel'])->name('troy-aviation.bookings.export.excel');
            Route::get('/bookings/export/pdf', [BookingsController::class, 'exportPdf'])->name('troy-aviation.bookings.export.pdf');
            Route::get('/bookings/{booking}', [BookingsController::class, 'show'])->name('troy-aviation.bookings.show');
            Route::put('/bookings/{booking}/status', [BookingsController::class, 'updateStatus'])->name('troy-aviation.bookings.status');
            Route::post('/bookings/{booking}/quotation', [BookingsController::class, 'issueQuotation' ])->name('troy-aviation.bookings.quotation');
            Route::delete('/bookings/{booking}', [BookingsController::class, 'destroy'])->name('troy-aviation.bookings.destroy');

            /*
            |--------------------------------------------------------------------------
            | FLIGHT SCHEDULE MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/schedule', [FlightScheduleController::class, 'index'])->name('troy-aviation.products.schedule-index');
            Route::get('/schedules/data', [FlightScheduleController::class, 'data'])->name('troy-aviation.schedules.data');
            Route::post('/schedules', [FlightScheduleController::class, 'store'])->name('troy-aviation.schedules.store');
            Route::get('/schedules/export/excel', [FlightScheduleController::class, 'exportExcel'])->name('troy-aviation.schedules.export.excel');
            Route::get('/schedules/export/pdf', [FlightScheduleController::class, 'exportPdf'])->name('troy-aviation.schedules.export.pdf');
            Route::get('/schedules/{schedule}', [FlightScheduleController::class, 'show'])->name('troy-aviation.schedules.show');
            Route::put('/schedules/{schedule}', [FlightScheduleController::class, 'update'])->name('troy-aviation.schedules.update');
            Route::put('/schedules/{schedule}/status', [FlightScheduleController::class, 'updateStatus'])->name('troy-aviation.schedules.status');
            Route::delete('/schedules/{schedule}', [FlightScheduleController::class, 'destroy'])->name('troy-aviation.schedules.destroy');

            /*
            |--------------------------------------------------------------------------
            | CHARTER MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/charters', [BookingsController::class, 'charterIndex'])->name('troy-aviation.products.charter-index');
            Route::get('/charters/data', [BookingsController::class, 'charterData'])->name('troy-aviation.charters.data');
            Route::get('/charters/{charter}', [BookingsController::class, 'showCharter'])->name('troy-aviation.charters.show');
            Route::put('/charters/{charter}/status', [BookingsController::class, 'updateCharterStatus'])->name('troy-aviation.charters.status');
            Route::post('/charters/{charter}/quotation', [BookingsController::class, 'issueCharterQuotation'])->name('troy-aviation.charters.quotation');
            Route::delete('/charters/{charter}', [BookingsController::class, 'deleteCharter'])->name('troy-aviation.charters.delete');

  
            /*
            |--------------------------------------------------------------------------
            | GALLERY MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::get('/all-gallery', [GalleryController::class, 'galleryIndex'])->name('troy-aviation.gallery.index');
            Route::get('/gallery/{id}', [GalleryController::class, 'viewCollection'])->name('troy-aviation.gallery.view');
            Route::post('/gallery/collections', [GalleryController::class, 'storeCollection'])->name('troy-aviation.gallery.collections.store');
            Route::delete('/gallery/collections/{id}', [GalleryController::class, 'deleteCollection'])->name('troy-aviation.gallery.collections.delete');
            Route::get('/gallery/{id}/edit', [GalleryController::class, 'editCollection'])->name('troy.gallery.edit');
            Route::put('/gallery/collections/{id}', [GalleryController::class, 'updateCollection'])->name('troy.gallery.update');
            Route::post('/gallery/collections/{id}/images', [GalleryController::class, 'uploadImages'])->name('troy-aviation.gallery.images.upload');
            Route::delete('/gallery/images/{id}', [GalleryController::class, 'deleteImage'])->name('troy-aviation.gallery.images.delete');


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

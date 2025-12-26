<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\MatchGameController;
use App\Http\Controllers\LeagueController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostCategoryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\Admin\MatchVideoController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\SubscriptionManagementController;
use App\Http\Controllers\Admin\SeasonController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('deploy', function () {
Artisan::call('migrate:fresh');
    Artisan::call('db:seed');
        symlink("/home/u469574172/domains/afrisportpro.com/storage/app/public", "/home/u469574172/domains/afrisportpro.com/public_html/storage");
    return 'Deployment completed successfully!';
})->name('deploy');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/fixtures', [PageController::class, 'matches'])->name('fixtures');
Route::get('/players', [PageController::class, 'players'])->name('players');
Route::get('/players/{id}', [PageController::class, 'player'])->name('player');
Route::get('/about-us', [PageController::class, 'aboutUs'])->name('about-us');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/partners', [PageController::class, 'partners'])->name('partners');
Route::get('/teams', [PageController::class, 'teams'])->name('teams');
Route::get('/league', [PageController::class, 'leagues'])->name('leagues');
Route::get('/league/{slug}', [PageController::class, 'singleLeague'])->name('league');
Route::get('/teams/{slug}', [PageController::class, 'team'])->name('team');

Route::get('/blog', [PageController::class, 'news'])->name('news');
Route::get('/blog/{slug}', [PageController::class, 'singleNews'])->name('singlenews');


Route::get('/states', [StateController::class, 'listStates']);
Route::get('/states/{id}', [StateController::class, 'singleState']);

Route::get('/match-games', [MatchGameController::class, 'listMatchGames']);
Route::get('/match-games/{id}', [MatchGameController::class, 'singleMatchGame'])->name('match');

// AJAX endpoint for teams by league
Route::get('/web/teams-by-league/{leagueId}', [MatchGameController::class, 'getTeamsByLeague'])->name('api.getTeamsByLeague');

Route::get('/leagues/{id}', [LeagueController::class, 'singleLeague']);

Route::get('/verify', [CertificateController::class, 'verify'])->name('verify');


// Admin Login Routes
Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// User Dashboard Routes (Protected by auth middleware from Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminPageController::class, 'home'])->name('admin.dashboard');
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');
    Route::post('/settings/update-now', [\App\Http\Controllers\Admin\SettingsController::class, 'updateNow'])->name('admin.settings.updateNow');
    Route::get('/profile', [AdminPageController::class, 'profile'])->name('admin.profile');
    Route::get('/leagues', [AdminPageController::class, 'leagues'])->name('admin.leagues');
    Route::get('/matches', [AdminPageController::class, 'matches'])->name('admin.matches');
    Route::get('/teams', [AdminPageController::class, 'teams'])->name('admin.teams');
    Route::get('/players', [AdminPageController::class, 'players'])->name('admin.players');
    Route::get('/categories', [AdminPageController::class, 'categories'])->name('admin.categories');
    Route::get('/posts', [AdminPageController::class, 'posts'])->name('admin.posts');
    Route::get('/certificates', [AdminPageController::class, 'certificates'])->name('admin.certificates');
    Route::get('/states', [AdminPageController::class, 'states'])->name('admin.states');
    Route::get('/admins', [\App\Http\Controllers\AdminManagementController::class, 'index'])->name('admin.admins');

    // CRUD Routes for Players
    Route::get('/players/create', [PlayerController::class, 'create'])->name('admin.players.create');
    Route::post('/players', [PlayerController::class, 'store'])->name('admin.players.store');
    Route::get('/players/{player}', [PlayerController::class, 'show'])->name('admin.players.show');
    Route::get('/players/{player}/edit', [PlayerController::class, 'edit'])->name('admin.players.edit');
    Route::put('/players/{player}', [PlayerController::class, 'update'])->name('admin.players.update');
    Route::delete('/players/{player}', [PlayerController::class, 'destroy'])->name('admin.players.destroy');

    // CRUD Routes for Teams
    Route::get('/teams/create', [TeamController::class, 'create'])->name('admin.teams.create');
    Route::post('/teams', [TeamController::class, 'store'])->name('admin.teams.store');
    Route::get('/teams/{team}', [TeamController::class, 'show'])->name('admin.teams.show');
    Route::get('/teams/{team}/edit', [TeamController::class, 'edit'])->name('admin.teams.edit');
    Route::put('/teams/{team}', [TeamController::class, 'update'])->name('admin.teams.update');
    Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('admin.teams.destroy');

    // CRUD Routes for States
    Route::get('/states/create', [StateController::class, 'create'])->name('admin.states.create');
    Route::post('/states', [StateController::class, 'store'])->name('admin.states.store');
    Route::get('/states/{state}', [StateController::class, 'show'])->name('admin.states.show');
    Route::get('/states/{state}/edit', [StateController::class, 'edit'])->name('admin.states.edit');
    Route::put('/states/{state}', [StateController::class, 'update'])->name('admin.states.update');
    Route::delete('/states/{state}', [StateController::class, 'delete'])->name('admin.states.destroy');

    // CRUD Routes for MatchGames
    Route::get('/match-games/create', [MatchGameController::class, 'create'])->name('admin.match-games.create');
    Route::post('/match-games', [MatchGameController::class, 'store'])->name('admin.match-games.store');
    Route::get('/match-games/{match_game}', [MatchGameController::class, 'show'])->name('admin.match-games.show');
    Route::get('/match-games/{match_game}/edit', [MatchGameController::class, 'edit'])->name('admin.match-games.edit');
    Route::put('/match-games/{match_game}', [MatchGameController::class, 'update'])->name('admin.match-games.update');
    Route::delete('/match-games/{match_game}', [MatchGameController::class, 'destroy'])->name('admin.match-games.destroy');

    // CRUD Routes for Leagues
    Route::get('/leagues/create', [LeagueController::class, 'create'])->name('admin.leagues.create');
    Route::post('/leagues', [LeagueController::class, 'store'])->name('admin.leagues.store');
    Route::get('/leagues/{league}', [LeagueController::class, 'show'])->name('admin.leagues.show');
    Route::get('/leagues/{league}/edit', [LeagueController::class, 'edit'])->name('admin.leagues.edit');
    Route::put('/leagues/{league}', [LeagueController::class, 'update'])->name('admin.leagues.update');
    Route::delete('/leagues/{league}', [LeagueController::class, 'destroy'])->name('admin.leagues.destroy');

    // CRUD Routes for Posts
    Route::get('/posts/create', [PostController::class, 'create'])->name('admin.posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('admin.posts.store');
    Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/posts/{id}', [PostController::class, 'update'])->name('admin.posts.update');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('admin.posts.destroy');

    // CRUD Routes for Post Categories
    Route::get('/post-categories/create', [PostCategoryController::class, 'create'])->name('admin.post-categories.create');
    Route::post('/post-categories', [PostCategoryController::class, 'store'])->name('admin.post-categories.store');
    Route::get('/post-categories/{post_category}/edit', [PostCategoryController::class, 'edit'])->name('admin.post-categories.edit');
    Route::put('/post-categories/{post_category}', [PostCategoryController::class, 'update'])->name('admin.post-categories.update');
    Route::delete('/post-categories/{post_category}', [PostCategoryController::class, 'destroy'])->name('admin.post-categories.destroy');

    // Certificate Routes
    Route::post('/certificates', [CertificateController::class, 'store'])->name('admin.certificates.store');
    Route::get('/certificates/{id}/download', [CertificateController::class, 'download'])->name('admin.certificates.download');

    Route::put('/profile/update-info', [AdminUserController::class, 'updateInfo'])->name('admin.profile.update-info');
    Route::post('/profile/update-picture', [AdminUserController::class, 'updatePicture'])->name('admin.profile.update-picture');
    Route::put('/profile/change-password', [AdminUserController::class, 'changePassword'])->name('admin.profile.change-password');

    // Admin Partner CRUD
    Route::get('/partners', [\App\Http\Controllers\Admin\PartnerController::class, 'index'])->name('admin.partners.index');
    Route::get('/partners/create', [\App\Http\Controllers\Admin\PartnerController::class, 'create'])->name('admin.partners.create');
    Route::post('/partners', [\App\Http\Controllers\Admin\PartnerController::class, 'store'])->name('admin.partners.store');
    Route::get('/partners/{partner}/edit', [\App\Http\Controllers\Admin\PartnerController::class, 'edit'])->name('admin.partners.edit');
    Route::put('/partners/{partner}', [\App\Http\Controllers\Admin\PartnerController::class, 'update'])->name('admin.partners.update');
    Route::delete('/partners/{partner}', [\App\Http\Controllers\Admin\PartnerController::class, 'destroy'])->name('admin.partners.destroy');

    // Match Game Events CRUD (for admin)
    Route::post('/match-games/{match}/events', [\App\Http\Controllers\MatchGameEventController::class, 'store'])->name('admin.match-game-events.store');
    Route::delete('/match-games/{match}/events/{event}', [\App\Http\Controllers\MatchGameEventController::class, 'destroy'])->name('admin.match-game-events.destroy');

    Route::get('/admins', [\App\Http\Controllers\AdminManagementController::class, 'index'])->name('admin.admins');
    Route::post('/admins', [\App\Http\Controllers\AdminManagementController::class, 'store'])->name('admin.admins.store');
    Route::delete('/admins/{id}', [\App\Http\Controllers\AdminManagementController::class, 'destroy'])->name('admin.admins.destroy');

    // Subscription Management Routes
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [SubscriptionManagementController::class, 'index'])->name('index');
        Route::get('/{subscription}', [SubscriptionManagementController::class, 'show'])->name('show');
        Route::post('/{subscription}/disable', [SubscriptionManagementController::class, 'disable'])->name('disable');
        Route::post('/{subscription}/extend', [SubscriptionManagementController::class, 'extend'])->name('extend');
        Route::post('/{subscription}/reactivate', [SubscriptionManagementController::class, 'reactivate'])->name('reactivate');
        Route::post('/bulk-action', [SubscriptionManagementController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/dashboard', [SubscriptionManagementController::class, 'dashboard'])->name('dashboard');
    });

    // Subscription Plans Management Routes
    Route::resource('subscription-plans', SubscriptionPlanController::class);
    Route::get('subscription-plans', [SubscriptionPlanController::class, 'index'])->name('admin.subscription-plans.index');
    Route::get('subscription-plans/create', [SubscriptionPlanController::class, 'create'])->name('admin.subscription-plans.create');
    Route::post('subscription-plans', [SubscriptionPlanController::class, 'store'])->name('admin.subscription-plans.store');
    Route::get('subscription-plans/{subscription_plan}', [SubscriptionPlanController::class, 'show'])->name('admin.subscription-plans.show');
    Route::get('subscription-plans/{subscription_plan}/edit', [SubscriptionPlanController::class, 'edit'])->name('admin.subscription-plans.edit');
    Route::put('subscription-plans/{subscription_plan}', [SubscriptionPlanController::class, 'update'])->name('admin.subscription-plans.update');
    Route::delete('subscription-plans/{subscription_plan}', [SubscriptionPlanController::class, 'destroy'])->name('admin.subscription-plans.destroy');

    // Match Videos Management Routes
    Route::resource('match-videos', MatchVideoController::class);
    Route::get('match-videos', [MatchVideoController::class, 'index'])->name('admin.match-videos.index');
    Route::get('match-videos/create', [MatchVideoController::class, 'create'])->name('admin.match-videos.create');
    Route::post('match-videos', [MatchVideoController::class, 'store'])->name('admin.match-videos.store');
    Route::get('match-videos/{match_video}', [MatchVideoController::class, 'show'])->name('admin.match-videos.show');
    Route::get('match-videos/{match_video}/edit', [MatchVideoController::class, 'edit'])->name('admin.match-videos.edit');
    Route::put('match-videos/{match_video}', [MatchVideoController::class, 'update'])->name('admin.match-videos.update');
    Route::delete('match-videos/{match_video}', [MatchVideoController::class, 'destroy'])->name('admin.match-videos.destroy');

    // Users Management Routes
    Route::prefix('users')->name('admin.users.')->group(function () {
        Route::get('/', [UsersController::class, 'index'])->name('index');
        Route::get('/{user}', [UsersController::class, 'show'])->name('show');
        Route::get('/{user}/billing', [UsersController::class, 'billing'])->name('billing');
        Route::get('/{user}/billing/edit', [UsersController::class, 'editBilling'])->name('editBilling');
        Route::put('/{user}/billing/update', [UsersController::class, 'updateBilling'])->name('updateBilling');
        Route::get('/{user}/subscription/create', [UsersController::class, 'createSubscription'])->name('createSubscription');
        Route::post('/{user}/subscription', [UsersController::class, 'storeSubscription'])->name('storeSubscription');
        Route::delete('/{user}/subscription/{subscription}', [UsersController::class, 'cancelSubscription'])->name('cancelSubscription');
    });

    // Seasons Management Routes
    Route::get('/seasons', [SeasonController::class, 'index'])->name('admin.seasons.index');
    Route::get('/seasons/create', [SeasonController::class, 'create'])->name('admin.seasons.create');
    Route::post('/seasons', [SeasonController::class, 'store'])->name('admin.seasons.store');
    Route::get('/seasons/{season}/edit', [SeasonController::class, 'edit'])->name('admin.seasons.edit');
    Route::put('/seasons/{season}', [SeasonController::class, 'update'])->name('admin.seasons.update');
    Route::delete('/seasons/{season}', [SeasonController::class, 'destroy'])->name('admin.seasons.destroy');
    Route::post('/seasons/{season}/set-current', [SeasonController::class, 'setCurrent'])->name('admin.seasons.set-current');

});

// Subscription Routes
Route::prefix('subscription')->name('subscription.')->group(function () {
    Route::get('/plans', [SubscriptionController::class, 'showPlans'])->name('plans');
    Route::get('/billing', [SubscriptionController::class, 'billing'])->middleware('auth')->name('billing');
    Route::get('/expired', [SubscriptionController::class, 'showExpired'])->middleware('auth')->name('expired');
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->middleware('auth')->name('subscribe');
    Route::get('/callback', [SubscriptionController::class, 'paymentCallback'])->middleware('auth')->name('callback');
    Route::post('/cancel', [SubscriptionController::class, 'cancel'])->middleware('auth')->name('cancel');
});

// User Billing Info Routes
Route::prefix('billing')->name('billing.')->middleware('auth')->group(function () {
    Route::get('/', [\App\Http\Controllers\BillingController::class, 'show'])->name('show');
    Route::get('/edit', [\App\Http\Controllers\BillingController::class, 'edit'])->name('edit');
    Route::put('/update', [\App\Http\Controllers\BillingController::class, 'update'])->name('update');
});

// Paystack Webhook - Rate limited to prevent DoS
Route::post('/webhook/paystack', [PaystackWebhookController::class, 'handle'])
    ->middleware('throttle:webhook')
    ->name('paystack.webhook');

Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [PageController::class, 'termsAndConditions'])->name('terms-and-conditions');

// Public partner show
Route::get('/partners/{id}', [\App\Http\Controllers\PageController::class, 'showPartner'])->name('partner.show');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');

// Redirect /admin to admin dashboard or login
Route::get('/admin', function () {
    if (auth()->check() && auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

// Route for viewing a single league's details
Route::get('/leagues/{id}', [PageController::class, 'league'])->name('single-league');


Route::get('/update-migrate', function () {
    Artisan::call('migrate');
    
    // Seed season to 2025 season and assign it to all matches and leagues
    $season = \App\Models\Season::create([
        'name' => '2024/2025',
        'year' => 2025,
        'start_date' => '2024-01-01',
        'end_date' => '2025-12-31',
        'is_active' => true,
    ]);
    
    // Update all matches to this season
    $season->matches()->update(['season_id' => $season->id]);
    // Update all leagues to this season
    $season->leagues()->update(['season_id' => $season->id]);

    //Generate a plan
    $plan = \App\Models\SubscriptionPlan::create([
        'name' => 'Premium',
        'description' => 'Premium plan',
        'price' => 10000,
        'billing_interval' => 1,
        'paystack_plan_code' => 'PLN_premium',
        'is_active' => true,
    ]);



    return "Migrated successfully! Season created and assigned to all matches and leagues.";
});

//Link route Auth Files
require __DIR__.'/auth.php';
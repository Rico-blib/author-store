<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Front\BookController as FrontBookController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Front\TestimonialController as FrontTestimonialController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DashboardController;




Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [FrontBookController::class, 'index'])->name('books.index');
Route::get('/books/{slug}', [FrontBookController::class, 'show'])->name('books.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');
Route::get('/unsubscribe/{token}', [SubscriberController::class, 'unsubscribe'])->name('unsubscribe');

Route::get('/testimonials', [FrontTestimonialController::class, 'index'])->name('testimonials.index');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1') // up to 5 submissions per minute
    ->name('contact.submit');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{book}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{book}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/{book}/increment', [CartController::class, 'increment'])->name('cart.increment');
Route::post('/cart/{book}/decrement', [CartController::class, 'decrement'])->name('cart.decrement');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/download/{book}', [\App\Http\Controllers\BookDownloadController::class, 'download'])
        ->name('books.download');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| These routes are only for users with the is_admin flag set to true.
| Non-admins will see a 403 error.
|
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('users', AdminUserController::class);
        Route::resource('orders', AdminOrderController::class)
            ->only(['index', 'show', 'update', 'destroy']);
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('authors', AuthorController::class);
        Route::resource('books', BookController::class);
        Route::resource('posts', PostController::class); // 👈 NEW
        Route::get('newsletters/create', [NewsletterController::class, 'create'])->name('newsletters.create');
        Route::post('newsletters/send', [NewsletterController::class, 'send'])->name('newsletters.send');
        Route::resource('testimonials', TestimonialController::class);
        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
    });

require __DIR__ . '/auth.php';

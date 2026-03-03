<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserBorrowingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AuthorController as AdminAuthorController;
use App\Http\Controllers\Admin\PublisherController as AdminPublisherController;
use App\Http\Controllers\Admin\ShelfController as AdminShelfController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Student\StudentBookController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Middleware\CheckAuthMiddleware;
use App\Http\Middleware\CheckIsAdminRoleMiddleware;
use App\Models\Borrowing;

// ====================
// Public Routes
// ====================
Route::get('', [HomeController::class, 'index'])->name('user.home');
Route::get('/home', [HomeController::class, 'index'])->name('user.home');

// Auth routes
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'index')->name('auth.register');
    Route::post('/register', 'action')->name('auth.registerAction');
});

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('auth.login')->middleware('guest');
    Route::post('/login', 'action')->name('auth.loginAction');
    Route::post('/logout', 'logout')->name('auth.logout');
});

// ====================
// Admin Routes
// ====================
Route::middleware([CheckAuthMiddleware::class, CheckIsAdminRoleMiddleware::class])
    ->prefix('/admin')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Author
        Route::get('/author', [AdminAuthorController::class, 'index'])->name('admin.author');
        Route::post('/author/store', [AdminAuthorController::class, 'store'])->name('admin.author.store');
        Route::patch('/author/update/{author_id}', [AdminAuthorController::class, 'update'])->name('admin.author.update');
        Route::delete('/author/delete/{author_id}', [AdminAuthorController::class, 'destroy'])->name('admin.author.delete');

        // Publisher
        Route::get('/publisher', [AdminPublisherController::class, 'index'])->name('admin.publisher');
        Route::post('/publisher/store', [AdminPublisherController::class, 'store'])->name('admin.publisher.store');
        Route::patch('/publisher/update/{publisher_id}', [AdminPublisherController::class, 'update'])->name('admin.publisher.update');
        Route::delete('/publisher/delete/{publisher_id}', [AdminPublisherController::class, 'destroy'])->name('admin.publisher.delete');

        // Shelf
        Route::get('/shelf', [AdminShelfController::class, 'index'])->name('admin.shelf');
        Route::post('/shelf/store', [AdminShelfController::class, 'store'])->name('admin.shelf.store');
        Route::patch('/shelf/update/{shelf_id}', [AdminShelfController::class, 'update'])->name('admin.shelf.update');
        Route::delete('/shelf/delete/{shelf_id}', [AdminShelfController::class, 'destroy'])->name('admin.shelf.delete');

        // Category
        Route::get('/category', [AdminCategoryController::class, 'index'])->name('admin.category');
        Route::post('/category/store', [AdminCategoryController::class, 'store'])->name('admin.category.store');
        Route::patch('/category/update/{category_id}', [AdminCategoryController::class, 'update'])->name('admin.category.update');
        Route::delete('/category/delete/{category_id}', [AdminCategoryController::class, 'destroy'])->name('admin.category.delete');

        // Book (pakai resource biar CRUD lengkap)
        Route::resource('/book', AdminBookController::class);

        // Borrowings (admin lihat semua peminjaman)
        Route::get('/borrowings', function () {
            $borrowings = Borrowing::with(['user', 'details.book'])->get();
            return view('pages.admin.borrowing', compact('borrowings'));
        })->name('admin.borrowings');

        Route::put('/borrowings/{borrowing}', [BorrowingController::class, 'update'])
            ->name('admin.borrowings.update');

    });

// ====================
// Student Routes
// ====================
Route::middleware([CheckAuthMiddleware::class])->group(function () {
    // Book list & borrow
    Route::get('/student/book', [StudentBookController::class, 'index'])->name('books');
    Route::post('/student/book/{book}', [BorrowingController::class, 'borrowBook'])->name('borrow.book');

    // Borrowing history
    Route::get('/student/borrowing', [UserBorrowingController::class, 'index'])->name('user.borrowings');
    Route::post('/student/{borrowing}/return', [UserBorrowingController::class, 'markReturned'])->name('user.borrowings.return');

    // Profile (student & umum)
    Route::get('/profile/edit/{id}', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/update-profile-image', [ProfileController::class, 'updateProfileImage'])
        ->name('profile.updateProfileImage');
});
Route::controller(ProfileController::class)->group(function () {
    Route::get('/settings', 'index')->name('admin.settings');
    Route::patch('/settings/update-profile-image', 'updateProfileImage')->name('admin.settings.updateProfileImage');
});



  Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/{id}/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/update-profile-image', [ProfileController::class ,'updateProfileImage'])->name('admin.settings.updateProfileImage');

    Route::get('/profile/{id}/student', [UserProfileController::class, 'edit'])->name('profile.student');
Route::patch('/profile/{id}/studentupdate', [UserProfileController::class, 'update'])->name('student.profile.update');
Route::patch('/profile/student-profile-image', [UserProfileController::class, 'updateProfileImage'])->name('student.setting.updateProfileImage');
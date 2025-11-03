<?php

use App\Http\Controllers\acticontroller;
use App\Http\Controllers\blogscontroller;
use App\Http\Controllers\bookcontroller;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\distinationcontroller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\tourcontroller;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';



// Blogs Route

route::get('/blog', [blogscontroller::class, 'index'])->name('blog');
route::get('/blogscreate', [blogscontroller::class, 'view'])->name('blogscreate');
route::post('/blogscreate', [blogscontroller::class, 'edit'])->name('blogs.sumit');
route::post('/blogsupdate{id}', [blogscontroller::class, 'update'])->name('blogs.update');
route::delete('/blogsdel{id}', [blogscontroller::class, 'delete'])->name('blogsdel');
route::get('/blogsedit{id}', [blogscontroller::class, 'edits'])->name('blogsedit');


// tour Route

route::get('/tours', [tourcontroller::class, 'index'])->name('tours');
route::get('/tourcreate', [tourcontroller::class, 'view'])->name('tourcreate');
route::post('/tourcreate', [tourcontroller::class, 'edit'])->name('tour.sumit');
route::post('/tourupdate{id}', [tourcontroller::class, 'update'])->name('tour.update');
route::delete('/tourdel{id}', [tourcontroller::class, 'delete'])->name('tourdel');
route::get('/touredit{id}', [tourcontroller::class, 'edits'])->name('touredit');

//bbok

route::post('/book.sumit', [bookcontroller::class,'edit'])->name('book.sumit');
route::post('/book/update{id}', [bookcontroller::class,'update'])->name('book.update');
route::get('/booking/edit{id}',[bookcontroller::class,'edits'])->name('bookedit');
route::get('/booking',[bookcontroller::class,'index'])->name('booking');
route::get('/bookcreate',[bookcontroller::class,'view'])->name('bookcreate');

// Contact Routes

route::get('/contact', [ContactController::class, 'index'])->name('contact');
route::get('/contactcreate', [ContactController::class, 'cre'])->name('contactcreate');
route::post('/contactsumit', [ContactController::class, 'sumit'])->name('contact.sumit');
route::post('/contactupdate{id}', [contactcontroller::class, 'update'])->name('contact.update');
route::delete('/contactdel{id}', [contactcontroller::class, 'delete'])->name('contactdel');
route::get('/contactedit{id}', [contactcontroller::class, 'edits'])->name('contactedit');


// Service Routes

Route::post('/services.sumit', [ServiceController::class, 'sumit'])->name('service.sumit');
Route::post('/services/update{id}', [ServiceController::class, 'update'])->name('service.update');
Route::get('/services',[servicecontroller::class,'index'])->name('services');
Route::get('/servicecreate',[servicecontroller::class,'view'])->name('servicecreate');
route::get('/serviceedit{id}',[servicecontroller::class,'edit'])->name('serviceedit');
route::delete('/servicedel{id}', [servicecontroller::class, 'delete'])->name('servicedel');



// act

route::post('/act.sumit',[acticontroller::class,'sumit'])->name('act.sumit');
route::post('/act/update{id}',[acticontroller::class,'update'])->name('act.update');
route::get('/act',[acticontroller::class,'index'])->name('act');
route::get('/actcreate',[acticontroller::class,'view'])->name('actcreate');
route::get('/actedit{id}',[acticontroller::class,'edit'])->name('act.edit');
route::delete('/actdel{id}', [acticontroller::class, 'delete'])->name('actdel');


// Desti 
route::get('/desti', [distinationcontroller::class, 'index'])->name('admin.destination');
route::get('/destinationcreate', [distinationcontroller::class, 'view'])->name('destination.create');
route::post('/destination.update{id}', [distinationcontroller::class, 'update'])->name('destination.update');
route::post('/destination.sumit', [distinationcontroller::class, 'sumit'])->name('destination.sumit');
route::delete('/destinationdel{id}', [distinationcontroller::class, 'del'])->name('destination.del');
route::get('/destinationedit{id}', [distinationcontroller::class, 'edit'])->name('destination.edit');
route::get('/details{id}', [WelcomeController::class, 'detail'])->name('detail');


// Public Routes

route::get('/', [WelcomeController::class, 'welcome'])->name('/');
route::get('/destination', [WelcomeController::class, 'dest'])->name('desti');
route::get('/book', [WelcomeController::class, 'book'])->name('book');
route::get('/activities', [WelcomeController::class, 'exp'])->name('activities');
route::get('/tour', [WelcomeController::class, 'tour'])->name('tour');
route::get('/service', [WelcomeController::class, 'service'])->name('service');
route::get('/blogs', [WelcomeController::class, 'blogs'])->name('blogs');
route::get('/blogdes{id}', [WelcomeController::class, 'blogs1'])->name('blog1');

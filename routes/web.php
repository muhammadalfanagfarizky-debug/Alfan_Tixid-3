<?php
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PromoController;


route::get('/', [MovieController::class, 'home'])->name('home');
route::get('/movies/active', [MovieController::class, 'homeMovies'])->name('home.movies.active');
Route::get('/schedules/{movie_id}', [Moviecontroller::class, 'movieSchedule'])->name('schedules.detail');
Route::middleware('isUser')->group(function() {
    Route::get('/schedules/{scheduleId}/hours/{hourId}/ticket', [TicketController::class, 'showSeats'])->name('schedules.show.seats');
    Route::prefix('/tickets')->name('tickets.')->group(function(){
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticketId}/order', [TicketController::class, 'ticketOrderPage'])->name('order');
        //pembuat barcode pembayaran
        Route::post('/barcode', [TicketController::class, 'createBarcode'])->name('barcode');
        //halaman yang menampilkan barcide pembayaran
        Route::get('/{ticketId}/payment', [TicketController::class, 'ticketPaymentPage'])->name('payment.page');
        Route::patch('/{ticketId}/payment/update', [TicketController::class, 'updateStatusTicket'])->name('payment.update');
        Route::get('/{ticketId}/show', [TicketController::class, 'show'])->name('show');
        Route::get('/{ticketId}/export/pdf', [TicketController::class, 'exportpdf'])->name('export.pdf');
        Route::get('/list', [TicketController::class, 'index'])->name('index');

    });
});
Route::get('cinemas/list', [CinemaController::class, 'cinemaList'])->name('cinemas.list');
Route::get('cinemas/{cinema_id}/schedules', [CinemaController::class, 'cinemaSchedules'])->name('cinemas.schedules');


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');
// httpmethod
// 1. get : menampilkan halaman
// 2. post : menambahkan data baru
// 3. patch/put : mangubah data
// 4. delete : menghapus data
Route::post('/signup', [UserController::class, 'register'])->name('signup.register');
Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

//halaman harus admin
//middleware() : memanggil middleware yng akan di gunakan
//group() : mengelompakan
route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function(){
    Route::get('/tickets/chart', [TicketController::class, 'dataChart'])->name('tickets.chart');


    //admin dasboard disimpan di grup middeware agar dpt menggunakan middleware tsb
    Route::get('/dashboard', function(){
    return view('admin.dashboard');
})->name('dashboard');
  //data film
  route::prefix('/cinemas')->name('cinemas.')->group(function() {

    Route::get('/datatables', [CinemaController::class, 'datatables'])->name('datatables');
    //ambil banyak data : index
    route::get('/', [CinemaController::class, 'index'])->name('index');
    //resource creat (function)
    route::get('/create', [CinemaController::class, 'create'])->name('creat');
    route::post('/store', [CinemaController::class, 'store'])->name('store');

    Route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');
     route::get('/export', [CinemaController::class, 'exportExcel'])->name('export');
     Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
     Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
    Route::delete('/delete-permanent/{id}', [CinemaController::class, 'deletePermanent'])->name('delete_permanent');
  });


   // data user
    Route::prefix('/users')->name('users.')->group(function(){
         Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('delete');
        route::get('/export', [UserController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });

    route::prefix('/movies')->name('movies.')->group(function(){
      Route::get('/chart', [MovieController::class, 'chart'])->name('chart');
     Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');
     Route::get('/', [MovieController::class, 'index'])->name('index');
     Route::get('/create', [MovieController::class, 'create'])->name('create');
     Route::post('/store', [MovieController::class, 'store'])->name('store');
     Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
     Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
     Route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('delete');
     Route::put('/nonaktif/{id}', [MovieController::class, 'nonaktif'])->name('nonaktif');
    route::get('/export', [MovieController::class, 'exportExcel'])->name('export');
     Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
     Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
    Route::delete('/delete-permanent/{id}', [MovieController::class, 'deletePermanent'])->name('delete_permanent');

    });
});

// beranda




route::prefix('/staff')->name('staff.')->group(function() {
    route::get('/dashboard', function() {
        return view('staff.dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'isStaff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');
    Route::get('promos', [PromoController::class, 'index'])->name('promos.index');
    Route::get('promos/create', [PromoController::class, 'create'])->name('promos.create');
    Route::post('promos', [PromoController::class, 'store'])->name('promos.store');
    Route::get('promos/{promo}/edit', [PromoController::class, 'edit'])->name('promos.edit');
    Route::put('promos/{promo}', [PromoController::class, 'update'])->name('promos.update');
    Route::delete('promos/{promo}', [PromoController::class, 'destroy'])->name('promos.destroy');
    route::get('promos/export', [PromoController::class, 'exportExcel'])->name('promos.export');
    Route::get('promos/trash', [PromoController::class, 'trash'])->name('promos.trash');
    Route::patch('promos/restore/{id}', [PromoController::class, 'restore'])->name('promos.restore');
    Route::delete('promos/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('promos.delete_permanent');

});

route::prefix('/staff')->name('staff.')->group(function() {
    //Promo

    //Jadwal tayang
    Route::prefix('/Schedules')->name('schedules.')->group(function() {
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('store', [ScheduleController::class, 'store'])
        ->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
         Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
         Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
        route::get('/export', [ScheduleController::class, 'exportExcel'])->name('export');

    });
});




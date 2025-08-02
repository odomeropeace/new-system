<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SalesAnalysisController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();
Route::get('db_import', [HomeController::class, 'import']);

Route::group(['middleware' => 'web'], function () {
    Route::get('logout', [LoginController::class, 'logout']);
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/home', [HomeController::class, 'index']);
    Route::get('/about', [HomeController::class, 'about']);
    Route::get('/faq', [HomeController::class, 'faqs']);
    Route::get('/terms-condition', [HomeController::class, 'termsCondition']);
    Route::get('/our-menu', [HomeController::class, 'ourMenu']);
    Route::get('/contact-us', [HomeController::class, 'contact']);
    Route::post('contact/save', [HomeController::class, 'contactSave']);
    //Route::get('{slug}', [HomeController::class, 'pagesView']);

    //// Email Testing
    Route::get('/testmail', [HomeController::class, 'testMail']);
    Route::get('localization/{locale}', [LocalizationController::class, 'index']);

    Route::get('/admin', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('home');

    Route::post('newsletter/store', [NewsletterController::class, 'store']);
    Route::post('sales/online_order', [OrderController::class, 'completeSale']);
});

Route::group(['middleware' => 'auth'], function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('products', ProductController::class);
    Route::get('products/adjust/{id}', [ProductController::class, 'adjustForm']);
    Route::post('products/adjust/{id}', [ProductController::class, 'adjustQuantity']);
   
    Route::resource('users', UserController::class);
    Route::post('product/upload_photo', [ProductController::class, 'uploadPhoto']);
    Route::post('product/upload_photo_crop', [ProductController::class, 'updatePhotoCrop']);
    Route::post('category/upload_photo_crop', [CategoryController::class, 'updatePhotoCrop']);
    Route::post('product/addToArchive', [ProductController::class, 'addToArchive']);

    Route::resource('sales', SaleController::class, ['only' => ['create', 'store']]);
    Route::get('sales/receipt/{id}', [SaleController::class, 'receipt']);
    Route::post('sales/complete_sale', [SaleController::class, 'completeSale']);
    Route::get('sales/', [SaleController::class, 'index']);
    Route::get('sales/cancel/{id}', [SaleController::class, 'cancel']);
    
    Route::get('sales/findcustomer', [CustomerController::class, 'findcustomer']);
    Route::post('sales/store_customer', [CustomerController::class, 'storeCustomer']);

    Route::post('sale/hold_order', [SaleController::class, 'holdOrder']);
    Route::post('sale/hold_orders', [SaleController::class, 'holdOrders']);
    Route::post('sale/view_hold_order', [SaleController::class, 'viewHoldOrder']);
    Route::post('sale/hold_order_remove', [SaleController::class, 'removeHoldOrder']);

    // Route::group(['prefix' => 'inventories'], function () {
    //     Route::resource('receivings', ReceivingController::class, ['except' => ['edit', 'update', 'destroy']]);
    //     Route::resource('adjustments', AdjustmentController::class, ['except' => ['edit', 'update', 'destroy']]);
    //     Route::get('trackings', [TrackingController::class, 'index']);
    // });
   
    Route::get('reports/sales_by_products', [ReportController::class, 'SalesByProduct']);
    Route::get('reports/sales-analysis', [SalesAnalysisController::class, 'index']);
    Route::get('reports/graphs', [ReportController::class, 'Graphs']);
    Route::get('reports/expenses', [ReportController::class, 'expenses']);
    Route::get('reports/staff_sold', [ReportController::class, 'staffSold']);
    Route::get('reports/staff_log', [ReportController::class, 'staffLogs']);
    Route::get('reports/staff_log/{id}', [ReportController::class, 'staffLogs']);
    Route::get('reports/{type}', [ReportController::class, 'index']);
    Route::get('reports/{type}/{id}', [ReportController::class, 'show']);

    /// Pages Controller 
    Route::get('/pages', [PageController::class, 'index']);
    Route::post('/pages/save', [PageController::class, 'save']);
    Route::get('/pages/add', [PageController::class, 'add']);
    Route::get('/pages/delete/{id}', [PageController::class, 'delete']);
    Route::get('/pages/edit/{id}', [PageController::class, 'edit']);
    
    //// Slider 
    Route::get("/sliders", [SliderController::class, 'index']);
    Route::post("slider/save", [SliderController::class, 'save']);
    Route::post("slider/get", [SliderController::class, 'get']);
    Route::post("slider/delete", [SliderController::class, 'delete']);
    
    //// Expenses
    Route::get("/expenses", [ExpenseController::class, 'index']);
    Route::post("expenses/save", [ExpenseController::class, 'store']);
    Route::post("expenses/get", [ExpenseController::class, 'get']);
    Route::post("expenses/delete", [ExpenseController::class, 'delete']);
    
    //// Tables 
    Route::get("/tables", [TableController::class, 'index']);
    Route::post("tables/save", [TableController::class, 'store']);
    Route::post("tables/get", [TableController::class, 'get']);
    Route::post("tables/delete", [TableController::class, 'delete']);
    
    // Editor 
    Route::get('editor/html', [EditorController::class, 'siteHtml']);
    Route::post('html/save', [EditorController::class, 'saveHtml']);
        
    /// Orders 
    Route::get("online-orders", [OrderController::class, 'index']);
    Route::get("orders", [OrderController::class, 'orders']);
    Route::post("orders/save", [OrderController::class, 'ChangeStatus']);
    
    Route::get('/roles', [RoleController::class, 'index']);
    //Route::get('/roles', ['middleware' => ['permission:view_roles'], 'uses' => [RoleController::class, 'index']]);
    Route::get("/roles/edit/{id}", [RoleController::class, 'edit']);
    Route::post("/roles/update", [RoleController::class, 'update']);
    
    //// Emails for Reports 
    Route::get("email/staff_sold", [EmailController::class, 'index']);
    Route::get("email/daily_sales", [EmailController::class, 'DailySales']);
    
    Route::group(['prefix' => 'settings'], function () {
        Route::get('homepage', [SettingController::class, 'homePage']);
        Route::post('homepage', [SettingController::class, 'homePageUpdate']);
        Route::get('profile', [ProfileController::class, 'edit']);
        Route::post('profile', [ProfileController::class, 'update']);
        Route::get('general', [SettingController::class, 'edit']);
        Route::post('general', [SettingController::class, 'update']);
        Route::post('update_password', [ProfileController::class, 'updatePassword']);
        Route::get('menu_management', [SettingController::class, 'MenuManagement']);
        Route::post('/menu/save', [SettingController::class, 'saveList']);
        Route::post('/menu/save_removed', [SettingController::class, 'saveRemoved']);
    
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
    });
});
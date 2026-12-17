<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PageAuthController;
use App\Http\Controllers\LogInOutController;
use App\Http\Controllers\OrderAndReturnController;

// Route::middleware(['auth.web', 'check.permission'])->group(function () {

    Route::get('/admin', [IndexController::class, 'IndexFunction'])->name('admin.dashboard');

    Route::prefix('admin/users')->name('admin.users')->group(function () {
        Route::get('/', [UserController::class, 'getUsers']);
        Route::post('/create', [UserController::class, 'addUser'])->name('.create');
        Route::post('/edit/{user_secret_id}', [UserController::class, 'updateUser'])->name('.edit');
        Route::post('/delete/{user_secret_id}', [UserController::class, 'deleteUser'])->name('.delete');
        Route::post('/bulk-delete', [UserController::class, 'bulkDeleteUsers'])->name('.bulkDelete');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/permissions', [PermissionController::class, 'PermissionsGetData'])->name('permissions');

        Route::post('/perms/add', [PermissionController::class, 'addPerm'])->name('perms.added');
        Route::post('/perms/edited/{perm_secret_id}', [PermissionController::class, 'updatePerm'])->name('perms.edited');
        Route::post('/perms/delete/{perm_secret_id}', [PermissionController::class, 'deletePerm'])->name('perms.delete');
        Route::post('/perms/bulk-delete', [PermissionController::class, 'bulkDeletePerms'])->name('perms.bulkDelete');

        Route::post('/groups/bulk-detach-permissions', [PermissionController::class, 'bulkDetachPermissions'])->name('groups.bulkDetachPermissions');
        Route::post('/groups/adding', [PermissionController::class, 'addGroup'])->name('groups.adding');
        Route::post('/groups/editing/{group_secret_id}', [PermissionController::class, 'updateGroup'])->name('groups.editing');
        Route::post('/groups/deleting/{group_secret_id}', [PermissionController::class, 'deleteGroup'])->name('groups.delete');
        Route::post('/groups/bulk-delete', [PermissionController::class, 'bulkDeleteGroups'])->name('groups.bulkDelete');

        Route::post('/groups/assign-bulk-permissions', [PermissionController::class, 'assignBulkPermissions'])->name('groups.assignBulkPermissions');
        Route::post('/groups/detach-permission', [PermissionController::class, 'detachPermissionFromGroup'])->name('groups.detachPermission');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/products', [ProductController::class, 'getManagementPage'])->name('products');
        Route::post('/products/create', [ProductController::class, 'addProduct'])->name('products.creating');
        Route::post('/products/editing/{product_secret_id}', [ProductController::class, 'editProduct'])->name('products.editing');
        Route::post('/products/delete/{product_secret_id}', [ProductController::class, 'deleteProduct'])->name('products.delete');
        Route::post('/products/bulk-delete', [ProductController::class, 'bulkDelete'])->name('products.bulkDelete');
    });

    Route::prefix('admin/sliders')->name('admin.sliders')->group(function () {
        Route::get('/', [SliderController::class, 'getDataSliders']);
        Route::view('/create', 'adminlte.pages.sliders-add')->name('.create');
        Route::post('/created', [SliderController::class, 'AddSlider'])->name('.created');
        Route::get('/edit/{slider_secret_id}', [SliderController::class, 'getDataSlidersForEdit'])->name('.edit');
        Route::post('/editing/{slider_secret_id}', [SliderController::class, 'EditSlider'])->name('.editing');
        Route::get('/delete/{slider_secret_id}', [SliderController::class, 'DeleteSlider'])->name('.delete');
        Route::post('/bulk-delete', [SliderController::class, 'BulkDeleteSliders'])->name('.bulkDelete');
    });

    Route::prefix('admin/auth-pages')->name('admin.page.auth')->group(function () {
        Route::get('/', [PageAuthController::class, 'pagePermData']);
        Route::post('/edited/{page_secret_id}', [PageAuthController::class, 'updatePageAuth'])->name('.edited');
        Route::get('/get-all', [PageAuthController::class, 'getRouteNames'])->name('.get-all');
    });

    Route::get('/admin/orders', [OrderAndReturnController::class, 'getOrderDataPanel'])->name('admin.orders');
    Route::post('admin/orders/update', [OrderAndReturnController::class, 'updateStatus'])->name('admin.order.update-status');
    Route::get('/admin/order-details/{order_secret_id}', [OrderAndReturnController::class, 'getDataOrderDetailPanel'])->name('admin.order.details');
    Route::get('/admin/return-details/{return_secret_id}', [OrderAndReturnController::class, 'getDataReturnDetailPanel'])->name('admin.return.details');
    Route::post('/admin/return/accept', [OrderAndReturnController::class, 'AcceptReturn'])->name('admin.return.accept');
    Route::post('/admin/return/reject', [OrderAndReturnController::class, 'RejectReturn'])->name('admin.return.reject');

// });

Route::get('/admin/login', [LogInOutController::class, 'getLoginData'])->name('login');
Route::post('/admin/logged', [LogInOutController::class, 'LoginFunction'])->name('admin.logged');
Route::post('/admin/logout', [LogInOutController::class, 'LogoutFunction'])->name('admin.logout');

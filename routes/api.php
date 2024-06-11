<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\DownloadCategoryController;
use App\Http\Controllers\Api\EnquiryController;
use App\Http\Controllers\Api\FrontEndController;
use App\Http\Controllers\Api\GoodToKnowController;
use App\Http\Controllers\Api\InterestController;
use App\Http\Controllers\Api\PositionController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RequiredController;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', fn (Request $request) => $request->user());

// get Type

Route::get('/types', [FrontEndController::class, 'getTypes']);

//category and sub categories get

Route::get('/main-categories', [FrontEndController::class, 'getMaincategories']);
Route::get('/sub-categories', [FrontEndController::class, 'getSubCategories']);

Route::get('/category-by-slug', [FrontEndController::class, 'getCategoryBySlug']);

Route::get('/page', [\App\Http\Controllers\Api\PageController::class, 'getPage']);

//product list

Route::get('products_by_category_id', [ProductController::class, 'productsByCategoryId']);

Route::get('product/{id}', [ProductController::class, 'detail']);
Route::post('product',[ProductController::class,'productSearch']);

Route::get('nav-list', [FrontEndController::class, 'getNavlist']);

//good to know list

Route::get('/enquiries-categories', [FrontEndController::class, 'getEnquirieCategory']);

Route::apiResource('good-to-knows', GoodToKnowController::class)->only(['index', 'show']);
Route::apiResource('contacts', ContactController::class)->only(['index']);
Route::apiResource('interests', InterestController::class)->only(['index']);
Route::apiResource('requireds', RequiredController::class)->only(['index']);
Route::apiResource('positions', PositionController::class)->only(['index']);
Route::apiResource('enquiries', EnquiryController::class)->only(['store']);
Route::post('download-categories', [DownloadCategoryController::class, 'index']);
Route::get('download-categories/{downloadCategory}', [DownloadCategoryController::class, 'show']);
// Route::post('download-brochures', [DownloadCategoryController::class, 'index']);
//  ->only(['index']);

Route::get('site-meta',function(){
    $siteSetting = SiteSetting::first();

    if ($siteSetting) {
        // Remove unwanted keys and merge privacy_policy_en and privacy_policy_mm into privacy_policy
        $siteSettingData = $siteSetting->toArray();
        $privacyPolicy = [
            'privacy_policy_en' => $siteSettingData['privacy_policy_en'],
            'privacy_policy_mm' => $siteSettingData['privacy_policy_mm'],
        ];
        unset($siteSettingData['created_at'], $siteSettingData['updated_at'], $siteSettingData['id'], $siteSettingData['privacy_policy_en'], $siteSettingData['privacy_policy_mm']);
        $siteSettingData['privacy_policy'] = $privacyPolicy;

        return response()->json([$siteSettingData]);
    } else {
        return response()->json([], 404); // SiteSetting not found
    }

});

Route::fallback(fn () => 'Hm, why did you land here somehow?');

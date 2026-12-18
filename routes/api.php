<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', 'App\Http\Controllers\LoginController@store');

// CONTROL VENDOR EQ
Route::middleware('auth:sanctum')->get('/fetch/plan_delivery', 'App\Http\Controllers\MasterController@fetchPlanDelivery');
Route::middleware('auth:sanctum')->get('/fetch/data_qa', 'App\Http\Controllers\MasterController@fetchDataQA');
Route::middleware('auth:sanctum')->get('/fetch/pass_candidate', 'App\Http\Controllers\MasterController@getPassCandidate');
Route::middleware('auth:sanctum')->post('/update/sync', 'App\Http\Controllers\MasterController@updateTableSync');
Route::middleware('auth:sanctum')->get('/generate_stock_policy', 'App\Http\Controllers\MasterController@generateStockPolicy');
Route::middleware('auth:sanctum')->get('/get_data_molding', 'App\Http\Controllers\MasterController@getAuditMolding');
Route::middleware('auth:sanctum')->get('/post_data_molding', 'App\Http\Controllers\MasterController@postAuditMolding');

// CONTROL VENDOR MATERIAL
Route::middleware('auth:sanctum')->post('/insert/plan_delivery', 'App\Http\Controllers\MasterController@insertPlanDelivery');
Route::middleware('auth:sanctum')->get('/fetch/sync_plan_delivery', 'App\Http\Controllers\MasterController@getSyncPlanDelivery');
Route::middleware('auth:sanctum')->post('/insert/vendor_mail', 'App\Http\Controllers\MasterController@insertVendorMail');
Route::middleware('auth:sanctum')->post('/update/raw_material_control', 'App\Http\Controllers\MasterController@updateRawMaterialControl');

//WPOS
Route::middleware('auth:sanctum')->get('/get_wpos', 'App\Http\Controllers\MasterController@getWPOS');
Route::middleware('auth:sanctum')->post('/get_wpos_id', 'App\Http\Controllers\MasterController@getWPOSId');
Route::middleware('auth:sanctum')->post('/post_wpos_approval', 'App\Http\Controllers\MasterController@postWPOSApproval');

//EQ
Route::middleware('auth:sanctum')->get('/fetch/sync_equipment_delivery', 'App\Http\Controllers\MasterController@fetchEQDelivery');
Route::middleware('auth:sanctum')->post('/insert/sync_equipment_delivery', 'App\Http\Controllers\MasterController@insertEQDelivery');

//Vendor Registration
Route::middleware('auth:sanctum')->get('/fetch/vendor_registration', 'App\Http\Controllers\MasterController@fetchVendorRegistration');

Route::middleware('auth:sanctum')->post('/input/qr_code', 'App\Http\Controllers\MasterController@inputQrCode');
Route::middleware('auth:sanctum')->get('/fetch/driver_log', 'App\Http\Controllers\MasterController@fetchDriverLog');
Route::middleware('auth:sanctum')->get('/fetch/attendance', 'App\Http\Controllers\MasterController@getAttendance');

Route::middleware('auth:sanctum')->get('/fetch/driver_etoll_parking', 'App\Http\Controllers\MasterController@fetchDriverEtollParking');

Route::middleware('auth:sanctum')->get('/fetch/driver_log/japanese', 'App\Http\Controllers\MasterController@fetchDriverLogJapanese');
Route::middleware('auth:sanctum')->get('/fetch/driver_log/daily', 'App\Http\Controllers\MasterController@fetchDriverLogDaily');
Route::middleware('auth:sanctum')->get('/fetch/driver_log/reguler', 'App\Http\Controllers\MasterController@fetchDriverLogReguler');
Route::middleware('auth:sanctum')->get('/fetch/driver_log/outstanding', 'App\Http\Controllers\MasterController@fetchDriverLogOutstanding');

Route::middleware('auth:sanctum')->post('/delete/driver_task/{task_id}', 'App\Http\Controllers\MasterController@deleteDriverTask');

Route::middleware('auth:sanctum')->get('/fetch/visitor/check_visitor', 'App\Http\Controllers\MasterController@checkVisitor');
Route::middleware('auth:sanctum')->get('/fetch/visitor/all', 'App\Http\Controllers\MasterController@getAllVisitor');
Route::middleware('auth:sanctum')->post('/update/visitors', 'App\Http\Controllers\MasterController@updateVisitors');
Route::middleware('auth:sanctum')->post('/update/safety_induction', 'App\Http\Controllers\MasterController@updateSafetyInduction');

Route::middleware('auth:sanctum')->post('/input/driver_task', 'App\Http\Controllers\MasterController@inputDriverTask');

Route::middleware('auth:sanctum')->post('/input/driver_lists', 'App\Http\Controllers\MasterController@inputDriverLists');
Route::middleware('auth:sanctum')->post('/input/driver_gasoline_prices', 'App\Http\Controllers\MasterController@inputDriverGasolinePrices');

// FA
Route::middleware('auth:sanctum')->get('/fetch/sync_fixed_asset', 'App\Http\Controllers\MasterController@syncFixedAsset');
Route::middleware('auth:sanctum')->post('/insert/approval_fixed_asset', 'App\Http\Controllers\MasterController@insertFixedAsset');
Route::middleware('auth:sanctum')->post('/insert/fixed_asset', 'App\Http\Controllers\MasterController@AddFixedAsset');

Route::middleware('auth:sanctum')->get('/fetch/vendor_gift', 'App\Http\Controllers\MasterController@fetchVendorGift');
Route::middleware('auth:sanctum')->get('/fetch/vendor_holiday', 'App\Http\Controllers\MasterController@fetchVendorHoliday');

Route::middleware('auth:sanctum')->get('/fetch/passenger_attendance', 'App\Http\Controllers\MasterController@fetchPassengerAttendance');

Route::middleware('auth:sanctum')->post('/input/incoming_log', 'App\Http\Controllers\MasterController@insertIncomingLog');
Route::middleware('auth:sanctum')->post('/input/incoming_ng_log', 'App\Http\Controllers\MasterController@insertIncomingNGLog');

Route::middleware('auth:sanctum')->post('/update/japanese_otp', 'App\Http\Controllers\MasterController@updateJapaneseOtp');
Route::middleware('auth:sanctum')->post('/input/passenger', 'App\Http\Controllers\MasterController@insertPassenger');

Route::middleware('auth:sanctum')->post('/input/case_log', 'App\Http\Controllers\MasterController@insertCaseLog');
Route::middleware('auth:sanctum')->post('/input/case_ng_log', 'App\Http\Controllers\MasterController@insertCaseNGLog');

Route::middleware('auth:sanctum')->post('/input/return', 'App\Http\Controllers\MasterController@insertScrapReturn');

Route::middleware('auth:sanctum')->get('/fetch/driver_gasoline', 'App\Http\Controllers\MasterController@fetchDriverGasoline');

Route::middleware('auth:sanctum')->get('/fetch/driver_japanese_holiday', 'App\Http\Controllers\MasterController@fetchDriverJapaneseHoliday');
Route::middleware('auth:sanctum')->get('/fetch/driver_reguler', 'App\Http\Controllers\MasterController@fetchDriverReguler');

Route::middleware('auth:sanctum')->get('/fetch/molding_master', 'App\Http\Controllers\MasterController@fetchMoldingMaster');
Route::middleware('auth:sanctum')->get('/fetch/molding_history_shot', 'App\Http\Controllers\MasterController@fetchMoldingHistoryInput');
Route::middleware('auth:sanctum')->get('/fetch/molding_history_check', 'App\Http\Controllers\MasterController@fetchMoldingHistoryCheck');
Route::middleware('auth:sanctum')->get('/fetch/molding_history_fail', 'App\Http\Controllers\MasterController@fetchMoldingHistoryFail');
Route::middleware('auth:sanctum')->get('/fetch/molding_report/{form_number}', 'App\Http\Controllers\MasterController@fetchMoldingReport');
Route::middleware('auth:sanctum')->get('/fetch/molding_approval/{form_number}', 'App\Http\Controllers\MasterController@fetchMoldingApproval');
Route::middleware('auth:sanctum')->get('/fetch/molding_monitoring', 'App\Http\Controllers\MasterController@fetchMoldingMonitoring');

Route::middleware('auth:sanctum')->post('/input/images', 'App\Http\Controllers\MasterController@insertImages');

Route::middleware('auth:sanctum')->post('/update/whatsapp', 'App\Http\Controllers\MasterController@updateWhatsapp');

Route::middleware('auth:sanctum')->get('/fetch/driver_pin', 'App\Http\Controllers\MasterController@fetchDriverPin');

Route::middleware('auth:sanctum')->get('/fetch/driver_gasoline_update', 'App\Http\Controllers\MasterController@fetchGasolineUpdate');
Route::middleware('auth:sanctum')->post('/update/driver_gasoline_after', 'App\Http\Controllers\MasterController@updateGasolineAfter');

Route::middleware('auth:sanctum')->post('/reset/driver_task_etoll_parking', 'App\Http\Controllers\MasterController@resetDriverTaskEtollParking');
Route::middleware('auth:sanctum')->post('/input/driver_task_etoll_parking', 'App\Http\Controllers\MasterController@inputDriverTaskEtollParking');
Route::middleware('auth:sanctum')->get('/fetch/driver_rent', 'App\Http\Controllers\MasterController@fetchDriverRent');

Route::middleware('auth:sanctum')->get('/fetch/driver_request_gasoline', 'App\Http\Controllers\MasterController@fetchDriverRequestGasoline');

Route::middleware('auth:sanctum')->post('/input/daily_management', 'App\Http\Controllers\MasterController@inputDailyManagement');

Route::middleware('auth:sanctum')->post('/input/pengiriman_molding', 'App\Http\Controllers\MasterController@inputPengirimanMolding');
Route::middleware('auth:sanctum')->get('/fetch/pengiriman_molding_attachment/{filenames}', 'App\Http\Controllers\MasterController@fetchPengirimanMoldingAttachment');
Route::middleware('auth:sanctum')->get('/fetch/property_receipt_molding/{filename}', 'App\Http\Controllers\MasterController@fetchPropertyReceiptMolding');
Route::middleware('auth:sanctum')->get('/fetch/tanggal_penerimaan_molding', 'App\Http\Controllers\MasterController@fetchTanggalPenerimaanMolding');
Route::middleware('auth:sanctum')->get('/fetch/pengiriman_molding_ke_ympi', 'App\Http\Controllers\MasterController@fetchPengirimanMoldingkeYMPI');
Route::middleware('auth:sanctum')->post('/input/approval/pengiriman_molding_approval', 'App\Http\Controllers\MasterController@approvalPengirimanMolding');
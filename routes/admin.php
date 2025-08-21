<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Administrador;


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

/* Grupo de Rotas Autenticadas */

Route::middleware(['auth'])->group(function () {
  /* Manager Dashboard  */
  Route::get('admin/painel', ['as' => 'admin.home', 'uses' => 'Admin\DashboardController@index']);

  Route::middleware(['Administrador'])->group(function () {

    /* User */
    Route::get('admin/user/index', ['as' => 'admin.user.index', 'uses' => 'Admin\UserController@index'])->withoutMiddleware(['Administrador']);
    Route::get('admin/user/create', ['as' => 'admin.user.create', 'uses' => 'Admin\UserController@create'])->withoutMiddleware(['Administrador']);
    Route::post('admin/user/store', ['as' => 'admin.user.store', 'uses' => 'Admin\UserController@store'])->withoutMiddleware(['Administrador']);
    Route::get('admin/user/show/{id}', ['as' => 'admin.user.show', 'uses' => 'Admin\UserController@show'])->withoutMiddleware(['Administrador']);
    Route::get('admin/user/edit/{id}', ['as' => 'admin.user.edit', 'uses' => 'Admin\UserController@edit'])->withoutMiddleware(['Administrador']);
    Route::put('admin/user/update/{id}', ['as' => 'admin.user.update', 'uses' => 'Admin\UserController@update'])->withoutMiddleware(['Administrador']);
    Route::get('admin/user/edits/{id}', ['as' => 'admin.user.edits', 'uses' => 'Admin\UserController@edits'])->withoutMiddleware(['Administrador']);
    Route::put('admin/user/updates/{id}', ['as' => 'admin.user.updates', 'uses' => 'Admin\UserController@updates'])->withoutMiddleware(['Administrador']);
    Route::get('admin/user/delete/{id}', ['as' => 'admin.user.delete', 'uses' => 'Admin\UserController@destroy'])->withoutMiddleware(['Administrador']);
    Route::get('admin/user/userSearch', ['as' => 'admin.user.userSearch', 'uses' => 'Admin\UserController@search']);
    Route::get('admin/signup/logs', ['as' => 'admin.signup.log', 'uses' => 'Admin\CredencialController@log']);
    /* end */

    /* Gallery Page */
    Route::get('admin/gallery/index', ['as' => 'admin.gallery.index', 'uses' => 'Admin\GalleryController@index']);
    Route::get('admin/gallery/create', ['as' => 'admin.gallery.create', 'uses' => 'Admin\GalleryController@create']);
    Route::post('admin/gallery/store', ['as' => 'admin.gallery.store', 'uses' => 'Admin\GalleryController@store']);
    Route::get('admin/gallery/show/{id}', ['as' => 'admin.gallery.show', 'uses' => 'Admin\GalleryController@show']);
    Route::get('admin/gallery/edit/{id}', ['as' => 'admin.gallery.edit', 'uses' => 'Admin\GalleryController@edit']);
    Route::put('admin/gallery/updates/{id}', ['as' => 'admin.gallery.update', 'uses' => 'Admin\GalleryController@update']);
    Route::get('admin/gallery/delete/{id}', ['as' => 'admin.gallery.delete', 'uses' => 'Admin\GalleryController@destroy']);
    Route::get('admin/gallery/gallerySearch', ['as' => 'admin.gallery.gallerySearch', 'uses' => 'Admin\GalleryController@search']);
    /* end */

    /* Video */
    Route::get('admin/video/index', ['as' => 'admin.video.index', 'uses' => 'Admin\VideoController@index']);
    Route::get('admin/video/show/{id}', ['as' => 'admin.video.show', 'uses' => 'Admin\VideoController@show']);
    Route::get('admin/video/create', ['as' => 'admin.video.create', 'uses' => 'Admin\VideoController@create']);
    Route::post('admin/video/store', ['as' => 'admin.video.store', 'uses' => 'Admin\VideoController@store']);
    Route::get('admin/video/edit/{id}', ['as' => 'admin.video.edit', 'uses' => 'Admin\VideoController@edit']);
    Route::put('admin/video/update/{id}', ['as' => 'admin.video.update', 'uses' => 'Admin\VideoController@update']);
    Route::get('admin/video/delete/{id}', ['as' => 'admin.video.delete', 'uses' => 'Admin\VideoController@destroy']);
    Route::get('admin/video/videoSearch', ['as' => 'admin.video.videoSearch', 'uses' => 'Admin\VideoController@search']);
    /* end */

    /* PackageType */
    Route::get('admin/packageType/index', ['as' => 'admin.packageType.index', 'uses' => 'Admin\PackageTypeController@index']);
    Route::get('admin/packageType/show/{id}', ['as' => 'admin.packageType.show', 'uses' => 'Admin\PackageTypeController@show']);
    Route::get('admin/packageType/create', ['as' => 'admin.packageType.create', 'uses' => 'Admin\PackageTypeController@create']);
    Route::post('admin/packageType/store', ['as' => 'admin.packageType.store', 'uses' => 'Admin\PackageTypeController@store']);
    Route::get('admin/packageType/edit/{id}', ['as' => 'admin.packageType.edit', 'uses' => 'Admin\PackageTypeController@edit']);
    Route::put('admin/packageType/update/{id}', ['as' => 'admin.packageType.update', 'uses' => 'Admin\PackageTypeController@update']);
    Route::get('admin/packageType/delete/{id}', ['as' => 'admin.packageType.delete', 'uses' => 'Admin\PackageTypeController@destroy']);
    /* End */

    /* Destiny */
    Route::get('admin/destiny/index', ['as' => 'admin.destiny.index', 'uses' => 'Admin\DestinyController@index']);
    Route::get('admin/destiny/show/{id}', ['as' => 'admin.destiny.show', 'uses' => 'Admin\DestinyController@show']);
    Route::get('admin/destiny/create', ['as' => 'admin.destiny.create', 'uses' => 'Admin\DestinyController@create']);
    Route::post('admin/destiny/store', ['as' => 'admin.destiny.store', 'uses' => 'Admin\DestinyController@store']);
    Route::get('admin/destiny/edit/{id}', ['as' => 'admin.destiny.edit', 'uses' => 'Admin\DestinyController@edit']);
    Route::put('admin/destiny/update/{id}', ['as' => 'admin.destiny.update', 'uses' => 'Admin\DestinyController@update']);
    Route::get('admin/destiny/delete/{id}', ['as' => 'admin.destiny.delete', 'uses' => 'Admin\DestinyController@destroy']);
    /* End */

    /* Destiny Plan */
    Route::get('admin/destinyPlan/create/{id}', ['as' => 'admin.destinyPlan.create', 'uses' => 'Admin\DestinyPlanController@create']);
    Route::post('admin/destinyPlan/store/{id}', ['as' => 'admin.destinyPlan.store', 'uses' => 'Admin\DestinyPlanController@store']);
    /* End */

    /* Contact */
    Route::get('admin/contact/index', ['as' => 'admin.contact.index', 'uses' => 'Admin\ContactsController@index']);
    Route::get('admin/contact/show/', ['as' => 'admin.contact.show', 'uses' => 'Admin\ContactsController@show']);
    Route::get('admin/contact/create', ['as' => 'admin.contact.create', 'uses' => 'Admin\ContactsController@create']);
    Route::get('admin/contact/edit/{id}', ['as' => 'admin.contact.edit', 'uses' => 'Admin\ContactsController@edit']);
    Route::put('admin/contact/update/{id}', ['as' => 'admin.contact.update', 'uses' => 'Admin\ContactsController@update']);
    /* end */

    /* Partner */
    Route::get('admin/partner/index', ['as' => 'admin.partner.index', 'uses' => 'Admin\PartnerController@index']);
    Route::get('admin/partner/show/{id}', ['as' => 'admin.partner.show', 'uses' => 'Admin\PartnerController@show']);
    Route::get('admin/partner/create', ['as' => 'admin.partner.create', 'uses' => 'Admin\PartnerController@create']);
    Route::post('admin/partner/store', ['as' => 'admin.partner.store', 'uses' => 'Admin\PartnerController@store']);
    Route::get('admin/partner/edit/{id}', ['as' => 'admin.partner.edit', 'uses' => 'Admin\PartnerController@edit']);
    Route::put('admin/partner/update/{id}', ['as' => 'admin.partner.update', 'uses' => 'Admin\PartnerController@update']);
    Route::get('admin/partner/delete/{id}', ['as' => 'admin.partner.delete', 'uses' => 'Admin\PartnerController@destroy']);
    Route::get('admin/partner/partnerSearch', ['as' => 'admin.partner.partnerSearch', 'uses' => 'Admin\PartnerController@search']);
    /* end */

    /* Service */
    Route::get('admin/service/index', ['as' => 'admin.service.index', 'uses' => 'Admin\ServiceController@index']);
    Route::get('admin/service/show/{id}', ['as' => 'admin.service.show', 'uses' => 'Admin\ServiceController@show']);
    Route::get('admin/service/create', ['as' => 'admin.service.create', 'uses' => 'Admin\ServiceController@create']);
    Route::post('admin/service/store', ['as' => 'admin.service.store', 'uses' => 'Admin\ServiceController@store']);
    Route::get('admin/service/edit/{id}', ['as' => 'admin.service.edit', 'uses' => 'Admin\ServiceController@edit']);
    Route::put('admin/service/update/{id}', ['as' => 'admin.service.update', 'uses' => 'Admin\ServiceController@update']);
    Route::get('admin/service/delete/{id}', ['as' => 'admin.service.delete', 'uses' => 'Admin\ServiceController@destroy']);
    /* end */

    /* Service Hire */
    Route::get('admin/serviceHire/index', ['as' => 'admin.serviceHire.index', 'uses' => 'Admin\ServiceHireController@index']);
    Route::get('admin/serviceHire/show/{id}', ['as' => 'admin.serviceHire.show', 'uses' => 'Admin\ServiceHireController@show']);
    Route::get('admin/serviceHire/create', ['as' => 'admin.serviceHire.create', 'uses' => 'Admin\ServiceHireController@create']);
    Route::post('admin/serviceHire/store', ['as' => 'admin.serviceHire.store', 'uses' => 'Admin\ServiceHireController@store']);
    Route::get('admin/serviceHire/edit/{id}', ['as' => 'admin.serviceHire.edit', 'uses' => 'Admin\ServiceHireController@edit']);
    Route::put('admin/serviceHire/update/{id}', ['as' => 'admin.serviceHire.update', 'uses' => 'Admin\ServiceHireController@update']);
    Route::get('admin/serviceHire/delete/{id}', ['as' => 'admin.serviceHire.delete', 'uses' => 'Admin\ServiceHireController@destroy']);
    /* end */

    /* Slide Show */
    Route::get('admin/slide/index', ['as' => 'admin.slide.index', 'uses' => 'Admin\SlideController@index']);
    Route::get('admin/slide/show/{id}', ['as' => 'admin.slide.show', 'uses' => 'Admin\SlideController@show']);
    Route::get('admin/slide/create', ['as' => 'admin.slide.create', 'uses' => 'Admin\SlideController@create']);
    Route::post('admin/slide/store', ['as' => 'admin.slide.store', 'uses' => 'Admin\SlideController@store']);
    Route::get('admin/slide/edit/{id}', ['as' => 'admin.slide.edit', 'uses' => 'Admin\SlideController@edit']);
    Route::put('admin/slide/update/{id}', ['as' => 'admin.slide.update', 'uses' => 'Admin\SlideController@update']);
    Route::get('admin/slide/delete/{id}', ['as' => 'admin.slide.delete', 'uses' => 'Admin\SlideController@destroy']);
    /* end */

    /* Message */
    Route::get('admin/message/index', ['as' => 'admin.message.create', 'uses' => 'Admin\MessageController@index']);
    Route::get('admin/message/show/{id}', ['as' => 'admin.message.show', 'uses' => 'Admin\MessageController@show']);
    Route::get('admin/message/delete/{id}', ['as' => 'admin.message.delete', 'uses' => 'Admin\MessageController@destroy']);
    /* end  */

    /* Subscribe */
    Route::get('admin/subscribe/index', ['as' => 'admin.subscribe.index', 'uses' => 'Admin\SubscribeController@index']);
    /* end  */
  });
});

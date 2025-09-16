<?php

use Illuminate\Support\Facades\Route;

Route::resource('customers','CustomerController');
Route::get('customers/{id}/edit/','CustomerController@edit');

/* SITE */
route::get('/', ['as' => 'site.home', 'uses' => 'Site\HomeController@index']);

/* ABOUT */
route::get('/sobre-o-portal', ['as' => 'site.about', 'uses' => 'Site\AboutController@index']);

/* CONTACT */
route::get('/Contactos', ['as' => 'site.contact', 'uses' => 'Site\ContactController@index']);
route::post('site/help/email', ['as' => 'site.help.email', 'uses' => 'Site\Email\HelpController@send']);

/* Gallery Image */
route::get('/galeria-de-imagens', ['as' => 'site.image', 'uses' => 'Site\ImageController@index']);
Route::get('/galeria-de-imagens/{name}', ['as' => 'site.image.show', 'uses' => 'Site\ImageController@show']);

/* Gallery Video */
route::get('/galeria-de-videos', ['as' => 'site.video', 'uses' => 'Site\VideoController@index']);
Route::get('/galeria-de-videos/{name}', ['as' => 'site.video.show', 'uses' => 'Site\VideoController@show']);

/* Gallery Plano de destino */
 Route::get('/destino/show/{id}', ['as' => 'site.destiny.show', 'uses' => 'Site\DestinyPlanController@show']);

 /* MESSAGE */
Route::post('/message/store', ['as' => 'site.message.store', 'uses' => 'Site\MessageController@store']);

/* SUBSCRIBE */
Route::post('/subscribe/store', ['as' => 'site.subscribe.store', 'uses' => 'Site\SubscribeController@store']);

/* IMAGE */
route::get('/servicos', ['as' => 'site.services', 'uses' => 'Site\ServiceController@index']);
Route::get('/servicos/{name}', ['as' => 'site.services.show', 'uses' => 'Site\ServiceController@show']);

/* TERMS */
route::get('/termos', ['as' => 'site.terms', 'uses' => 'Site\TermsController@index']);

/* inclui as rotas de autenticação do ficheiro auth.php */
require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';

require __DIR__ . '/agent/useragent.php';

require __DIR__ . '/agent/dashboardagent.php';

require __DIR__ . '/agent/saleagent.php';

require __DIR__ . '/agent/saleagentgallery.php';

require __DIR__ . '/agent/rentagent.php';

require __DIR__ . '/agent/announceagent.php';

require __DIR__ . '/agent/robberyagent.php';

<?php

use Illuminate\Support\Facades\Route;


Route::get('agent/sale/galery/index/{id}', ['as' => 'agent.sale.galery.index', 'uses' => 'Agent\AgentSaleGalleryController@index']);

Route::get('agent/sale/galery/create/{id}', ['as' => 'agent.sale.galery.create', 'uses' => 'Agent\AgentSaleGalleryController@create']);

Route::post('agent/sale/galery/store/{id}', ['as' => 'agent.sale.galery.store', 'uses' => 'Agent\AgentSaleGalleryController@store']);
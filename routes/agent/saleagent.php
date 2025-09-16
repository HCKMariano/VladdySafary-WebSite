<?php

use Illuminate\Support\Facades\Route;

Route::get('agent/sale/index', ['as' => 'agent.sale.index', 'uses' => 'Agent\AgentSaleController@index']);

Route::get('agent/sale/create', ['as' => 'agent.sale.create', 'uses' => 'Agent\AgentSaleController@create']);

Route::post('agent/sale/store', ['as' => 'agent.sale.store', 'uses' => 'Agent\AgentSaleController@store']);

Route::get('agent/sale/edit/{id}', ['as' => 'agent.sale.edit', 'uses' => 'Agent\AgentSaleController@edit']);

Route::get('agent/sale/detail/{id}', ['as' => 'agent.sale.detail', 'uses' => 'Agent\AgentSaleController@show']);

Route::put('agent/sale/update/{id}', ['as' => 'agent.sale.update', 'uses' => 'Agent\AgentSaleController@update']);
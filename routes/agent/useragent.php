<?php

use Illuminate\Support\Facades\Route;

Route::get('agent/home', ['as' => 'agent.account.home', 'uses' => 'Agent\AgentAccountController@index']);

Route::post('agent/account/store', ['as' => 'agent.account.store', 'uses' => 'Agent\AgentAccountController@store']);

Route::post('agent/account/login', ['as' => 'agent.account.login', 'uses' => 'Agent\AgentAccountController@login']);

Route::post('agent/account/logout', ['as' => 'agent.account.logout', 'uses' => 'Agent\AgentAccountController@destroy']);
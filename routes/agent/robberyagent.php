<?php

use Illuminate\Support\Facades\Route;

Route::get('agent/robbery/index', ['as' => 'agent.robbery.index', 'uses' => 'Agent\AgentRobberyController@index']);
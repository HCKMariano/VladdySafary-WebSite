<?php

use Illuminate\Support\Facades\Route;

Route::get('agent/rent/index', ['as' => 'agent.rent.index', 'uses' => 'Agent\AgentRentController@index']);
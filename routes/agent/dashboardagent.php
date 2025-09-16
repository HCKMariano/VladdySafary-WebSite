<?php

use Illuminate\Support\Facades\Route;

Route::get('agent/dashboard/home', ['as' => 'agent.dashboard.home', 'uses' => 'Agent\AgentDashboardController@index']);
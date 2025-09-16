<?php

use Illuminate\Support\Facades\Route;

Route::get('agent/announce/index', ['as' => 'agent.announce.index', 'uses' => 'Agent\AgentAnnounceController@index']);
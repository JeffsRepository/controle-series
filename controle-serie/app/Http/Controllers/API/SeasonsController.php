<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SeasonResource;
use App\Models\Serie;

class SeasonsController extends Controller
{

    public function __construct()
    {
        $this->middleware('ability:temporadas:serie')->only(['index']);
    }

    public function index(Serie $series)
    {
        $seasons = $series->seasons;
        
        return SeasonResource::collection($seasons);
    }
}

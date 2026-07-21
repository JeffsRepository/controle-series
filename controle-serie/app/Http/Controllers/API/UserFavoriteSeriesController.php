<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserFavoriteSeriesResource;
use Illuminate\Http\Request;

class UserFavoriteSeriesController extends Controller
{
    public function userFavoriteSeries(Request $request)
    {
        $favorite = $request->user()
                    ->favorites()
                    ->with('series')
                    ->get();
        
        return response()->json([
            'message' => 'Minha lista favorita de series',
            'favorites' => UserFavoriteSeriesResource::collection($favorite)
        ]);
    }
}

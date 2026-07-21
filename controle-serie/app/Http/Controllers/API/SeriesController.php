<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\SeriesIndexRequest;
use App\Http\Requests\StoreSeriesFormRequest;
use App\Http\Requests\UpdateSeriesFormRequest;
use App\Http\Resources\SerieResource;
use App\Http\Resources\ShowSeriesResource;
use App\Models\Serie;
use App\Service\SeriesService;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    public function __construct(private SeriesService $seriesService)
    {
        //Aplica as policies com as regras para os tokens. Ver mais em Policies/SeriePolicy.php
        $this->authorizeResource(Serie::class, 'series');
    }

    public function index(SeriesIndexRequest $request)
    {
        $series = $this->seriesService->seriesIndex(
            user: $request->user(),
            search: $request->validated('search')
        );

        return SerieResource::collection($series);
    }

    public function store(StoreSeriesFormRequest $request)
    {
        $series = $this->seriesService->seriesStore(
            $request->validated(),
            $request->file('cover')
        );
        
        return response()->json([
            'series' => $series,
            'status' => 200
        ]);
    }

    public function show(Serie $series, Request $request)
    {
        $user = $request->user();

        $series = $this->seriesService->seriesShow($series->id, $user);

        if($series === null){
            return response()->json([
                'message' => 'Series not found'
            ], 404);
        }

        return new ShowSeriesResource($series);
    }

    public function update(Serie $series, UpdateSeriesFormRequest $request)
    {
        $serie = $this->seriesService->seriesUpdate(
            $request->validated(),
            $series
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Serie atualizada com sucesso',    
            'serie' => $serie
        ], 200);
    }

    public function destroy(int $series, Request $request)
    {       
        $this->seriesService->seriesDestroy($series);

        return response()->noContent();
    }
}

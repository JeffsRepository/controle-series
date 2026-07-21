<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssessSeriesRequest;
use App\Http\Resources\AllReviewSeries;
use App\Http\Resources\ReviewControllerResource;
use App\Models\Serie;
use App\Service\ReviewControllerService;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct(private ReviewControllerService $reviewService)
    {
    }

    public function toAssess(Serie $series, AssessSeriesRequest $request)
    {
        $user = Auth::user();

        $review = $this->reviewService->validateToAssess($request->validated(), $user, $series);

        return new ReviewControllerResource($review);
    }

    public function allReviews(Serie $series)
    {
        $reviews = $series
                    ->reviews()
                    ->with('users')
                    ->latest()
                    ->paginate(5);
        
        return AllReviewSeries::collection($reviews);
    }
}

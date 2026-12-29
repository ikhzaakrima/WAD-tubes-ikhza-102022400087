<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;

class CampaignApiController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();

        return response()->json([
            'status' => 'success',
            'total'  => $campaigns->count(),
            'data'   => $campaigns,
        ], 200);
    }
}
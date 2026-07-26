<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function getStatus(): JsonResponse {
        return new JsonResponse([
            'status' => 'OK',
            'name' => config('app.name'),
            'version' => config('app.version'),
            'studio' => config('app.dev_studio')
        ]);
    }
}

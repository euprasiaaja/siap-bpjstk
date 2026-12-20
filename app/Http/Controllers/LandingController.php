<?php

namespace App\Http\Controllers;

use App\Services\PortalDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(
        private readonly PortalDataService $portalData
    ) {}

    public function index(Request $request): View
    {
        return view('landing.index', $this->portalData->dataLanding($request->user()));
    }
}

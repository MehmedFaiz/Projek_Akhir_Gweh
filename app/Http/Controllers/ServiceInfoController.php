<?php

namespace App\Http\Controllers;

use App\Models\LaundryService;
use Illuminate\View\View;

class ServiceInfoController extends Controller
{
    public function index(): View
    {
        $services = LaundryService::where('is_active', true)
            ->orderBy('price_per_kg')
            ->get();

        return view('services.index', compact('services'));
    }
}

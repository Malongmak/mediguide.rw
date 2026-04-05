<?php

namespace App\Http\Controllers;

use App\Support\MediGuideCatalog;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(MediGuideCatalog $catalog): View
    {
        return view('services.index', $catalog->servicesPage());
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\MediGuideCatalog;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(MediGuideCatalog $catalog): View
    {
        return view('facilities.index', $catalog->facilitiesPage());
    }
}

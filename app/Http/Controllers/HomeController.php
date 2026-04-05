<?php

namespace App\Http\Controllers;

use App\Support\MediGuideCatalog;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(MediGuideCatalog $catalog): View
    {
        return view('home', $catalog->landingPage());
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\MediGuideCatalog;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __invoke(MediGuideCatalog $catalog): View
    {
        return view('about', $catalog->aboutPage());
    }
}

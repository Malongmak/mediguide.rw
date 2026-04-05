<?php

namespace App\Http\Controllers;

use App\Support\MediGuideCatalog;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function create(MediGuideCatalog $catalog): View
    {
        return view('contact', $catalog->contactPage());
    }
}

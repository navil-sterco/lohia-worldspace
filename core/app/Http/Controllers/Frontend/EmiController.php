<?php

namespace App\Http\Controllers\frontend;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EmiController extends Controller
{
    public function index()
    {
        $page = Page::published()->bySlug('emi-calculator')->firstOrFail();
        $viewData = $page->getModularPageData();

        return view('dynamic.emi-calculator', [
            'section' => $viewData,
        ]);
    }
}

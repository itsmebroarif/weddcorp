<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Panduan penggunaan aplikasi (tab tutorial per modul).
 */
class GuideController extends Controller
{
    public function index(): View
    {
        return view('guide.index');
    }
}

<?php

namespace App\Core\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

/**
 * Base controller untuk seluruh modul.
 *
 * Controller modul bersifat tipis: menerima request (sudah divalidasi
 * FormRequest), memanggil service, lalu memilih response view/JSON.
 */
abstract class Controller
{
    use AuthorizesRequests;
    use ValidatesRequests;
}

<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 18:01:19
 * Description: HomeController.php
 */

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * @return [type]
     */
    public function index()
    {
        return redirect()->route('login');
    }
}

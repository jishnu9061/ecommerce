<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 18:01:19
 * Description: HomeController.php
 */

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Constants\AppConstants;

use App\Traits\RedirectTrait;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    use RedirectTrait;

    /**
     * @return [type]
     */
    public function index()
    {
        $this->responseRedirect(AppConstants::LOGIN_ROUTE, '', 'Success');
    }
}

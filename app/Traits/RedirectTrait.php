<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 22:09:30
 * Description: RedirectTrait.php
 */

namespace App\Traits;

use App\Constants\AppConstants;

trait RedirectTrait
{
    /**
     * @return [type]
     */
    protected function redirectToProductHome()
    {
        return redirect()->route(AppConstants::PRODUCT_HOME_ROUTE);
    }

    /**
     * @param mixed $message
     *
     * @return [type]
     */
    protected function redirectBackWithSuccess($message)
    {
        return redirect()->back()->with('success', $message);
    }

    /**
     * Return a view with compacted data.
     *
     * @param string $view
     * @param array $data
     * @return \Illuminate\View\View
     */
    public function responseView(string $view, array $data = [])
    {
        return view($view, $data);
    }

    /**
     * @return [type]
     */
    public function redirectToUserHome()
    {
        return redirect()->route(AppConstants::USER_INDEX_ROUTE);
    }

    /**
     * @param mixed $route
     * @param null $message
     * @param string $type
     *
     * @return [type]
     */
    public function responseRedirect($route, $message = null, $type = 'success')
    {
        return redirect()->route($route)->with($type, $message);
    }
}

<?php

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
}

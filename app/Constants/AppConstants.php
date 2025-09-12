<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 20:28:21
 * Description: AppConstant.php
 */

namespace App\Constants;

class AppConstants
{
    // Pagination
    const ITEMS_PER_PAGE = 10;

    // File storage paths
    const PRODUCT_IMAGE_PATH = 'products';

    // Routes
    const PRODUCT_HOME_ROUTE = 'products.index';
    const PRODUCT_CREATE_ROUTE = 'products.create';
    const PRODUCT_EDIT_ROUTE = 'products.edit';
    const USER_INDEX_ROUTE = 'users.index';
    const USER_CREATE_ROUTE = 'users.create';
    const USER_EDIT_ROUTE = 'users.edit';
    const EXPORT_USERS_ROUTE = 'export.users';
    const ORDER_INDEX_ROUTE = 'orders.index';
    const CART_INDEX_ROUTE = 'cart.index';
    const LOGIN_ROUTE = 'login';
    const ORDER_CHECKOUT = 'orders.checkout';
    const ORDER_SHOW = 'orders.show';
}

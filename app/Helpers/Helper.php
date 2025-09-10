<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 21:46:00
 * Description: Helper.php
 */

namespace App\Helpers;

class Helper
{
    /**
     * @param mixed $price
     *
     * @return string
     */
    public static function formatPrice($price): string
    {
        return '$' . number_format($price, 2);
    }

    /**
     * @param string|null $path
     *
     * @return string
     */
    public static function productImageUrl(?string $path): string
    {
        return $path ? asset('storage/' . $path) : asset('images/no-image.png');
    }
}

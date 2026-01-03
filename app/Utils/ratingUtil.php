<?php

namespace App\Utils;

class RatingUtil
{
    public static function avgRating($totalRating, $reviewCount)
    {
        if ($totalRating === 0) {
            return 0;
        } else {
            return round($totalRating / $reviewCount, 1);
        }
    }
}

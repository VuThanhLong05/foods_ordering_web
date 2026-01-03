<?php
if(!function_exists('numberToText')){
    function numberToText($number){
        if($number){
            switch($number){
                case 0:
                    return 0;
                case $number >= 1000:
                    return floor($number / 1000) . "k";
                default:
                    return $number;
            }
        }
    }
}
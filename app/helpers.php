<?php
if (!function_exists('calculateSaleTotal')) {
    function calculateSaleTotal(array $items): float {
        return collect($items)->reduce(function($carry,$item){
            $lineTotal = ($item['price'] * $item['quantity']) - $item['discount'];
            return $carry + $lineTotal;
        },0);
    }
}

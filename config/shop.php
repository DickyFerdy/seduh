<?php

return [
    'shipping_cost' => (int) env('SHOP_SHIPPING_COST', 15000),
    'free_shipping_threshold' => (int) env('SHOP_FREE_SHIPPING_THRESHOLD', 500000),
    'low_stock_threshold' => (int) env('SHOP_LOW_STOCK_THRESHOLD', 5),
    'order_expiry_hours' => (int) env('SHOP_ORDER_EXPIRY_HOURS', 24),
];

<?php

use Tests\TestCase;

uses(TestCase::class);

it('formats rupiah integers without decimals', function () {
    expect(format_rupiah(1250000))->toBe('Rp 1.250.000')
        ->and(format_rupiah(0))->toBe('Rp 0')
        ->and(format_rupiah(-15000))->toBe('-Rp 15.000');
});

it('formats dates in Indonesian locale', function () {
    expect(format_date('2026-11-24'))->toBe('24 Nov 2026')
        ->and(format_date(null))->toBe('-');
});

it('loads Seduh app and shop configuration', function () {
    expect(config('app.name'))->toBe('Seduh')
        ->and(config('app.locale'))->toBe('id')
        ->and(config('app.timezone'))->toBe('Asia/Jakarta')
        ->and(config('shop.shipping_cost'))->toBe(15000)
        ->and(config('shop.free_shipping_threshold'))->toBe(500000)
        ->and(config('shop.low_stock_threshold'))->toBe(5)
        ->and(config('shop.order_expiry_hours'))->toBe(24);
});

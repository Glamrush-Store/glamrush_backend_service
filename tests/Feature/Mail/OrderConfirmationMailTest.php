<?php

use App\Infrastructure\Persistence\Eloquent\Models\Order;
use App\Infrastructure\Persistence\Eloquent\Models\OrderItem;
use App\Infrastructure\Persistence\Eloquent\Models\Payment;
use App\Mail\Orders\OrderPlacedMail;
use App\Mail\Orders\PaymentSuccessfulMail;
use App\Mail\Orders\PendingOnDeliveryMail;
use Illuminate\Database\Eloquent\Collection;

it('renders the ordered items and their saved thumbnails in customer order emails', function (string $mailClass) {
    $order = new Order([
        'order_number' => 'GR-123',
        'currency' => 'NGN',
        'subtotal' => 4500,
        'shipping_amount' => 500,
        'total' => 5000,
        'shipping_address' => ['full_name' => 'Test Customer'],
    ]);

    $order->setRelation('items', new Collection([
        new OrderItem([
            'product_name' => 'Amber Oil',
            'sku' => 'AMBER-30',
            'quantity' => 2,
            'unit_price' => 1500,
            'line_total' => 3000,
            'product_snapshot' => ['images' => [[
                'thumb' => 'https://media.example.com/amber-thumb.jpg',
                'url' => 'https://media.example.com/amber-original.jpg',
            ]]],
        ]),
        new OrderItem([
            'product_name' => 'Rose Oil',
            'sku' => 'ROSE-10',
            'quantity' => 1,
            'unit_price' => 500,
            'line_total' => 500,
            'product_snapshot' => ['images' => [[
                'thumb' => '/storage/rose.jpg',
                'url' => 'https://media.example.com/rose.jpg',
            ]]],
        ]),
        new OrderItem([
            'product_name' => 'Vanilla Oil',
            'sku' => 'VANILLA-10',
            'quantity' => 1,
            'unit_price' => 1000,
            'line_total' => 1000,
        ]),
    ]));

    $mail = $mailClass === OrderPlacedMail::class
        ? new OrderPlacedMail($order)
        : new $mailClass($order, new Payment(['provider' => 'bachs', 'reference' => 'PAY-123']));

    $mail->assertSeeInHtml('src="https://media.example.com/amber-thumb.jpg"', false)
        ->assertSeeInHtml('src="https://media.example.com/rose.jpg"', false)
        ->assertDontSeeInHtml('amber-original.jpg')
        ->assertDontSeeInHtml('/storage/rose.jpg')
        ->assertSeeInText('Amber Oil')
        ->assertSeeInText('AMBER-30')
        ->assertSeeInText('NGN 1,500.00')
        ->assertSeeInText('NGN 3,000.00')
        ->assertSeeInText('Vanilla Oil');
})->with([
    OrderPlacedMail::class,
    PaymentSuccessfulMail::class,
    PendingOnDeliveryMail::class,
]);

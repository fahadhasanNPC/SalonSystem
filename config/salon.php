<?php

return [

    // Symbol shown before prices across the site.
    'currency' => env('SALON_CURRENCY', '$'),

    // Deposit charged to lock in a booking (3% of the service price).
    'deposit_rate' => 0.03,

    // Discount on the service when the deposit is paid online (5%).
    'discount_rate' => 0.05,

    // Payment methods offered on the payment page: key => label.
    'payment_methods' => [
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
        'card'  => 'Card',
    ],

];

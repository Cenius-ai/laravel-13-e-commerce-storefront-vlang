<?php

namespace App\Services;

use App\Models\Order;

class PaymentService
{
    /**
     * Simulate processing a payment. Always succeeds with 'cash_on_delivery'.
     */
    public function process(Order $order): array
    {
        // Simulate a slight delay
        usleep(50000);

        return [
            'success' => true,
            'transaction_id' => 'sim_' . strtoupper(bin2hex(random_bytes(8))),
            'message' => 'Order placed successfully. Pay on delivery.',
        ];
    }
}

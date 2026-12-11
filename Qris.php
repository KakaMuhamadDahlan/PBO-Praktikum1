<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

use Pbo\Marketplace\Payment;

class Qris extends Payment {
    Public function pay() {
        return "bayar via qris";
    }
}
?>
<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

use Pbo\Marketplace\Payment;

class VirtualAccount extends Payment {
    Public function pay() {
        return "bayar via va";
    }
}
?>
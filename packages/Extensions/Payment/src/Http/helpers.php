<?php

use Extensions\Payment\Facades\Payment;

if (! function_exists('payment')) {
    /**
     * Payment helper.
     *
     * @return \Extensions\Payment\Payment
     */
    function payment()
    {
        return Payment::getFacadeRoot();
    }
}

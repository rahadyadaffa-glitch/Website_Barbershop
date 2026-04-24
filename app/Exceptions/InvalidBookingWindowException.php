<?php

namespace App\Exceptions;

class InvalidBookingWindowException extends ClipFlowException
{
    protected $message = 'Booking must be within the 7-day rolling window.';
}

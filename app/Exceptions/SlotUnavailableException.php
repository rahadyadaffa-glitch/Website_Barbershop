<?php

namespace App\Exceptions;

class SlotUnavailableException extends ClipFlowException
{
    protected $message = 'One or more requested slots are unavailable.';
}

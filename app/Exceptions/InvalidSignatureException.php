<?php

namespace App\Exceptions;

class InvalidSignatureException extends ClipFlowException
{
    protected $message = 'Invalid webhook signature.';
}

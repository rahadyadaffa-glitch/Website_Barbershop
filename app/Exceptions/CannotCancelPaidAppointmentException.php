<?php

namespace App\Exceptions;

class CannotCancelPaidAppointmentException extends ClipFlowException
{
    protected $message = 'Cannot cancel an appointment that has already been paid.';
}

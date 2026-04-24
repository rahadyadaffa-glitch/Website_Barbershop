<?php

namespace App\Exceptions;

class GroupNotFoundException extends ClipFlowException
{
    protected $message = 'Appointment group not found.';
}

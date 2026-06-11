<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    protected $message = 'Quantidade em estoque insuficiente para realizar esta saída.';
}
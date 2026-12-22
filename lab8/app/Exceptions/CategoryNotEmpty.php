<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

final class CategoryNotEmpty extends HttpException
{
    public function __construct()
    {
        parent::__construct(409, 'Категорія містить автомобілі. Спочатку видаліть їх.');
    }
}

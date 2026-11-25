<?php

namespace App\Models;

/**
 * Legacy Course model compatibility alias extending Product.
 */
class Course extends Product
{
    protected $table = 'courses';
}

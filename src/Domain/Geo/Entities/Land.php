<?php

declare(strict_types=1);

namespace Src\Domain\Geo\Entities;

use Illuminate\Database\Eloquent\Model;

class Land extends Model
{
    protected $table = 'countries';

    protected $fillable = ['code', 'name', 'phone_code', 'is_active', 'currency_id'];
}

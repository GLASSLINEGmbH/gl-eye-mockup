<?php

namespace Illuminate\Http;

interface Request
{
    /**
     * @return \Src\Domain\Users\Entities\User|null
     */
    public function user($guard = null);
}
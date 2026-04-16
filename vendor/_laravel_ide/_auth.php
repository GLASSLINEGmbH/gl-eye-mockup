<?php

namespace Illuminate\Contracts\Auth;

interface Guard
{
    /**
     * @return \Src\Domain\Users\Entities\User|null
     */
    public function user();
}
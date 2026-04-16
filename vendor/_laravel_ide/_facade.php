<?php

namespace Illuminate\Support\Facades;

interface Auth
{
    /**
     * @return \Src\Domain\Users\Entities\User|false
     */
    public static function loginUsingId(mixed $id, bool $remember = false);

    /**
     * @return \Src\Domain\Users\Entities\User|false
     */
    public static function onceUsingId(mixed $id);

    /**
     * @return \Src\Domain\Users\Entities\User|null
     */
    public static function getUser();

    /**
     * @return \Src\Domain\Users\Entities\User
     */
    public static function authenticate();

    /**
     * @return \Src\Domain\Users\Entities\User|null
     */
    public static function user();

    /**
     * @return \Src\Domain\Users\Entities\User|null
     */
    public static function logoutOtherDevices(string $password);

    /**
     * @return \Src\Domain\Users\Entities\User
     */
    public static function getLastAttempted();
}
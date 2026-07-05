<?php

namespace PhpstanExt\Ext;

class Person
{
    /**
     * !!! DO NOT INSTANTIATE Person DIRECTLY! Use PersonFactory instead !!!
     */
    public function __construct(public string $email)
    {

    }
}

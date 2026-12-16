<?php

namespace Fixtures\Prophecy;

class WithFinalConstructor
{
    final public function __construct()
    {
    }

    public function getFoo(): int
    {
        return 1;
    }
}

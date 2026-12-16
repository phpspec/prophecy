<?php

namespace Fixtures\Prophecy;

readonly class ReadOnlyClassWithFinalConstructor
{
    final public function __construct(public int $foo)
    {
    }

    public function getFoo(): int
    {
        return $this->foo;
    }
}

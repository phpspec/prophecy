<?php

namespace spec\Prophecy\Util;

use PhpSpec\ObjectBehavior;

class ExportUtilSpec extends ObjectBehavior
{
    function it_exports_a_closure_without_dumping_its_captured_variables()
    {
        $captured = new \stdClass();
        $captured->self = $captured;
        $closure = function () use ($captured) {
            return $captured;
        };

        $this->export($closure)->shouldReturn(
            sprintf('Closure#%d Object', spl_object_id($closure))
        );
    }

    function it_exports_a_closure_inside_an_array_without_dumping_its_captured_variables()
    {
        $captured = str_repeat('a', 100000);
        $closure = function () use ($captured) {
            return $captured;
        };

        $this->export(array('callback' => $closure))->shouldReturn(
            "Array &0 (\n    'callback' => ".sprintf('Closure#%d Object', spl_object_id($closure))."\n)"
        );
    }
}

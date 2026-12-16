<?php

namespace spec\Prophecy\Doubler\Generator\Node;

use PhpSpec\ObjectBehavior;
use Prophecy\Doubler\Generator\Node\Type\BuiltinType;
use Prophecy\Exception\InvalidArgumentException;

class PropertyNodeSpec extends ObjectBehavior
{
    function let()
    {
        $this->beConstructedWith('foo', 'protected', new BuiltinType('int'));
    }

    function it_has_a_name()
    {
        $this->getName()->shouldReturn('foo');
    }

    function it_has_a_visibility()
    {
        $this->getVisibility()->shouldReturn('protected');
    }

    function it_has_a_type()
    {
        $this->getTypeNode()->shouldBeLike(new BuiltinType('int'));
    }

    function it_does_not_accept_unsupported_visibility()
    {
        $this->beConstructedWith('foo', 'town', new BuiltinType('int'));

        $this->shouldThrow(InvalidArgumentException::class)->duringInstantiation();
    }
}

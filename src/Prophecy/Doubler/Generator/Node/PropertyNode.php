<?php

/*
 * This file is part of the Prophecy.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *     Marcello Duarte <marcello.duarte@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Prophecy\Doubler\Generator\Node;

use Prophecy\Doubler\Generator\Node\Type\TypeInterface;
use Prophecy\Exception\InvalidArgumentException;

/**
 * Property node.
 */
final class PropertyNode
{
    private string $name;

    /** @phpstan-var 'public'|'private'|'protected' */
    private string $visibility;

    private ?TypeInterface $typeNode;

    /**
     * @param TypeInterface|null $typeNode The property type, null for an untyped property
     *
     * @phpstan-param 'public'|'private'|'protected' $visibility
     */
    public function __construct(string $name, string $visibility = 'public', ?TypeInterface $typeNode = null)
    {
        if (!\in_array($visibility, array('public', 'private', 'protected'), true)) {
            throw new InvalidArgumentException(sprintf(
                '`%s` property visibility is not supported.', $visibility
            ));
        }

        $this->name = $name;
        $this->visibility = $visibility;
        $this->typeNode = $typeNode;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getTypeNode(): ?TypeInterface
    {
        return $this->typeNode;
    }

    /**
     * @phpstan-return 'public'|'private'|'protected'
     */
    public function getVisibility(): string
    {
        return $this->visibility;
    }
}

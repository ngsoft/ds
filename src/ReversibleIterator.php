<?php

declare(strict_types=1);

namespace DataStructure;

interface ReversibleIterator extends \IteratorAggregate
{
    /**
     * @param bool $reversed
     *
     * @return \Traversable
     */
    public function entries($reversed = false): \Traversable;

    /** @return \Traversable */
    public function getReverseIterator(): \Traversable;
}

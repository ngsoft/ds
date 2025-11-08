<?php

declare(strict_types=1);

namespace DataStructure;

final class SortableIterator implements ReversibleIterator, \Countable, Lockable, Version
{
    /** @var iterable */
    private $iterator;
    /** @var bool */
    private $static;
    private $keys = [];
    private $values = [];
    private $locked = false;

    /**
     * @param iterable $iterator The iterable to iterate
     * @param bool $static true if the state of the iterator cannot change
     */
    public function __construct($iterator, $static = false)
    {
        if (!is_iterable($iterator)) {
            throw new \InvalidArgumentException(sprintf('$iterator must be iterable, %s given', get_debug_type($iterator)));
        }
        $this->iterator = $iterator;
        $this->static = false !== $static;
    }

    public function __debugInfo()
    {
        return [];
    }

    /**
     * @param iterable $iterable
     * @param bool $static
     *
     * @return static
     */
    public static function of($iterable, $static = false)
    {
        return new self($iterable, $static);
    }

    /**
     * @param \ArrayAccess&\Countable|iterable $value
     *
     * @return static
     */
    public static function ofList($value)
    {
        if (is_iterable($value)) {
            return self::of($value);
        }

        if (!($value instanceof \ArrayAccess && $value instanceof \Countable)) {
            throw new \InvalidArgumentException(sprintf('$value must be of type ArrayAccess&Countable, %s given', get_debug_type($value)));
        }

        if (Common::is_list($value)) {
            $iterator = new self([], true);

            foreach (Range::of($value) as $offset) {
                $iterator->append($offset, $value[$offset]);
            }
            $iterator->locked = true;

            return $iterator;
        }

        throw new \OutOfRangeException(sprintf('%s cannot determine list of keys.', \get_debug_type($value)));
    }

    /**
     * @param mixed $value
     *
     * @return static
     */
    public static function ofString($value)
    {
        $value = (string)$value;
        return new self('' === $value ? [] : mb_str_split($value), true);
    }

    public function entries($reversed = false): \Traversable
    {
        $offsets = $this->getOffsets();

        if ($reversed) {
            $offsets = array_reverse($offsets);
        }
        return $this->yieldOffsets($offsets);
    }

    /** @return \Traversable */
    public function getIterator(): \Traversable
    {
        return $this->entries();
    }

    /** @return \Traversable */
    public function getReverseIterator(): \Traversable
    {
        return $this->entries(true);
    }

    /** @return int */
    public function count(): int
    {
        return count($this->getOffsets());
    }

    public function lock(): void
    {
        $this->locked = true;
    }

    public function unlock(): void
    {
        $this->locked = false;
    }

    public function isLocked(): bool
    {
        return $this->locked;
    }

    /**
     * @param mixed $key
     * @param mixed $value
     *
     * @internal
     */
    private function append($key, $value)
    {
        if (!$this->locked) {
            $this->keys[] = $key;
            $this->values[] = $value;
        }
    }

    /**
     * @internal
     */
    private function reset()
    {
        if (!$this->static) {
            $this->keys = [];
            $this->values = [];
            $this->locked = false;
        }
    }

    /**
     * @return \Traversable
     *
     * @internal
     */
    private function yieldOffsets(array $offsets)
    {
        foreach ($offsets as $offset) {
            yield $this->keys[$offset] => $this->values[$offset];
        }

        $this->reset();
    }

    /**
     * @return array
     *
     * @internal
     */
    private function getOffsets()
    {
        if (!$this->locked) {
            foreach ($this->iterator as $key => $value) {
                $this->append($key, $value);
            }
            $this->locked = true;
        }

        return array_keys($this->keys);
    }
}

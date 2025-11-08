<?php

declare(strict_types=1);

namespace DataStructure;

/**
 * The Set object lets you store unique values of any type, whether primitive values or object references.
 */
final class Set extends Common implements ReversibleIterator, \JsonSerializable, \Serializable, Version
{
    /** @var array */
    private $storage = [];

    /**
     * @param null|iterable $iterable
     */
    public function __construct($iterable = null)
    {
        if (is_iterable($iterable)) {
            $this->importIterable($iterable);
        }
    }

    public function __clone()
    {
        $this->storage = $this->cloneArray($this->storage);
    }

    /**
     * @return array
     */
    public function __serialize()
    {
        return [$this->storage, $this->locked];
    }

    /**
     * @param array $data
     */
    public function __unserialize(array $data)
    {
        list($this->storage, $this->locked) = $data;
    }

    /**
     * Create a new Set.
     *
     * @return static
     */
    public static function create()
    {
        return new self();
    }

    /**
     * Creates a new instance initialized with an iterable.
     *
     * @param iterable $iterable
     *
     * @return static
     */
    public static function of($iterable)
    {
        return new self($iterable);
    }

    /**
     * The has() method returns a boolean indicating whether an element with the specified value exists in a Set object or not.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function has($value)
    {
        return -1 !== $this->indexOf($value);
    }

    /**
     * The add() method appends a new element with a specified value to the end of a Set object.
     *
     * @param mixed $value
     *
     * @return static
     */
    public function add($value)
    {
        if (!$this->has($value) && !$this->isLocked()) {
            $this->storage[] = $value;
        }
        return $this;
    }

    /**
     * The delete() method removes a specified value from a Set object if it is in the set.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function delete($value)
    {
        if (!$this->isLocked()) {
            $offset = $this->indexOf($value);

            if ($offset > -1) {
                unset($this->storage[$offset]);
                return true;
            }
        }

        return false;
    }

    /**
     * The clear() method removes all elements from a Set object.
     */
    public function clear()
    {
        if (!$this->isLocked()) {
            $this->storage = [];
        }
    }

    /**
     * The values() method returns a new Iterator object that contains the values for each element in the Set object in insertion order.
     *
     * @param bool $reversed
     *
     * @return iterable
     */
    public function values($reversed = false)
    {
        foreach ($this->getIndexes($reversed) as $offset) {
            yield $this->storage[$offset];
        }
    }

    /**
     * The entries() method returns a new Iterator object that contains an array of [value, value] for each element in the Set object, in insertion order.
     *
     * @param mixed $reversed
     */
    public function entries($reversed = false): \Traversable
    {
        foreach ($this->getIndexes($reversed) as $offset) {
            yield $this->storage[$offset] => $this->storage[$offset];
        }
    }

    public function serialize()
    {
        return serialize($this->__serialize());
    }

    public function unserialize($data)
    {
        $this->__unserialize(unserialize($data));
    }

    public function count(): int
    {
        return count($this->storage);
    }

    public function jsonSerialize(): array
    {
        return $this->storage;
    }

    /**
     * @param iterable $iterable
     */
    private function importIterable($iterable)
    {
        foreach ($iterable as $item) {
            $this->add($item);
        }
    }

    /**
     * @param mixed $value
     *
     * @return int
     */
    private function indexOf($value)
    {
        $index = array_search($value, $this->storage, true);
        return false !== $index ? $index : -1;
    }

    /**
     * @param bool $reversed
     *
     * @return \Traversable
     */
    private function getIndexes($reversed = false)
    {
        foreach ($this->sortArray(array_keys($this->storage), $reversed) as $index) {
            yield $index;
        }
    }
}

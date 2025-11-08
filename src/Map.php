<?php

declare(strict_types=1);

namespace DataStructure;

/**
 * The Map object holds key-value pairs and remembers the original insertion order of the keys.
 * Any value (both objects and primitive values) may be used as either a key or a value.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Map JS Map
 */
final class Map extends Common implements \ArrayAccess, \JsonSerializable, \Serializable, Version
{
    /** @var array */
    protected $keys = [];
    /** @var array */
    protected $values = [];

    /**
     * @param null|iterable $iterable
     */
    public function __construct($iterable = null)
    {
        if (is_iterable($iterable)) {
            $this->importIterable($iterable);
        }
    }

    public function __debugInfo()
    {
        $result = [];

        foreach ($this->entries() as $key => $value) {
            $result[is_scalar($key) ? $key : get_debug_type($key)] = $value;
        }

        return $result;
    }

    public function __serialize()
    {
        return [$this->keys, $this->values, $this->locked];
    }

    public function __unserialize(array $data)
    {
        list($this->keys, $this->values, $this->locked) = $data;
    }

    public function __clone()
    {
        $this->keys = $this->cloneArray($this->keys);
        $this->values = $this->cloneArray($this->values);
    }

    /**
     * Create a new Map.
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

    public function serialize()
    {
        return serialize($this->__serialize());
    }

    public function unserialize($data)
    {
        $this->__unserialize(unserialize($data));
    }

    public function jsonSerialize(): array
    {
        $result = [];

        foreach ($this->entries() as $key => $value) {
            $result[] = [$key, $value];
        }

        return $result;
    }

    /**
     * The clear() method removes all elements from a Map object.
     */
    public function clear()
    {
        if (!$this->isLocked()) {
            $this->keys = $this->values = [];
        }
    }

    /**
     * The delete() method removes the specified element from a Map object by key.
     *
     * @param mixed $key
     *
     * @return bool
     */
    public function delete($key)
    {
        if (!$this->isLocked()) {
            if (($index = $this->indexOf($key)) > -1) {
                unset($this->keys[$index], $this->values[$index]);
                return true;
            }
        }

        return false;
    }

    /**
     * The get() method returns a specified element from a Map object.
     * If the value associated with the provided key is an object,
     * then you will get a reference to that object and any change made
     * to that object will effectively modify it inside the Map object.
     *
     * @param mixed $key
     *
     * @return mixed
     */
    public function get($key)
    {
        return
            ($index = $this->indexOf($key)) > -1
                ? $this->values[$index]
                : null;
    }

    /**
     * The search() method returns the first key match from a value.
     *
     * @param mixed $value
     *
     * @return mixed
     */
    public function search($value)
    {
        return
            ($index = $this->indexOfValue($value)) > -1
                ? $this->keys[$index]
                : null;
    }

    /**
     * The entries() method returns a new iterator object that contains the [key, value] pairs for each element in the Map object in insertion order.
     *
     * @param mixed $reversed
     */
    public function entries($reversed = false): \Traversable
    {
        foreach ($this->sortArray(array_keys($this->keys), $reversed) as $offset) {
            yield $this->keys[$offset] => $this->values[$offset];
        }
    }

    /**
     * The set() method adds or updates an element with a specified key and a value to a Map object.
     *
     * @param mixed $key
     * @param mixed $value
     *
     * @return $this
     */
    public function set($key, $value)
    {
        $this->delete($key);
        return $this->append($key, $value);
    }

    /**
     * The add() method adds an element with a specified key and a value to a Map object if it doesn't already exist.
     *
     * @param mixed $key
     * @param mixed $value
     *
     * @return static
     */
    public function add($key, $value)
    {
        if ($this->has($key)) {
            return $this;
        }
        return $this->append($key, $value);
    }

    /**
     * The has() method returns a boolean indicating whether an element with the specified key exists or not.
     *
     * @param mixed $key
     *
     * @return bool
     */
    public function has($key)
    {
        return $this->indexOf($key) > -1;
    }

    /**
     * The keys() method returns a new iterator object that contains the keys for each element in the Map object in insertion order.
     *
     * @param bool $reversed
     *
     * @return iterable
     */
    public function keys($reversed = false)
    {
        foreach ($this->sortArray($this->keys, $reversed) as $key) {
            yield $key;
        }
    }

    /**
     * The values() method returns a new iterator object that contains the values for each element in the Map object in insertion order.
     *
     * @param bool $reversed
     *
     * @return iterable
     */
    public function values($reversed = false)
    {
        foreach ($this->sortArray($this->values, $reversed) as $value) {
            yield $value;
        }
    }

    public function count(): int
    {
        return count($this->keys);
    }

    public function offsetExists($offset): bool
    {
        return $this->has($offset);
    }

    public function offsetGet($offset): mixed
    {
        return $this->get($offset);
    }

    public function offsetSet($offset, $value): void
    {
        $this->set($offset, $value);
    }

    public function offsetUnset($offset): void
    {
        $this->delete($offset);
    }

    private function indexOf($key)
    {
        $index = array_search($key, $this->keys, true);
        return false !== $index ? $index : -1;
    }

    private function indexOfValue($value)
    {
        $index = array_search($value, $this->values, true);
        return false !== $index ? $index : -1;
    }

    private function append($key, $value)
    {
        if (!$this->isLocked()) {
            $this->keys[] = $key;
            $this->values[] = $value;
        }

        return $this;
    }

    /**
     * @param iterable $iterable
     */
    private function importIterable($iterable)
    {
        foreach ($iterable as $item) {
            if ($this::is_list($item) || 2 < count($item)) {
                continue;
            }

            $this->set($item[0], $item[1]);
        }
    }
}

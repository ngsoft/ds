<?php

declare(strict_types=1);

namespace DataStructure;

abstract class Common implements ReversibleIterator, \Stringable, \Countable, Lockable
{
    protected $locked = false;

    public function __toString(): string
    {
        return sprintf('object(%s)', get_class($this));
    }

    /**
     * Lock the object.
     */
    public function lock(): void
    {
        $this->locked = true;
    }

    /**
     * Unlock the object.
     */
    public function unlock(): void
    {
        $this->locked = false;
    }

    /**
     * Get the lock status.
     *
     * @return bool
     */
    public function isLocked(): bool
    {
        return $this->locked;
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

    /**
     * Tests if at least one of the elements from the storage pass the test implemented by the callable.
     *
     * @param callable $callback
     *
     * @return bool
     */
    public function some(callable $callback)
    {
        $empty = true;

        foreach ($this->entries() as $key => $value) {
            $empty = false;

            if (!$callback($value, $key, $this)) {
                return false;
            }
        }

        return !$empty;
    }

    /**
     * Tests if all the elements from the storage pass the test implemented by the callable.
     *
     * @param callable $callback
     *
     * @return bool
     */
    public function every(callable $callback)
    {
        foreach ($this->entries() as $key => $value) {
            if (!$callback($value, $key, $this)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Runs the given callable for each of the elements.
     *
     * @param callable $callback
     */
    public function each(callable $callback)
    {
        foreach ($this->entries() as $key => $value) {
            $callback($value, $key, $this);
        }
    }

    /**
     * @return bool
     */
    public function isEmpty()
    {
        return 0 === $this->count();
    }

    /**
     * Sorts array.
     *
     * @param array $array
     * @param bool $reversed
     *
     * @return array
     */
    protected function sortArray(array $array, $reversed = false)
    {
        if ($reversed) {
            return array_reverse($array);
        }

        return $array;
    }

    /**
     * Helper to be used with __clone() method.
     *
     * @param array $array
     * @param bool $recursive
     *
     * @return array
     */
    protected function cloneArray(array $array, $recursive = true)
    {
        $result = [];

        foreach ($array as $offset => $value) {
            if (is_object($value)) {
                $result[$offset] = clone $value;
                continue;
            }

            if (is_array($value) && $recursive) {
                $result[$offset] = $this->cloneArray($value, $recursive);
                continue;
            }

            $result[$offset] = $value;
        }

        return $result;
    }


    /**
     * Checks if value is a list.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public static function is_list(mixed $value): bool
    {
        if (!is_iterable($value) && !($value instanceof \ArrayAccess && $value instanceof \Countable)) {
            return false;
        }

        if (is_array($value)) {
            return array_is_list($value);
        }

        // Traversable
        if (is_iterable($value)) {
            $nextKey = -1;

            foreach ($value as $k => $_) {
                if ($k !== ++$nextKey) {
                    return false;
                }
            }
            return true;
        }

        // Countable
        if (is_countable($value)) {
            if (0 === count($value)) {
                return true;
            }

            // ArrayAccess
            try {
                set_error_handler(function ($errno, $errstr, $errfile, $errline) {
                    throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
                });

                for ($offset = 0; $offset < count($value); ++$offset) {
                    if (!isset($value[$offset])) {
                        return false;
                    }
                }
            } catch (\ErrorException) {
                return false;
            } finally {
                restore_error_handler();
            }
            return true;
        }
        return false;
    }
}

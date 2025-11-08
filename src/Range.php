<?php

declare(strict_types=1);

namespace DataStructure;

final class Range implements ReversibleIterator, \Stringable, Version
{
    /** @var int */
    public $start;
    /** @var null|int */
    public $stop;
    /** @var int */
    public $step;
    /** @var null|int */
    private $length = null;

    /**
     * @param int $start
     * @param null|int $stop
     * @param int $step
     */
    public function __construct(
        $start,
        $stop = null,
        $step = 1
    ) {
        if (0 === $step) {
            throw new \InvalidArgumentException('Step cannot be 0');
        }

        if (is_null($stop)) {
            $stop = $start;
            $start = 0;
        }

        list($this->start, $this->stop, $this->step) = [$start, $stop, $step];
    }

    public function __debugInfo()
    {
        return [
            'params' => $this->__toString(),
            'length' => $this->count(),
        ];
    }

    public function __toString(): string
    {
        return sprintf('range(%d, %d, %d)', $this->start, $this->stop, $this->step);
    }

    /**
     * Creates a Range.
     *
     * @param int $start
     * @param null|int $stop
     * @param int $step
     *
     * @return static
     */
    public static function create($start, $stop = null, $step = 1)
    {
        return new self($start, $stop, $step);
    }

    /**
     * Get a range for a Countable.
     *
     * @param array|\Countable $countable
     *
     * @return self
     */
    public static function of($countable)
    {
        if (!is_countable($countable)) {
            throw new \InvalidArgumentException('$countable is not countable');
        }
        return new self(0, count($countable));
    }

    /**
     * Checks if empty range.
     */
    public function isEmpty()
    {
        return $this->step > 0 ? $this->stop <= $this->start : $this->stop >= $this->start;
    }

    public function count()
    {
        if (is_null($this->length)) {
            $this->length = 0;

            if (!$this->isEmpty()) {
                list($min, $max, $step) = [$this->start, $this->stop, abs($this->step)];

                if ($min > $max) {
                    list($min, $max) = [$max, $min];
                }

                $this->length = intval(ceil(($max - $min) / $step));
            }
        }

        return $this->length;
    }

    public function entries($reversed = false): \Traversable
    {
        if (!$this->isEmpty()) {
            if ($reversed) {
                for ($offset = -1; $offset >= -$this->count(); --$offset) {
                    yield $this->getOffset($offset);
                }
            } else {
                for ($offset = 0; $offset < $this->count(); ++$offset) {
                    yield $this->getOffset($offset);
                }
            }
        }
    }

    public function getIterator(): \Traversable
    {
        return $this->entries();
    }

    public function getReverseIterator(): \Traversable
    {
        return $this->entries(true);
    }

    /**
     * @param int $offset
     *
     * @return int
     */
    private function getOffset($offset)
    {
        if (0 > $offset) {
            $offset += $this->count();
        }
        return $this->start + ($offset * $this->step);
    }
}

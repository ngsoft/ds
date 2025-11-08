<?php

declare(strict_types=1);

namespace DataStructure;

interface Lockable
{
    /**
     * Lock the object.
     */
    public function lock(): void;

    /**
     * Unlock the object.
     */
    public function unlock(): void;

    /**
     * Get the lock status.
     *
     * @return bool
     */
    public function isLocked(): bool;
}

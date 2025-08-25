<?php

namespace App\SortedLinkedList;

use App\Exceptions\EmptyValueException;

/**
 * Represents a single value and the next node, if any.
 *
 * Value can be either an integer or string.
 */
class Node
{
    /**
     * @param int|string $value
     * @param self|null $next
     */
    public function __construct(
        private int|string $value,
        private self|null $next = null,
    ) {
        if ($this->value === '') {
            throw new EmptyValueException('Node must have a non-empty integer or string value');
        }
    }

    /**
     * Gets the integer or string value.
     *
     * @return int|string
     */
    public function getValue(): int|string
    {
        return $this->value;
    }

    /**
     * Gets the next node if it exists.
     *
     * @return self|null
     */
    public function getNext(): ?self
    {
        return $this->next;
    }

    /**
     * Sets the next node.
     *
     * @return self
     */
    public function setNext(?Node $node): self
    {
        $this->next = $node;

        return $this;
    }
}

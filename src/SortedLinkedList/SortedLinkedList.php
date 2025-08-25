<?php

namespace App\SortedLinkedList;

use Stringable;

/**
 * Represents a sorted, singly-linked list of nodes.
 */
class SortedLinkedList implements Stringable
{
    private Node|null $head = null;
    private int $length = 0;

    /**
     * @param array<int|string> $data
     */
    public function __construct(array $data = [])
    {
        if ($data) {
            $this->init($data);
        }
    }

    /**
     * Initializes list with an array of integers and strings.
     *
     * @param array<int|string> $data
     * @return void
     */
    private function init(array $data): void
    {
        foreach ($data as $value) {
            if (is_numeric($value)) {
                $value = (int) $value;
            }
            $this->insert($value);
        }
    }

    /**
     * Checks list if a given value exists.
     *
     * @param int|string $value
     * @return bool
     */
    public function has(int|string $value): bool
    {
        return $this->find($value) !== null;
    }

    /**
     * Gets first node of a given value if it exists.
     *
     * @param int|string $value
     * @return Node|null
     */
    public function find(int|string $value): ?Node
    {
        $current = $this->head;
        while ($current) {
            if ($current->getValue() === $value) {
                return $current;
            }
            $current = $current->getNext();
        }

        return null;
    }

    /**
     * Inserts a node at its sorted position in the list and returns list length.
     *
     * @param int|string $value
     * @return int
     */
    public function insert(int|string $value): int
    {
        $node = new Node($value);
        if ($this->head) {
            $previous = null;
            $current = $this->head;
            while ($current) {
                $next = $current->getNext();
                if (($value <=> $current->getValue()) <= 0) {
                    // insert node before current node
                    if ($previous) {
                        $previous->setNext($node);
                    } else {
                        $this->head = $node;
                    }
                    $node->setNext($current);
                    break;
                } elseif ($next === null) {
                    // insert node at tail
                    $current->setNext($node);
                    break;
                }
                $previous = $current;
                $current = $next;
            }

        } else {
            $this->head = $node;
        }

        return ++$this->length;
    }

    /**
     * Clones the list.
     *
     * @return self
     */
    public function clone(): self
    {
        $current = $this->head;
        $values = [];
        // store values in reverse orders to avoid traversals
        while ($current) {
            array_unshift($values, $current->getValue());
            $current = $current->getNext();
        }

        return new self($values);
    }

    /**
     * Deletes a value from the list if it exists.
     *
     * @param int|string $value
     * @return Node|null
     */
    public function delete(int|string $value): ?Node
    {
        $previous = null;
        $current = $this->head;
        while ($current) {
            $next = $current->getNext();
            if ($current->getValue() === $value) {
                if ($previous) {
                    $previous->setNext($next);
                } else {
                    // node to delete is at head
                    $this->head = $next;
                }
                $this->length--;

                return $current->setNext(null);
            }

            $previous = $current;
            $current = $next;
        }

        return null;
    }

    /**
     * Deletes a node at the given index if it exists.
     *
     * Index is 0-based.
     *
     * @param int $index
     * @return Node|null
     */
    public function deleteAtIndex(int $index): ?Node
    {
        if ($this->isEmpty() || $index < 0 || $index >= $this->getLength()) {
            return null;
        }

        $previous = null;
        $current = $this->head;
        for ($i = 0; $i < $index; $i++) {
            $previous = $current;
            $current = $current->getNext();
        }
        $next = $current->getNext();
        if ($previous) {
            $previous->setNext($next);
        } else {
            $this->head = $next;
        }
        $this->length--;

        return $current->setNext(null);
    }

    /**
     * Deletes the head node if it exists.
     *
     * @return Node|null
     */
    public function deleteAtHead(): ?Node
    {
        return $this->deleteAtIndex(0);
    }

    /**
     * Deletes the tail node if it exists.
     *
     * @return Node|null
     */
    public function deleteAtTail(): ?Node
    {
        return $this->deleteAtIndex($this->getLength() - 1);
    }

    /**
     * Clears the list.
     *
     * @return self
     */
    public function clear(): self
    {
        $this->head = null;
        $this->length = 0;

        return $this;
    }

    /**
     * Stringifies the list.
     *
     * @return string
     */
    public function __toString(): string
    {
        $current = $this->head;
        $values = [];
        while ($current) {
            $values[] = $current->getValue();
            $current = $current->getNext();
        }

        return implode(', ', $values);
    }

    /**
     * Checks if the list is empty.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return $this->head === null;
    }

    /**
     * Gets the list length.
     */
    public function getLength(): int
    {
        return $this->length;
    }
}

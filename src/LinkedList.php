<?php

declare(strict_types=1);

namespace MySortedLinkedList;

class LinkedList implements LinkedListInterface
{
    protected ?ListElement $head = null;
    protected ?ListElement $tail = null;

    /**
     * Appends the specified element to the end of the list.
     */
    public function add(int $value): void
    {
        $element = new ListElement($value);

        // Empty list
        if ($this->head === null) {
            $this->head = $this->tail = $element;
            return;
        }

        // Add to the end
        $element->prev = $this->tail;
        $this->tail->next = $element;
        $this->tail = $element;
    }

    /**
     * Removes the head (first element) of this list.
     */
    public function remove(): bool
    {
        if ($this->head === null) {
            return false;
        }

        $head = $this->head;
        $this->head = $head->next;

        if ($head->next !== null) {
            $head->next->prev = null;
        } else {
            $this->tail = null;
        }

        return true;
    }

    /**
     * Returns true if this list contains the specified element.
     */
    public function contains(int $value): bool
    {
        $current = $this->head;
        while ($current !== null) {
            if ($current->value === $value) {
                return true;
            }
            $current = $current->next;
        }
        return false;
    }

    public function getHead(): ?ListElement
    {
        return $this->head;
    }

    public function getTail(): ?ListElement
    {
        return $this->tail;
    }
}

<?php

declare(strict_types=1);

namespace MySortedLinkedList;

final class SortedLinkedList extends LinkedList
{
    /**
     * Add new element to the list and sort it
     */
    public function add(int $value): void
    {
        // Standard linked list behaviour
        if ($this->head === null || $value >= $this->tail->value) {
            parent::add($value);
            return;
        }

        $element = new ListElement($value);

        // Insert at head
        if ($value < $this->head->value) {
            $element->next = $this->head;
            $this->head->prev = $element;
            $this->head = $element;
            return;
        }

        // Insert in middle
        $current = $this->head;
        while ($value >= $current->value) {
            $current = $current->next;
        }

        $previous = $current->prev;

        $element->prev = $current->prev;
        $element->next = $current;
        $previous->next = $element;
        $current->prev = $element;
    }
}

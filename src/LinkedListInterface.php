<?php

declare(strict_types=1);

namespace MySortedLinkedList;

interface LinkedListInterface
{
    public function add(int $value): void;

    public function remove(): bool;

    public function contains(int $value): bool;

    public function getHead(): ?ListElement;

    public function getTail(): ?ListElement;
}

<?php

declare(strict_types=1);

namespace MySortedLinkedList;

final class ListElement {
    public ?ListElement $next = null;
    public ?ListElement $prev = null;

    public function __construct(public int $value)
    {
    }
}

<?php

declare(strict_types=1);

namespace MySortedLinkedList\Tests\Unit;

use MySortedLinkedList\LinkedList;
use PHPUnit\Framework\TestCase;

final class LinkedListTest extends TestCase
{
    private LinkedList $list;

    protected function setUp(): void
    {
        $this->list = new LinkedList();
    }

    public function testAdd(): void
    {
        $values = [99, 1, 32];
        foreach ($values as $value) {
            $this->list->add($value);
        }

        $expected = [99, 1, 32];
        $current = $this->list->getHead();
        foreach ($expected as $value) {
            $this->assertEquals($value, $current->value);
            $current = $current->next;
        }
        $this->assertEquals(99, $this->list->getHead()->value);
        $this->assertEquals(32, $this->list->getTail()->value);
        $this->assertNull($current);
    }

    public function testAddToEmptyList(): void
    {
        $this->list->add(5);
        $head = $this->list->getHead();
        $tail = $this->list->getTail();

        $this->assertNotNull($head);
        $this->assertNotNull($tail);
        $this->assertSame($head, $tail);
        $this->assertEquals(5, $head->value);
        $this->assertNull($head->prev);
        $this->assertNull($head->next);
    }

    public function testRemoveValue(): void
    {
        $values = [5, 8, 33];
        foreach ($values as $value) {
            $this->list->add($value);
        }

        $removed = $this->list->remove();
        $this->assertTrue($removed);

        $expected = [8, 33];
        $current = $this->list->getHead();
        foreach ($expected as $value) {
            $this->assertEquals($value, $current->value);
            $current = $current->next;
        }
        $this->assertEquals(8, $this->list->getHead()->value);
        $this->assertEquals(33, $this->list->getTail()->value);
    }

    public function testRemoveFromEmptyList(): void
    {
        $removed = $this->list->remove();
        $this->assertFalse($removed);
    }

    public function testContains(): void
    {
        $this->list->add(8);
        $this->list->add(12);

        $this->assertTrue($this->list->contains(8));
        $this->assertTrue($this->list->contains(12));
        $this->assertFalse($this->list->contains(22));
    }
}

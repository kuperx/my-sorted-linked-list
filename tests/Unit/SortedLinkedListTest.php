<?php

declare(strict_types=1);

namespace MySortedLinkedList\Tests\Unit;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use MySortedLinkedList\SortedLinkedList;

final class SortedLinkedListTest extends TestCase
{
    private SortedLinkedList $list;

    protected function setUp(): void
    {
        $this->list = new SortedLinkedList();
    }

    /**
     * @param int[] $values
     * @param int[] $expected
     */
    #[DataProvider('addMultipleValuesKeepsSortedDataProvider')]
    public function testAddMultipleValuesKeepsSorted(array $values, array $expected): void
    {
        foreach ($values as $value) {
            $this->list->add($value);
        }

        $current = $this->list->getHead();
        foreach ($expected as $value) {
            $this->assertNotNull($current);
            $this->assertEquals($value, $current->value);
            $current = $current->next;
        }
        $this->assertNull($current);
    }

    /**
     * @return iterable<string, array{array<int>, array<int>}>
     */
    public static function addMultipleValuesKeepsSortedDataProvider(): iterable
    {
        yield 'positive' => [
            [21, 5, 19, 32],
            [5, 19, 21, 32],
        ];

        yield 'negative' => [
            [-109, -5, -33, 0],
            [-109, -33, -5, 0],
        ];

        yield 'mixed' => [
            [0, 183, -59, 87, -2],
            [-59, -2, 0, 87, 183],
        ];

        yield 'one' => [
            [99],
            [99]
        ];

        yield 'sorted' => [
            [1, 3, 5],
            [1, 3, 5]
        ];
    }
}

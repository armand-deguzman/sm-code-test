<?php

declare(strict_types=1);

use App\SortedLinkedList\Node;
use App\SortedLinkedList\SortedLinkedList;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SortedLinkedListTest extends TestCase
{
    /**
     * @return void
     */
    public function testEmptyList(): void
    {
        $actualList = new SortedLinkedList();

        $this->assertEquals('', $actualList);
        $this->assertEquals(0, $actualList->getLength());
    }

    /**
     * @return void
     */
    public function testAcceptsInitialNodeValues(): void
    {
        $actualList = new SortedLinkedList([0, 'a']);

        $this->assertEquals('0, a', $actualList);
        $this->assertEquals(2, $actualList->getLength());
    }

    /**
     * @return array<string, (int|boolean)[]>
     */
    public static function valueExistsProvider(): array
    {
        return [
            'does not exist' => [2, false],
            'exists' => [3, true],
        ];
    }

    /**
     * @param int $actualValue
     * @param bool $assertion
     * @return void
     */
    #[DataProvider('valueExistsProvider')]
    public function testValueExists(int $actualValue, bool $assertion): void
    {
        $actualList = new SortedLinkedList([3]);

        $this->assertEquals($assertion, $actualList->has($actualValue));
    }

    /**
     * @return array<string, (Node|int|null)[]>
     */
    public static function findNodeProvider(): array
    {
        return [
            'not found' => [1, null],
            'found' => [2, new Node(2)],
        ];
    }

    /**
     * @param int $actualValue
     * @param Node|null $expectedNode
     * @return void
     */
    #[DataProvider('findNodeProvider')]
    public function testFindNode(int $actualValue, ?Node $expectedNode): void
    {
        $actualList = new SortedLinkedList([2]);

        $this->assertEquals($expectedNode, $actualList->find($actualValue));
    }

    /**
     * @return void
     */
    public function testInsertNode(): void
    {
        $actualList = new SortedLinkedList();

        $actualList->insert(2);

        $this->assertEquals('2', $actualList);
        $this->assertEquals(1, $actualList->getLength());
    }

    /**
     * @return void
     */
    public function testCloneList(): void
    {
        $expectedList = new SortedLinkedList([2, 3]);

        $actualList = $expectedList->clone();

        $this->assertEquals($expectedList, $actualList);
        $this->assertNotSame($expectedList, $actualList);
    }

    /**
     * @return array<string, (Node|int|null)[]>
     */
    public static function deleteNodeFromListProvider(): array
    {
        return [
            'delete non-existent value' => [1, null, 2],
            'delete existing value' => [3, new Node(3), 1],
        ];
    }

    /**
     * @param int $value
     * @param Node|null $expectedNode
     * @param int $expectedLength
     * @return void
     */
    #[DataProvider('deleteNodeFromListProvider')]
    public function testDeleteNodeFromList(
        int $value,
        ?Node $expectedNode,
        int $expectedLength,
    ): void {
        $actualList = new SortedLinkedList([2, 3]);

        $actualNode = $actualList->delete($value);

        $this->assertEquals($expectedNode, $actualNode);
        $this->assertEquals($expectedLength, $actualList->getLength());
    }

    /**
     * @return array<string, (Node|int|null)[]>
     */
    public static function deleteNodeFromListAtIndexProvider(): array
    {
        return [
            'delete non-existent value' => [2, null, 2],
            'delete existing value' => [1, new Node(3), 1],
        ];
    }

    /**
     * @param int $index
     * @param Node|null $expectedNode
     * @param int $expectedLength
     * @return void
     */
    #[DataProvider('deleteNodeFromListAtIndexProvider')]
    public function testDeleteNodeFromListAtIndex(
        int $index,
        ?Node $expectedNode,
        int $expectedLength,
    ): void {
        $actualList = new SortedLinkedList([2, 3]);

        $actualNode = $actualList->deleteAtIndex($index);

        $this->assertEquals($expectedNode, $actualNode);
        $this->assertEquals($expectedLength, $actualList->getLength());
    }

    /**
     * @return array<string, (int[]|int|null)[]>
     */
    public static function deleteNodeAtHeadProvider(): array
    {
        return [
            'delete from empty list' => [[], null, 0],
            'delete from populated list' => [[2, 3], 2, 1],
        ];
    }

    /**
     * @param array<int> $data
     * @param int|null $expectedValue
     * @param int $expectedLength
     * @return void
     */
    #[DataProvider('deleteNodeAtHeadProvider')]
    public function testDeleteNodeAtHead(
        array $data,
        ?int $expectedValue,
        int $expectedLength,
    ): void {
        $actualList = new SortedLinkedList($data);

        $actualNode = $actualList->deleteAtHead();

        $this->assertEquals($expectedValue, $actualNode?->getValue());
        $this->assertEquals($expectedLength, $actualList->getLength());
    }

    /**
     * @return array<string, (int[]|int|null)[]>
     */
    public static function deleteNodeAtTailProvider(): array
    {
        return [
            'delete from empty list' => [[], null, 0],
            'delete from populated list' => [[2, 3], 3, 1],
        ];
    }

    /**
     * @param array<int> $data
     * @param int|null $expectedValue
     * @param int $expectedLength
     * @return void
     */
    #[DataProvider('deleteNodeAtTailProvider')]
    public function testDeleteNodeAtTail(
        array $data,
        ?int $expectedValue,
        int $expectedLength,
    ): void {
        $actualList = new SortedLinkedList($data);

        $actualNode = $actualList->deleteAtTail();

        $this->assertEquals($expectedValue, $actualNode?->getValue());
        $this->assertEquals($expectedLength, $actualList->getLength());
    }

    /**
     * @return void
     */
    public function testClearList(): void
    {
        $actualList = new SortedLinkedList([2, 3]);

        $actualList->clear();

        $this->assertEquals('', $actualList);
        $this->assertEquals(0, $actualList->getLength());
    }
}

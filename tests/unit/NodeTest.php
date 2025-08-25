<?php

declare(strict_types=1);

use App\Exceptions\EmptyValueException;
use App\SortedLinkedList\Node;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NodeTest extends TestCase
{
    /**
     * @return void
     */
    public function testEmptyValue(): void
    {
        $this->expectException(EmptyValueException::class);

        new Node('');
    }

    /**
     * @return array<string, (int|string)[]>
     */
    public static function validValueProvider(): array
    {
        return [
            'integer (falsy)' => [0],
            'integer (truthy)' => [2],
            'string (falsy)' => ['0'],
            'string (truthy)' => ['2'],
        ];
    }

    /**
     * @param int|string $actualValue
     * @return void
     */
    #[DataProvider('validValueProvider')]
    public function testValidValue(int|string $actualValue): void
    {
        $this->expectNotToPerformAssertions();

        new Node($actualValue);
    }

    /**
     * @return array<string, (bool|int|float|int[]|object|null)[]>
     */
    public static function invalidValueProvider(): array
    {
        return [
            'null' => [null],
            'boolean' => [true],
            'float' => [0.1],
            'array' => [[1]],
            'object' => [(object) [1]],
        ];
    }

    /**
     * @param mixed $actualValue
     * @return void
     */
    #[DataProvider('invalidValueProvider')]
    public function testInvalidValue(mixed $actualValue): void
    {
        $this->expectException(TypeError::class);

        new Node($actualValue);
    }

    /**
     * @return void
     */
    public function testGetValue(): void
    {
        $expectedValue = 2;
        $node = new Node($expectedValue);

        $this->assertEquals($expectedValue, $node->getValue());
    }

    /**
     * @return void
     */
    public function testNextNodeFromConstructor(): void
    {
        $expectedNode = new Node(3);
        $nodeCurrent = new Node(2, $expectedNode);

        $this->assertSame($expectedNode, $nodeCurrent->getNext());
    }

    /**
     * @return void
     */
    public function testGetNext(): void
    {
        $expectedValue = 3;
        $nodeNext = new Node($expectedValue);
        $nodeCurrent = new Node(2, $nodeNext);

        $this->assertEquals($expectedValue, $nodeCurrent->getNext()->getValue());
    }
}

<?php

require __DIR__ . '/vendor/autoload.php';

use App\SortedLinkedList\SortedLinkedList;

/**
 * Prints status of lists.
 *
 * Includes clone (if available) and main list.
 *
 * @param SortedLinkedList $sortedLinkedList
 * @param SortedLinkedList|null $clone
 * @return void
 */
function printStatus(SortedLinkedList $sortedLinkedList, ?SortedLinkedList $clone = null): void
{
    $lists = [
        'Clone' => $clone,
        'Nodes' => $sortedLinkedList,
    ];
    foreach ($lists as $label => $list) {
        if ($list !== null) {
            $values = ltrim("{$list} ");
            echo "{$label}:  {$values}({$list->getLength()})" . PHP_EOL;
        }
    }
}

/**
 * Show value prompt and read command line input.
 *
 * @return int|string|null
 */
function promptValue(): int|string|null
{
    echo 'Enter value: ';
    $handle = fopen('php://stdin', 'r');
    try {
        while (($value = fgets($handle)) !== false) {
            echo PHP_EOL;
            return is_numeric($value)
                ? (int) $value
                : trim($value);
        }
    } finally {
        fclose($handle);
    }

    return null;
}

/**
 * Show menu prompt and read command line input.
 *
 * @return string|null
 */
function promptMenu(): string|null
{
    echo <<<MENU

    Exists           [e]
    Find             [f]
    Insert           [i]
    Clone            [o]
    Delete           [d]
    Delete at index  [n]
    Delete at head   [h]
    Delete at tail   [t]
    Clear            [c]
    Quit             [q]

    Choose option: \0
    MENU;
    $handle = fopen('php://stdin', 'r');
    try {
        while (($value = fgetc($handle)) !== false) {
            return strtolower($value);
        }
    } finally {
        fclose($handle);
    }

    return null;
}

// main
echo 'SortedLinkedList Demo' . PHP_EOL . PHP_EOL;
$data = array_slice($argv, 1);
echo 'Inital: ' . implode(', ', $data) . ' (' . count($data) . ')' . PHP_EOL;
$sortedLinkedList = new SortedLinkedList($data);
$clone = null;
printStatus($sortedLinkedList, $clone);
$choice = null;
while ($choice !== 'q') {
    $choice = promptMenu($sortedLinkedList);
    switch ($choice) {
        case 'e':
            $value = promptValue();
            $has = $sortedLinkedList->has($value)
                ? "exists"
                : "does not exist";
            echo "Value `{$value}` {$has}" . PHP_EOL;
            break;
        case 'f':
            $value = promptValue();
            $node = $sortedLinkedList->find($value);
            echo var_export($node, true) . PHP_EOL;
            break;
        case 'i':
            $value = promptValue();
            $sortedLinkedList->insert($value);
            break;
        case 'o':
            echo PHP_EOL;
            $clone = $sortedLinkedList->clone();
            echo 'Clone stored' . PHP_EOL;
            break;
        case 'd':
            $value = promptValue();
            $node = $sortedLinkedList->delete($value);
            echo var_export($node, true) . PHP_EOL;
            break;
        case 'n':
            $value = promptValue();
            if (!is_numeric($value)) {
                break;
            }
            $node = $sortedLinkedList->deleteAtIndex($value);
            echo var_export($node, true) . PHP_EOL;
            break;
        case 'h':
            echo PHP_EOL;
            $node = $sortedLinkedList->deleteAtHead();
            echo var_export($node, true) . PHP_EOL;
            break;
        case 't':
            echo PHP_EOL;
            $node = $sortedLinkedList->deleteAtTail();
            echo var_export($node, true) . PHP_EOL;
            break;
        case 'c':
            echo PHP_EOL;
            $sortedLinkedList->clear();
            break;
        case 'q':
            echo PHP_EOL . 'Bye!' . PHP_EOL;
            break 2;
        default:
    }
    echo PHP_EOL;
    printStatus($sortedLinkedList, $clone);
}

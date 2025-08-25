# Shipmonk Interview 1: Take-home Task

## Description

This implements `SortedLinkedList`, a singly-linked list that accepts integers and strings.

## Usage

To begin, run:

```shell
composer install
```

To interactively execute script, run:

```shell
php index.php
```

Alternatively, to initialize list with data, you can pass in parameters:

```shell
php index.php q w e r t y 4 2
```

The current state of the list will be printed along with a menu.  Interact with the list by choosing the menu option and pushing <kbd>ENTER</kbd>.

If the menu selection requires additional input, you will receive an additional prompt for a value.  Enter a value, then push <kbd>ENTER</kbd>.

After interacting with a list, a message and/or result will be shown.  Continue interacting with the list as needed.

## Static Analysis

Static analysis is included.  It is configured to automatically analyze `/src` and `/tests` at the most strict setting.

To analyze, run:

```script
vendor/bin/phpstan analyze
```

## Tests

Tests are included.  To test, run:

```script
vendor/bin/phpunit tests
```

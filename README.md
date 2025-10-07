# My Sorted Linked List #

## Usage ##
```
$mySortedLinkedList = new SortedLinkedList();

$mySortedLinkedList->add(1); // Add new element to the list and sort it
$mySortedLinkedList->remove(); // Remove first element from the list
$mySortedLinkedList->contains(1); // Check if the list contains the value

$mySortedLinkedList->getHead(); // Get first element from the list
$mySortedLinkedList->getTail(); // Get last element from the list
```

## Run tests ##
```
vendor/bin/phpunit tests
```

## Run PHPStan check ##
```
vendor/bin/phpstan analyse
```

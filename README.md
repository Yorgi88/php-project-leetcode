- Here, we are going to look at some data structures in php
- just some concepts and questions to build up our memory muscles for the
- upcoming project we wanna build

- we'll look at hashmaps, queues, random collision checks
- and rate-limiting using sliding windows

- > what's an hashmap?
-> An hashmap (also called a dictionary or in our case an associative array)
- is a data structure for storing key - value pairs
- think of it as an actual dictionary, you look up a particular word(key)
- and you get the meaning of the word(value)
- 
- An hashmap has o(1) lookup -> why is it so fast?
- having a key, enables quick look-ups in a program
- unlike arrays, where you have to search each elem or go through them
- in order to find what you're looking for or what you wanna use

- > what's a queue?
- just know it follows the FIFO approach

- > Explaining leetcode 933: Number of recent calls 
- You are expected to only keep the ping or requests of the last three seconds
- anything else should be filtered out or deleted
- this makes use of sliding window and queues

[] - > empty queue
1 comes in , 1 - 3000 = -2999
1 < -2999 - False -> add one to the queue
[1]

-next, 100ms ping, 100 - 3000 = -2900
1 < -2900 : False , add it to the queue

- next, 3001 = 3001 - 3000 = 1
- 1 < 1: False, add it to queue
[1,100,3001]

next, 3002
3002 - 3000 = 2
1 < 2: True
add it to the queue, 
pop the last value -> we no longer need the 1
- new value of queue = [100, 3001, 3002]

- Next, we looking at leetcode 1497
- making file names unique --see the code

-> What are we trying to achieve ?
- look at this array: 
- ["kaido", "gta", "pubg", "gta", "pubg", "codm", "pubg", "pubg", "kaido"]

- you can see some duplicates right?
-> what we trying to accomplish is a unique file namin
-> so for example -> kaido, kaido
- these are same, we must try to make them unique
- so we say kaido, kaido(1) -> these are already unique
kaido is different from kaido(1)

- so the code written just depicts that -- see code

- in the code, $used[] means the names are already used
- kaido is already used, so we move to the next elem 'gta' - already used
- move to the next, 'pubg' , already used,
- move to the next, elem 'gta' we have a gta that's already used earlier
- > so we make this second 'gta' unique by adding a num tag beside it -> starts from 1
 - so the second gta becomes gta(1) -> which is already marked as used
 -  and on and on it goes
 - add the final result to the $result[] array

 - NEXT, moving to the final question
 - > Explaining leetcode 380: insert, delete and getRandom operation

 - We need to design our code to support three operations:
 - insert, delete, getRandom
 - insert in a value, eg 1, if 1 was already inserted previously, return false
 - delete data if it exists in the set, if not, return false
 - get a random num or elem that's in the set

 -> we gonna make use of hashmap and array for this to work
 -> hashmaps can efficiently handle insert and delete at o(1) time
 - array can handle get random and insert, at o(1) time but not delete

- The secret sauce for O(1) deletion:

- Find the index of the element to delete (using the HashMap).
- Swap it with the last element in the array.
- Pop the last element (O(1)).
- Update the HashMap for the swapped element.

- for example: list = [10, 20, 30, 40]
indexMap = {10: 0, 20: 1, 30: 2, 40: 3}
- we want to delete 20 in the array which is at index 1
- we swap it with the last elem in the array which is 40
- then, we pop() -> final [10,40,30]
- update the indexMap accordingly top
- indexMap = {10: 0, 40: 1, 30: 2}
- so for the code, we need to keep track of two things
- 1: the array, and the set

-- see the code...


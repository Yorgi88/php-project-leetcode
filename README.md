- Here, we are going to look at some data structures in php
- just some concepts and  questions to build up our memory muscles for the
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


<?php

return [
    'questions' => [
        [
            'id' => 1,
            'topic' => 'basics',
            'title' => 'What is Python and what are its main features?',
            'answer' => <<<'HTML'
<p><strong>Python</strong> is a high-level general-purpose programming language focused on readability and fast development.</p>
<ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
  <li>Interpreted execution</li>
  <li>Dynamic typing</li>
  <li>Automatic memory management</li>
  <li>Supports OOP, procedural, and functional styles</li>
  <li>Large standard library and ecosystem</li>
</ul>
HTML,
            'tags' => ['Python', 'Basics'],
        ],
        [
            'id' => 2,
            'topic' => 'basics',
            'title' => 'What built-in data types does Python provide?',
            'answer' => <<<'HTML'
<p>Common Python types include <strong>int</strong>, <strong>float</strong>, <strong>complex</strong>, <strong>str</strong>, <strong>bool</strong>, <strong>list</strong>, <strong>tuple</strong>, <strong>set</strong>, <strong>dict</strong>, and <strong>NoneType</strong>.</p>
<div class="code-block">value = 42          # int
price = 3.14       # float
name = "Ada"       # str
items = [1, 2, 3]  # list</div>
HTML,
            'tags' => ['Data types', 'Basics'],
        ],
        [
            'id' => 3,
            'topic' => 'basics',
            'title' => 'What is the difference between a list and a tuple?',
            'answer' => <<<'HTML'
<p><strong>List</strong> is mutable, while <strong>tuple</strong> is immutable.</p>
<ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
  <li>Lists use <code>[]</code> and can be changed</li>
  <li>Tuples use <code>()</code> and cannot be changed after creation</li>
  <li>Tuples are often smaller and can be used as dictionary keys if their items are hashable</li>
</ul>
HTML,
            'tags' => ['Collections', 'Basics'],
        ],
        [
            'id' => 4,
            'topic' => 'functions',
            'title' => 'What is a function in Python and how do you define one?',
            'answer' => <<<'HTML'
<p>A <strong>function</strong> is a reusable named block of code created with <code>def</code>.</p>
<div class="code-block">def greet(name):
    return f"Hello, {name}!"

print(greet("Anna"))</div>
<p>Functions improve readability and reduce duplication.</p>
HTML,
            'tags' => ['Functions', 'Basics'],
        ],
        [
            'id' => 5,
            'topic' => 'functions',
            'title' => 'What are *args and **kwargs?',
            'answer' => <<<'HTML'
<p><strong>*args</strong> collects extra positional arguments into a tuple. <strong>**kwargs</strong> collects extra named arguments into a dictionary.</p>
<div class="code-block">def demo(*args, **kwargs):
    return args, kwargs

print(demo(1, 2, name="Ada"))</div>
HTML,
            'tags' => ['Functions', 'Advanced'],
        ],
        [
            'id' => 6,
            'topic' => 'oop',
            'title' => 'What are classes and objects in Python?',
            'answer' => <<<'HTML'
<p>A <strong>class</strong> is a blueprint. An <strong>object</strong> is an instance created from that class.</p>
<div class="code-block">class Dog:
    def __init__(self, name):
        self.name = name

dog = Dog("Bob")
print(dog.name)</div>
HTML,
            'tags' => ['OOP', 'Classes'],
        ],
        [
            'id' => 7,
            'topic' => 'oop',
            'title' => 'What is inheritance and how does it work in Python?',
            'answer' => <<<'HTML'
<p><strong>Inheritance</strong> lets a child class reuse behavior from a parent class.</p>
<div class="code-block">class Animal:
    def speak(self):
        return "sound"

class Dog(Animal):
    def speak(self):
        return "woof"</div>
<p>Use <code>super()</code> when you want to call parent logic.</p>
HTML,
            'tags' => ['OOP', 'Inheritance'],
        ],
        [
            'id' => 8,
            'topic' => 'oop',
            'title' => 'What is encapsulation in Python?',
            'answer' => <<<'HTML'
<p><strong>Encapsulation</strong> means hiding implementation details behind a clean interface.</p>
<p>Python commonly uses naming conventions like <code>_name</code> and <code>__name</code>.</p>
<div class="code-block">class Account:
    def __init__(self, balance):
        self.__balance = balance</div>
HTML,
            'tags' => ['OOP', 'Encapsulation'],
        ],
        [
            'id' => 9,
            'topic' => 'basics',
            'title' => 'What is the difference between set and frozenset?',
            'answer' => <<<'HTML'
<p><strong>set</strong> is mutable, <strong>frozenset</strong> is immutable.</p>
<div class="code-block">colors = {"red", "green"}
frozen = frozenset([1, 2, 3])</div>
<p>Use <code>frozenset</code> when you need a hashable set-like value.</p>
HTML,
            'tags' => ['Collections', 'Basics'],
        ],
        [
            'id' => 10,
            'topic' => 'basics',
            'title' => 'What is a dictionary and how does it work?',
            'answer' => <<<'HTML'
<p>A <strong>dictionary</strong> stores key-value pairs and is implemented as a hash table.</p>
<div class="code-block">user = {"name": "Anna", "age": 25}
print(user["name"])
print(user.get("email"))</div>
HTML,
            'tags' => ['Dictionaries', 'Basics'],
        ],
        [
            'id' => 11,
            'topic' => 'basics',
            'title' => 'What are mutable and immutable types?',
            'answer' => <<<'HTML'
<p><strong>Immutable</strong>: int, float, bool, str, tuple, frozenset.</p>
<p><strong>Mutable</strong>: list, dict, set.</p>
<p>With immutable values, "changes" create a new object instead of modifying the old one.</p>
HTML,
            'tags' => ['Data types', 'Basics'],
        ],
        [
            'id' => 12,
            'topic' => 'basics',
            'title' => 'How do indexing and slicing work in Python?',
            'answer' => <<<'HTML'
<p>Indexing accesses one item. Slicing returns a range.</p>
<div class="code-block">text = "Python"
print(text[0])   # P
print(text[-1])  # n

nums = [0, 1, 2, 3, 4]
print(nums[1:4])</div>
HTML,
            'tags' => ['Indexing', 'Basics'],
        ],
        [
            'id' => 13,
            'topic' => 'basics',
            'title' => 'What are f-strings and how do they compare to other formatting styles?',
            'answer' => <<<'HTML'
<p><strong>f-strings</strong> are a readable and fast way to format strings in Python 3.6+.</p>
<div class="code-block">name = "Anna"
age = 25
print(f"Hello, {name}. You are {age}.")</div>
<p>Older options are <code>.format()</code> and the <code>%</code> operator.</p>
HTML,
            'tags' => ['Formatting', 'Basics'],
        ],
        [
            'id' => 14,
            'topic' => 'basics',
            'title' => 'How do if / elif / else statements work?',
            'answer' => <<<'HTML'
<p>Conditional branches run different code depending on a boolean expression.</p>
<div class="code-block">age = 18

if age < 13:
    print("Child")
elif age < 18:
    print("Teen")
else:
    print("Adult")</div>
HTML,
            'tags' => ['Conditions', 'Basics'],
        ],
        [
            'id' => 15,
            'topic' => 'basics',
            'title' => 'What loops exist in Python and how are they different?',
            'answer' => <<<'HTML'
<p><strong>for</strong> iterates over items. <strong>while</strong> repeats while a condition is true.</p>
<div class="code-block">for i in range(3):
    print(i)

count = 0
while count < 3:
    count += 1</div>
HTML,
            'tags' => ['Loops', 'Basics'],
        ],
        [
            'id' => 16,
            'topic' => 'functions',
            'title' => 'How do default function arguments work?',
            'answer' => <<<'HTML'
<p>Default values are used when the caller does not provide that argument.</p>
<div class="code-block">def power(base, exponent=2):
    return base ** exponent

print(power(3))    # 9
print(power(3, 3)) # 27</div>
HTML,
            'tags' => ['Functions', 'Basics'],
        ],
        [
            'id' => 17,
            'topic' => 'functions',
            'title' => 'What is a lambda function?',
            'answer' => <<<'HTML'
<p><strong>lambda</strong> creates a short anonymous function.</p>
<div class="code-block">square = lambda x: x ** 2
print(square(5))

numbers = [1, 2, 3]
print(list(map(lambda x: x * 2, numbers)))</div>
HTML,
            'tags' => ['Functions', 'Advanced'],
        ],
        [
            'id' => 18,
            'topic' => 'basics',
            'title' => 'What are variable scopes in Python (LEGB)?',
            'answer' => <<<'HTML'
<p><strong>LEGB</strong> stands for Local, Enclosing, Global, Built-in.</p>
<p>Python resolves names by searching in that order.</p>
<div class="code-block">x = "global"

def outer():
    x = "enclosing"
    def inner():
        print(x)</div>
HTML,
            'tags' => ['Scope', 'Basics'],
        ],
        [
            'id' => 19,
            'topic' => 'basics',
            'title' => 'What is a list comprehension?',
            'answer' => <<<'HTML'
<p>A <strong>list comprehension</strong> is a compact way to build a list.</p>
<div class="code-block">squares = [x ** 2 for x in range(6)]
evens = [x for x in range(10) if x % 2 == 0]</div>
HTML,
            'tags' => ['Comprehensions', 'Basics'],
        ],
        [
            'id' => 20,
            'topic' => 'basics',
            'title' => 'What are generators and how are they different from lists?',
            'answer' => <<<'HTML'
<p><strong>Generators</strong> yield values one at a time and are memory efficient.</p>
<div class="code-block">def count_up_to(n):
    i = 1
    while i <= n:
        yield i
        i += 1</div>
<p>Unlike lists, generators are lazy and usually consumed once.</p>
HTML,
            'tags' => ['Generators', 'Advanced'],
        ],
        [
            'id' => 21,
            'topic' => 'functions',
            'title' => 'How do map, filter, and zip work?',
            'answer' => <<<'HTML'
<p><code>map</code> transforms items, <code>filter</code> keeps matching items, and <code>zip</code> combines iterables.</p>
<div class="code-block">numbers = [1, 2, 3]
print(list(map(lambda x: x * 2, numbers)))
print(list(filter(lambda x: x > 1, numbers)))
print(list(zip(["A", "B"], [1, 2])))</div>
HTML,
            'tags' => ['Built-in functions', 'Advanced'],
        ],
        [
            'id' => 22,
            'topic' => 'basics',
            'title' => 'What is unpacking in Python?',
            'answer' => <<<'HTML'
<p>Unpacking assigns items from an iterable to variables.</p>
<div class="code-block">a, b, c = [1, 2, 3]
first, *rest = [1, 2, 3, 4]

data = ["Anna", 25]
print(data)</div>
HTML,
            'tags' => ['Unpacking', 'Basics'],
        ],
        [
            'id' => 23,
            'topic' => 'basics',
            'title' => 'How does exception handling work in Python?',
            'answer' => <<<'HTML'
<p>Use <code>try</code>, <code>except</code>, <code>else</code>, and <code>finally</code> to handle runtime errors safely.</p>
<div class="code-block">try:
    result = 10 / 0
except ZeroDivisionError:
    print("Division by zero")
finally:
    print("Done")</div>
HTML,
            'tags' => ['Exceptions', 'Basics'],
        ],
        [
            'id' => 24,
            'topic' => 'oop',
            'title' => 'How do classes and objects help structure code?',
            'answer' => <<<'HTML'
<p>They group state and behavior together, which makes code easier to extend and reason about.</p>
<div class="code-block">class User:
    def __init__(self, name):
        self.name = name</div>
HTML,
            'tags' => ['OOP', 'Classes'],
        ],
        [
            'id' => 25,
            'topic' => 'oop',
            'title' => 'What is polymorphism in Python?',
            'answer' => <<<'HTML'
<p><strong>Polymorphism</strong> means different objects can respond to the same method name in their own way.</p>
<div class="code-block">class Cat:
    def speak(self):
        return "meow"

class Dog:
    def speak(self):
        return "woof"</div>
HTML,
            'tags' => ['OOP', 'Polymorphism'],
        ],
        [
            'id' => 26,
            'topic' => 'oop',
            'title' => 'What are class methods and static methods?',
            'answer' => <<<'HTML'
<p><code>@classmethod</code> receives <code>cls</code>. <code>@staticmethod</code> receives neither <code>self</code> nor <code>cls</code>.</p>
<div class="code-block">class User:
    @classmethod
    def from_string(cls, value):
        return cls()

class Math:
    @staticmethod
    def is_even(n):
        return n % 2 == 0</div>
HTML,
            'tags' => ['OOP', 'Methods'],
        ],
        [
            'id' => 27,
            'topic' => 'oop',
            'title' => 'What are magic methods in Python?',
            'answer' => <<<'HTML'
<p><strong>Magic methods</strong> define behavior for built-in operations like printing, indexing, addition, or length.</p>
<div class="code-block">class Product:
    def __str__(self):
        return "Readable text"

    def __repr__(self):
        return "Debug text"</div>
HTML,
            'tags' => ['OOP', 'Magic methods'],
        ],
        [
            'id' => 28,
            'topic' => 'functions',
            'title' => 'What are decorators and how do they work?',
            'answer' => <<<'HTML'
<p>A <strong>decorator</strong> wraps a function and extends its behavior without changing the original function body.</p>
<div class="code-block">def log_call(func):
    def wrapper(*args, **kwargs):
        print(func.__name__)
        return func(*args, **kwargs)
    return wrapper</div>
HTML,
            'tags' => ['Functions', 'Advanced'],
        ],
        [
            'id' => 29,
            'topic' => 'oop',
            'title' => 'What are abstract classes and why are they useful?',
            'answer' => <<<'HTML'
<p>An <strong>abstract class</strong> defines an interface that child classes must implement.</p>
<div class="code-block">from abc import ABC, abstractmethod

class Shape(ABC):
    @abstractmethod
    def area(self):
        pass</div>
HTML,
            'tags' => ['OOP', 'Abstraction'],
        ],
        [
            'id' => 30,
            'topic' => 'basics',
            'title' => 'How does importing modules work in Python?',
            'answer' => <<<'HTML'
<p>You can import a whole module, selected objects, or use an alias.</p>
<div class="code-block">import math
from math import sqrt
import datetime as dt</div>
<p><code>if __name__ == "__main__"</code> helps separate import behavior from direct execution.</p>
HTML,
            'tags' => ['Modules', 'Basics'],
        ],
        [
            'id' => 31,
            'topic' => 'basics',
            'title' => 'What is a virtual environment and why is it important?',
            'answer' => <<<'HTML'
<p>A <strong>virtual environment</strong> isolates project dependencies.</p>
<div class="code-block">python -m venv venv
source venv/bin/activate
pip install requests</div>
<p>It prevents package conflicts between projects.</p>
HTML,
            'tags' => ['Environment', 'Tools'],
        ],
        [
            'id' => 32,
            'topic' => 'basics',
            'title' => 'How do you work with JSON in Python?',
            'answer' => <<<'HTML'
<p>The <code>json</code> module serializes Python objects to JSON and parses JSON back into Python objects.</p>
<div class="code-block">import json

data = {"name": "Anna"}
text = json.dumps(data)
parsed = json.loads(text)</div>
HTML,
            'tags' => ['JSON', 'Tools'],
        ],
        [
            'id' => 33,
            'topic' => 'basics',
            'title' => 'What are type hints in Python?',
            'answer' => <<<'HTML'
<p><strong>Type hints</strong> describe expected argument and return types.</p>
<div class="code-block">def greet(name: str) -> str:
    return f"Hello, {name}"</div>
<p>They are mainly for readability, tooling, and static analysis.</p>
HTML,
            'tags' => ['Typing', 'Advanced'],
        ],
        [
            'id' => 34,
            'topic' => 'basics',
            'title' => 'What is the difference between shallow and deep copy?',
            'answer' => <<<'HTML'
<p><strong>Shallow copy</strong> copies the outer object only. <strong>Deep copy</strong> recursively copies nested objects too.</p>
<div class="code-block">import copy
shallow = copy.copy(data)
deep = copy.deepcopy(data)</div>
HTML,
            'tags' => ['Copying', 'Advanced'],
        ],
        [
            'id' => 35,
            'topic' => 'basics',
            'title' => 'What are iterators and the iteration protocol?',
            'answer' => <<<'HTML'
<p>An <strong>iterator</strong> implements <code>__iter__()</code> and <code>__next__()</code>.</p>
<div class="code-block">class Countdown:
    def __iter__(self):
        return self

    def __next__(self):
        raise StopIteration</div>
HTML,
            'tags' => ['Iterators', 'Advanced'],
        ],
        [
            'id' => 36,
            'topic' => 'basics',
            'title' => 'What is the difference between is and ==?',
            'answer' => <<<'HTML'
<p><code>==</code> compares values. <code>is</code> compares object identity.</p>
<div class="code-block">a = [1, 2]
b = [1, 2]
print(a == b)  # True
print(a is b)  # False</div>
<p>Use <code>is</code> mostly for <code>None</code>.</p>
HTML,
            'tags' => ['Comparison', 'Basics'],
        ],
        [
            'id' => 37,
            'topic' => 'basics',
            'title' => 'What is a context manager and how does with work?',
            'answer' => <<<'HTML'
<p>A <strong>context manager</strong> sets up and cleans up resources automatically.</p>
<div class="code-block">with open("data.txt") as file:
    content = file.read()</div>
<p>Common examples are files, locks, and database connections.</p>
HTML,
            'tags' => ['Context managers', 'Advanced'],
        ],
        [
            'id' => 38,
            'topic' => 'basics',
            'title' => 'What is the difference between multithreading and multiprocessing?',
            'answer' => <<<'HTML'
<p><strong>Multithreading</strong> shares memory in one process and is useful for I/O tasks.</p>
<p><strong>Multiprocessing</strong> runs separate processes and is better for CPU-bound work.</p>
<p>In CPython, the GIL limits true parallel execution of Python bytecode in threads.</p>
HTML,
            'tags' => ['Concurrency', 'Advanced'],
        ],
        [
            'id' => 39,
            'topic' => 'functions',
            'title' => 'How do closures work in Python?',
            'answer' => <<<'HTML'
<p>A <strong>closure</strong> is a function that remembers variables from its enclosing scope.</p>
<div class="code-block">def outer(x):
    def inner(y):
        return x + y
    return inner</div>
HTML,
            'tags' => ['Functions', 'Advanced'],
        ],
        [
            'id' => 40,
            'topic' => 'oop',
            'title' => 'What is composition and how is it different from inheritance?',
            'answer' => <<<'HTML'
<p><strong>Composition</strong> builds objects from other objects. <strong>Inheritance</strong> models an "is-a" relationship.</p>
<p>Composition is often more flexible because it reduces tight coupling between classes.</p>
<div class="code-block">class Engine:
    pass

class Car:
    def __init__(self):
        self.engine = Engine()</div>
HTML,
            'tags' => ['OOP', 'Design'],
        ],
    ],
];

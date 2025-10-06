# TinyLang Language Specification

## Overview

TinyLang - це проста мова програмування для навчальних цілей. Мова підтримує змінні, арифметичні операції, умовні конструкції, цикли та функції.

## Lexical Structure

### Comments

Коментарі починаються з символу `#` і продовжуються до кінця рядка:

```tinylang
# Це коментар
print "Hello" # Коментар після коду
```

### Identifiers

Ідентифікатори (імена змінних та функцій) повинні:
- Починатися з літери або підкреслення `_`
- Містити літери, цифри та підкреслення
- Бути чутливими до регістру

```tinylang
set myVariable = 10
set _private = 20
set counter1 = 5
```

### Keywords

Зарезервовані ключові слова:
- `set` - оголошення змінної
- `print` - вивід значення
- `if` - умовна конструкція
- `then` - блок "then" в if
- `else` - блок "else" в if
- `end` - кінець блоку
- `while` - цикл while
- `do` - блок виконання циклу
- `for` - цикл for (зарезервовано)
- `func` - оголошення функції
- `return` - повернення значення з функції

### Literals

#### Numbers
Підтримуються цілі та дробові числа:
```tinylang
set integer = 42
set float = 3.14
set negative = -10
```

#### Strings
Рядки оточуються подвійними лапками:
```tinylang
set message = "Hello, World!"
set empty = ""
set escaped = "He said \"Hi\""
```

### Operators

#### Arithmetic Operators
- `+` - додавання
- `-` - віднімання
- `*` - множення
- `/` - ділення

#### Comparison Operators
- `==` - дорівнює
- `!=` - не дорівнює
- `<` - менше
- `<=` - менше або дорівнює
- `>` - більше
- `>=` - більше або дорівнює

#### Assignment
- `=` - присвоєння значення

### Punctuation
- `(` `)` - дужки для виразів та параметрів
- `,` - роздільник параметрів

## Syntax

### Variable Declaration

```tinylang
set variable_name = expression
```

Приклади:
```tinylang
set x = 10
set y = x + 5
set name = "Alice"
set result = x * y
```

### Print Statement

```tinylang
print expression
```

Приклади:
```tinylang
print "Hello"
print 42
print x + y
print name
```

### Expressions

#### Operator Precedence (від вищого до нижчого)
1. Parentheses `()`
2. Multiplication `*`, Division `/`
3. Addition `+`, Subtraction `-`
4. Comparison `==`, `!=`, `<`, `<=`, `>`, `>=`

Приклади:
```tinylang
set result = 2 + 3 * 4        # 14
set result = (2 + 3) * 4      # 20
set check = x > 10            # true or false
set complex = (a + b) * c / d
```

### Conditional Statements

```tinylang
if condition then
    statements
end

if condition then
    statements
else
    statements
end
```

Приклади:
```tinylang
if x > 10 then
    print "x is greater than 10"
end

if score >= 60 then
    print "Passed"
else
    print "Failed"
end
```

### While Loops

```tinylang
while condition do
    statements
end
```

Приклад:
```tinylang
set counter = 0
while counter < 10 do
    print counter
    set counter = counter + 1
end
```

### Functions

#### Function Declaration

```tinylang
func function_name(param1, param2, ...)
    statements
    return expression
end
```

#### Function Call

```tinylang
result = function_name(arg1, arg2, ...)
```

Приклади:
```tinylang
# Оголошення функції
func add(a, b)
    return a + b
end

# Виклик функції
set sum = add(5, 3)
print sum  # 8

# Рекурсивна функція
func factorial(n)
    if n <= 1 then
        return 1
    else
        return n * factorial(n - 1)
    end
end

set result = factorial(5)
print result  # 120
```

## Type System

TinyLang - динамічно типізована мова. Типи визначаються під час виконання:

- **Number** - числа (integer та float)
- **String** - рядки
- **Boolean** - булеві значення (результат порівнянь)

### Type Coercion

Автоматичне перетворення типів:
```tinylang
set x = 5 + 3.14      # Number + Number = Number (8.14)
set y = "Hello" == 5  # Boolean (false)
```

## Grammar (BNF Notation)

```bnf
<program>      ::= <statement>*

<statement>    ::= <set-stmt>
                 | <print-stmt>
                 | <if-stmt>
                 | <while-stmt>
                 | <func-stmt>
                 | <return-stmt>

<set-stmt>     ::= "set" <identifier> "=" <expression>

<print-stmt>   ::= "print" <expression>

<if-stmt>      ::= "if" <expression> "then" <statement>*
                   ["else" <statement>*] "end"

<while-stmt>   ::= "while" <expression> "do" <statement>* "end"

<func-stmt>    ::= "func" <identifier> "(" [<params>] ")"
                   <statement>* "end"

<return-stmt>  ::= "return" <expression>

<params>       ::= <identifier> ["," <identifier>]*

<expression>   ::= <comparison>

<comparison>   ::= <additive> [<comp-op> <additive>]*

<comp-op>      ::= "==" | "!=" | "<" | "<=" | ">" | ">="

<additive>     ::= <multiplicative> [<add-op> <multiplicative>]*

<add-op>       ::= "+" | "-"

<multiplicative> ::= <primary> [<mul-op> <primary>]*

<mul-op>       ::= "*" | "/"

<primary>      ::= <number>
                 | <string>
                 | <identifier>
                 | <call>
                 | "(" <expression> ")"

<call>         ::= <identifier> "(" [<args>] ")"

<args>         ::= <expression> ["," <expression>]*

<identifier>   ::= [a-zA-Z_][a-zA-Z0-9_]*

<number>       ::= [0-9]+ ["." [0-9]+]?

<string>       ::= '"' [^"]* '"'
```

## Semantic Rules

### Variable Scope

- Глобальні змінні доступні у всій програмі
- Параметри функцій є локальними для функції
- Після виконання функції локальні змінні знищуються
- Глобальні змінні відновлюються після виходу з функції

```tinylang
set global = 10

func test(param)
    set local = 20
    print global  # 10 (доступна)
    print param   # значення параметра
    print local   # 20
end

test(5)
# print local  # Помилка: local не існує тут
```

### Function Calls

- Аргументи передаються за значенням
- Кількість аргументів повинна відповідати кількості параметрів
- Функція може викликати саму себе (рекурсія)

### Error Conditions

- Використання неоголошеної змінної
- Виклик неоголошеної функції
- Невідповідність кількості аргументів
- Ділення на нуль
- Некоректний синтаксис

## Examples

### Приклад 1: Hello World

```tinylang
print "Hello, World!"
```

### Приклад 2: Arithmetic

```tinylang
set a = 10
set b = 20
set sum = a + b
print sum
```

### Приклад 3: Fibonacci

```tinylang
func fibonacci(n)
    if n <= 1 then
        return n
    else
        return fibonacci(n - 1) + fibonacci(n - 2)
    end
end

set i = 0
while i < 10 do
    print fibonacci(i)
    set i = i + 1
end
```

### Приклад 4: Factorial

```tinylang
func factorial(n)
    if n <= 1 then
        return 1
    else
        return n * factorial(n - 1)
    end
end

set result = factorial(5)
print result  # 120
```

## Limitations

- Немає підтримки масивів
- Немає підтримки об'єктів/структур
- Немає обробки помилок (try/catch)
- Немає модульної системи (import/export)
- Один тип числа (не розрізняються int та float на рівні мови)
- Функції не є об'єктами першого класу
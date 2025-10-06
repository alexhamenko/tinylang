# TinyLang API Documentation

## Overview

Ця документація описує публічні API всіх класів TinyLang інтерпретатора.

---

## TinyLang (Facade)

**Location:** `src/TinyLang.php`

Головний клас-фасад для роботи з TinyLang інтерпретатором.

### Constructor

```php
public function __construct(bool $debug = false)
```

**Parameters:**
- `$debug` (bool) - Увімкнути режим налагодження. За замовчуванням `false`.

**Example:**
```php
$tinyLang = new TinyLang();           // Production mode
$tinyLangDebug = new TinyLang(true);  // Debug mode
```

### Methods

#### run()

```php
public function run(string $code): void
```

Виконує TinyLang код з рядка.

**Parameters:**
- `$code` (string) - Вихідний код TinyLang

**Returns:** void

**Throws:** `\Exception` якщо виникає помилка під час лексичного аналізу, парсингу або виконання

**Example:**
```php
$tinyLang = new TinyLang();
$tinyLang->run('
    set x = 10
    print x
');
```

#### runFile()

```php
public function runFile(string $filename): void
```

Виконує TinyLang код з файлу.

**Parameters:**
- `$filename` (string) - Шлях до файлу з кодом

**Returns:** void

**Throws:**
- `\Exception` якщо файл не знайдено
- `\Exception` якщо виникає помилка під час виконання

**Example:**
```php
$tinyLang = new TinyLang();
$tinyLang->runFile('examples/hello.tl');
```

#### repl()

```php
public function repl(): void
```

Запускає інтерактивний режим Read-Eval-Print Loop (REPL).

**Returns:** void

**Usage:**
- Введіть код TinyLang
- Натисніть Enter двічі для виконання
- Введіть `exit` або `quit` для виходу

**Example:**
```php
$tinyLang = new TinyLang();
$tinyLang->repl();
```

---

## Lexer (Lexical Analyzer)

**Location:** `src/Lexer/Lexer.php`

Виконує лексичний аналіз вихідного коду.

### Constructor

```php
public function __construct(string $text)
```

**Parameters:**
- `$text` (string) - Вихідний код для токенізації

**Example:**
```php
$lexer = new Lexer('set x = 10');
```

### Methods

#### tokenize()

```php
public function tokenize(): array
```

Перетворює вихідний код на масив токенів.

**Returns:** `array<Token>` - Масив об'єктів Token

**Throws:** `\Exception` якщо зустрічається некоректний символ

**Example:**
```php
$lexer = new Lexer('set x = 10');
$tokens = $lexer->tokenize();

// Result:
// [
//   Token(SET, 'set', 1, 1),
//   Token(IDENTIFIER, 'x', 1, 5),
//   Token(ASSIGN, '=', 1, 7),
//   Token(NUMBER, '10', 1, 9),
//   Token(EOF, null, 1, 11)
// ]
```

### Token Types

#### Keywords
- `SET` - ключове слово `set`
- `PRINT` - ключове слово `print`
- `IF` - ключове слово `if`
- `THEN` - ключове слово `then`
- `ELSE` - ключове слово `else`
- `END` - ключове слово `end`
- `WHILE` - ключове слово `while`
- `DO` - ключове слово `do`
- `FOR` - ключове слово `for`
- `FUNC` - ключове слово `func`
- `RETURN` - ключове слово `return`

#### Operators
- `PLUS` - оператор `+`
- `MINUS` - оператор `-`
- `MULTIPLY` - оператор `*`
- `DIVIDE` - оператор `/`
- `ASSIGN` - оператор `=`
- `EQUALS` - оператор `==`
- `NOT_EQUALS` - оператор `!=`
- `LESS` - оператор `<`
- `LESS_EQUALS` - оператор `<=`
- `GREATER` - оператор `>`
- `GREATER_EQUALS` - оператор `>=`

#### Literals and Identifiers
- `NUMBER` - числовий літерал
- `STRING` - рядковий літерал
- `IDENTIFIER` - ідентифікатор (ім'я змінної/функції)

#### Punctuation
- `LPAREN` - ліва дужка `(`
- `RPAREN` - права дужка `)`
- `COMMA` - кома `,`

#### Special
- `EOF` - кінець файлу

---

## Token

**Location:** `src/Lexer/Token.php`

Представляє один токен з вихідного коду.

### Properties

```php
public readonly string $type;      // Тип токена
public readonly mixed $value;      // Значення токена
public readonly int $line;         // Номер рядка
public readonly int $column;       // Номер колонки
```

### Constructor

```php
public function __construct(
    string $type,
    mixed $value,
    int $line,
    int $column
)
```

**Parameters:**
- `$type` (string) - Тип токена (наприклад, 'NUMBER', 'IDENTIFIER')
- `$value` (mixed) - Значення токена
- `$line` (int) - Номер рядка у вихідному коді
- `$column` (int) - Номер колонки у вихідному коді

**Example:**
```php
$token = new Token('NUMBER', '42', 1, 5);
echo $token->type;    // 'NUMBER'
echo $token->value;   // '42'
echo $token->line;    // 1
echo $token->column;  // 5
```

---

## Parser

**Location:** `src/Parser/Parser.php`

Виконує синтаксичний аналіз та побудову AST.

### Constructor

```php
public function __construct(array $tokens)
```

**Parameters:**
- `$tokens` (array) - Масив токенів від Lexer

**Example:**
```php
$lexer = new Lexer('set x = 10');
$tokens = $lexer->tokenize();
$parser = new Parser($tokens);
```

### Methods

#### parse()

```php
public function parse(): array
```

Парсить токени та повертає Abstract Syntax Tree.

**Returns:** `array` - AST у вигляді масиву statement вузлів

**Throws:** `\Exception` якщо виникає синтаксична помилка

**Example:**
```php
$parser = new Parser($tokens);
$ast = $parser->parse();

// Result for "set x = 10":
// [
//   [
//     'type' => 'set',
//     'name' => 'x',
//     'value' => [
//       'type' => 'number',
//       'value' => '10'
//     ]
//   ]
// ]
```

### AST Node Types

#### Statement Nodes

**Set Statement**
```php
[
    'type' => 'set',
    'name' => string,        // Variable name
    'value' => array         // Expression node
]
```

**Print Statement**
```php
[
    'type' => 'print',
    'value' => array         // Expression node
]
```

**If Statement**
```php
[
    'type' => 'if',
    'condition' => array,    // Expression node
    'then' => array,         // Array of statement nodes
    'else' => array          // Array of statement nodes
]
```

**While Statement**
```php
[
    'type' => 'while',
    'condition' => array,    // Expression node
    'body' => array          // Array of statement nodes
]
```

**Function Definition**
```php
[
    'type' => 'func',
    'name' => string,        // Function name
    'params' => array,       // Array of parameter names
    'body' => array          // Array of statement nodes
]
```

**Return Statement**
```php
[
    'type' => 'return',
    'value' => array         // Expression node
]
```

#### Expression Nodes

**Number Literal**
```php
[
    'type' => 'number',
    'value' => string        // Numeric value as string
]
```

**String Literal**
```php
[
    'type' => 'string',
    'value' => string        // String value
]
```

**Variable Reference**
```php
[
    'type' => 'variable',
    'name' => string         // Variable name
]
```

**Binary Operation**
```php
[
    'type' => 'binary',
    'operator' => string,    // Operator type (PLUS, MINUS, etc.)
    'left' => array,         // Left expression node
    'right' => array         // Right expression node
]
```

**Function Call**
```php
[
    'type' => 'call',
    'name' => string,        // Function name
    'args' => array          // Array of expression nodes
]
```

---

## Interpreter

**Location:** `src/Interpreter/Interpreter.php`

Виконує Abstract Syntax Tree.

### Constructor

```php
public function __construct(bool $debug = false)
```

**Parameters:**
- `$debug` (bool) - Увімкнути режим налагодження. За замовчуванням `false`.

**Example:**
```php
$interpreter = new Interpreter();
$debugInterpreter = new Interpreter(true);
```

### Methods

#### execute()

```php
public function execute(array $ast): void
```

Виконує AST.

**Parameters:**
- `$ast` (array) - Abstract Syntax Tree від Parser

**Returns:** void

**Throws:** `\Exception` якщо виникає помилка під час виконання

**Example:**
```php
$interpreter = new Interpreter();
$interpreter->execute($ast);
```

#### setVariable()

```php
public function setVariable(string $name, mixed $value): void
```

Встановлює значення змінної у глобальній області видимості.

**Parameters:**
- `$name` (string) - Ім'я змінної
- `$value` (mixed) - Значення змінної

**Returns:** void

**Example:**
```php
$interpreter = new Interpreter();
$interpreter->setVariable('x', 42);
$interpreter->setVariable('name', 'Alice');
```

#### getVariable()

```php
public function getVariable(string $name): mixed
```

Отримує значення змінної з глобальної області видимості.

**Parameters:**
- `$name` (string) - Ім'я змінної

**Returns:** `mixed` - Значення змінної або `null` якщо не знайдено

**Example:**
```php
$interpreter = new Interpreter();
$interpreter->setVariable('x', 42);
$value = $interpreter->getVariable('x');  // 42
$missing = $interpreter->getVariable('y'); // null
```

### Runtime Errors

Інтерпретатор може генерувати наступні помилки:

- **Undefined variable:** `Undefined variable: {name}`
- **Undefined function:** `Undefined function: {name}`
- **Argument mismatch:** `Function {name} expects {expected} arguments, got {actual}`
- **Division by zero:** `Division by zero`
- **Unknown operator:** `Unknown operator: {operator}`
- **Unknown expression type:** `Unknown expression type: {type}`
- **Unknown statement type:** `Unknown statement type: {type}`

---

## Usage Examples

### Complete Example 1: Simple Calculation

```php
<?php

require_once 'bootstrap.php';

use TinyLang\TinyLang;

$code = '
    set a = 10
    set b = 20
    set sum = a + b
    print sum
';

$tinyLang = new TinyLang();
$tinyLang->run($code);

// Output: 30
```

### Complete Example 2: Fibonacci with Debug

```php
<?php

require_once 'bootstrap.php';

use TinyLang\TinyLang;

$code = '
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
';

$tinyLang = new TinyLang(true);  // Debug mode
$tinyLang->run($code);

// Output: Fibonacci sequence 0-9 with debug information
```

### Complete Example 3: Using Individual Components

```php
<?php

require_once 'bootstrap.php';

use TinyLang\Lexer\Lexer;
use TinyLang\Parser\Parser;
use TinyLang\Interpreter\Interpreter;

$code = 'set x = 42';

// Step 1: Tokenize
$lexer = new Lexer($code);
$tokens = $lexer->tokenize();

// Step 2: Parse
$parser = new Parser($tokens);
$ast = $parser->parse();

// Step 3: Execute
$interpreter = new Interpreter();
$interpreter->execute($ast);

// Step 4: Get result
$result = $interpreter->getVariable('x');
echo "x = $result\n";  // x = 42
```

### Complete Example 4: REPL Mode

```php
<?php

require_once 'bootstrap.php';

use TinyLang\TinyLang;

$tinyLang = new TinyLang();
$tinyLang->repl();

// Interactive session:
// >>> set x = 10
// >>> print x
// 10
// >>> exit
```

### Complete Example 5: Pre-setting Variables

```php
<?php

require_once 'bootstrap.php';

use TinyLang\Lexer\Lexer;
use TinyLang\Parser\Parser;
use TinyLang\Interpreter\Interpreter;

$interpreter = new Interpreter();

// Pre-set some variables
$interpreter->setVariable('pi', 3.14159);
$interpreter->setVariable('e', 2.71828);

// Run code that uses these variables
$code = '
    set circumference = 2 * pi * 10
    print circumference
';

$lexer = new Lexer($code);
$tokens = $lexer->tokenize();
$parser = new Parser($tokens);
$ast = $parser->parse();
$interpreter->execute($ast);

// Output: 62.8318
```

---

## Type Information

### Return Types

- `void` - Метод нічого не повертає
- `array` - Масив (токенів, AST вузлів, тощо)
- `mixed` - Будь-який тип (number, string, boolean)
- `?string` - Рядок або null

### Parameter Types

- `string` - Рядок
- `array` - Масив
- `bool` - Булеве значення
- `int` - Ціле число
- `mixed` - Будь-який тип

---

## Error Handling Best Practices

```php
<?php

require_once 'bootstrap.php';

use TinyLang\TinyLang;

try {
    $tinyLang = new TinyLang();
    $tinyLang->runFile('program.tl');
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
```

---

## Performance Notes

- **Lexer:** O(n) де n - розмір вихідного коду
- **Parser:** O(n) де n - кількість токенів
- **Interpreter:** O(n) де n - кількість AST вузлів (базова складність)

Інтерпретатор не оптимізований для продакшн використання. Це навчальний проєкт.

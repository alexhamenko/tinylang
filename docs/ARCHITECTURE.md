# TinyLang Architecture

## Overview

TinyLang використовує класичну архітектуру інтерпретатора з трьома основними компонентами:

```
Source Code → [Lexer] → Tokens → [Parser] → AST → [Interpreter] → Execution
```

## Architecture Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                         TinyLang                            │
│                      (Facade/Orchestrator)                  │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │   Source Code    │
                    │   (String/File)  │
                    └──────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                         LEXER                               │
│  ┌────────────────────────────────────────────────────┐    │
│  │  Input: Raw source code string                     │    │
│  │  Output: Array of Tokens                           │    │
│  │                                                     │    │
│  │  Components:                                       │    │
│  │  • Character stream reader                         │    │
│  │  • Token recognizer                                │    │
│  │  • Position tracker (line/column)                  │    │
│  └────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │   Token Stream   │
                    │   [Token, ...]   │
                    └──────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                         PARSER                              │
│  ┌────────────────────────────────────────────────────┐    │
│  │  Input: Array of Tokens                            │    │
│  │  Output: Abstract Syntax Tree (AST)                │    │
│  │                                                     │    │
│  │  Components:                                       │    │
│  │  • Recursive descent parser                        │    │
│  │  • Expression parser (precedence climbing)         │    │
│  │  • Statement parser                                │    │
│  │  • Error reporting                                 │    │
│  └────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │    AST (Array)   │
                    │  [Statement, ...]│
                    └──────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                      INTERPRETER                            │
│  ┌────────────────────────────────────────────────────┐    │
│  │  Input: Abstract Syntax Tree                       │    │
│  │  Output: Program execution / side effects          │    │
│  │                                                     │    │
│  │  Components:                                       │    │
│  │  • Statement executor                              │    │
│  │  • Expression evaluator                            │    │
│  │  • Variable storage ($variables)                   │    │
│  │  • Function storage ($functions)                   │    │
│  │  • Runtime environment                             │    │
│  └────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │     Output       │
                    │  (stdout/result) │
                    └──────────────────┘
```

## Component Details

### 1. Lexer (Lexical Analyzer)

**Location:** `src/Lexer/Lexer.php`, `src/Lexer/Token.php`

**Responsibility:** Перетворення вихідного коду на послідовність токенів.

#### Key Methods:
- `tokenize(): array` - Головний метод токенізації
- `currentChar(): ?string` - Отримання поточного символу
- `advance(): void` - Переміщення до наступного символу
- `peek(int $offset): ?string` - Перегляд наступного символу без переміщення
- `skipWhitespace(): void` - Пропуск пробільних символів
- `readNumber(): string` - Читання числового літерала
- `readIdentifier(): string` - Читання ідентифікатора
- `readString(): string` - Читання рядкового літерала

#### State Management:
```php
private int $pos = 0;      // Позиція в тексті
private int $line = 1;     // Поточний рядок
private int $column = 1;   // Поточна колонка
private string $text;      // Вихідний код
```

#### Token Types:
- Keywords: `SET`, `PRINT`, `IF`, `THEN`, `ELSE`, `END`, `WHILE`, `DO`, `FOR`, `FUNC`, `RETURN`
- Operators: `PLUS`, `MINUS`, `MULTIPLY`, `DIVIDE`, `EQUALS`, `NOT_EQUALS`, `LESS`, `LESS_EQUALS`, `GREATER`, `GREATER_EQUALS`
- Literals: `NUMBER`, `STRING`, `IDENTIFIER`
- Punctuation: `LPAREN`, `RPAREN`, `COMMA`, `ASSIGN`
- Special: `EOF`

#### Example Flow:
```
Input:  "set x = 10"
Output: [
  Token(SET, "set", 1, 1),
  Token(IDENTIFIER, "x", 1, 5),
  Token(ASSIGN, "=", 1, 7),
  Token(NUMBER, "10", 1, 9),
  Token(EOF, null, 1, 11)
]
```

### 2. Parser (Syntax Analyzer)

**Location:** `src/Parser/Parser.php`

**Responsibility:** Побудова абстрактного синтаксичного дерева (AST) з токенів.

#### Key Methods:
- `parse(): array` - Головний метод парсингу
- `statement(): array` - Парсинг одного statement
- `expression(): array` - Парсинг виразу
- `comparison(): array` - Парсинг операцій порівняння
- `additive(): array` - Парсинг додавання/віднімання
- `multiplicative(): array` - Парсинг множення/ділення
- `primary(): array` - Парсинг базових виразів

#### Statement Parsers:
- `setStatement(): array` - Парсинг присвоєння
- `printStatement(): array` - Парсинг виводу
- `ifStatement(): array` - Парсинг умовної конструкції
- `whileStatement(): array` - Парсинг циклу
- `funcStatement(): array` - Парсинг функції
- `returnStatement(): array` - Парсинг повернення

#### Parser Strategy:
**Recursive Descent Parser** з **Operator Precedence Climbing**

Ієрархія пріоритетів (від найнижчого до найвищого):
1. `expression()` → `comparison()`
2. `comparison()` → `additive()` (==, !=, <, <=, >, >=)
3. `additive()` → `multiplicative()` (+, -)
4. `multiplicative()` → `primary()` (*, /)
5. `primary()` → literals, identifiers, function calls, parentheses

#### AST Node Structure:
```php
// Variable assignment
[
  'type' => 'set',
  'name' => 'x',
  'value' => ['type' => 'number', 'value' => '10']
]

// Binary operation
[
  'type' => 'binary',
  'operator' => 'PLUS',
  'left' => ['type' => 'variable', 'name' => 'x'],
  'right' => ['type' => 'number', 'value' => '5']
]

// Function call
[
  'type' => 'call',
  'name' => 'add',
  'args' => [
    ['type' => 'number', 'value' => '5'],
    ['type' => 'number', 'value' => '3']
  ]
]
```

#### Example Flow:
```
Input Tokens:  [SET, IDENTIFIER(x), ASSIGN, NUMBER(10), EOF]
Output AST:    [
  {
    'type': 'set',
    'name': 'x',
    'value': {
      'type': 'number',
      'value': '10'
    }
  }
]
```

### 3. Interpreter (Executor)

**Location:** `src/Interpreter/Interpreter.php`

**Responsibility:** Виконання AST та управління runtime середовищем.

#### Key Methods:
- `execute(array $ast): void` - Головний метод виконання
- `executeStatement(array $statement): mixed` - Виконання одного statement
- `evaluateExpression(array $expr): mixed` - Обчислення виразу
- `evaluateBinaryOp(string $op, mixed $left, mixed $right): mixed` - Виконання бінарної операції
- `callFunction(string $name, array $args): mixed` - Виклик функції

#### Runtime State:
```php
private array $variables = [];  // Зберігання змінних
private array $functions = [];  // Зберігання функцій
private bool $debug = false;    // Режим налагодження
```

#### Statement Execution:
- `set` - Присвоєння значення змінній
- `print` - Вивід значення
- `if` - Умовне виконання блоків
- `while` - Циклічне виконання
- `func` - Збереження функції
- `return` - Повернення значення

#### Expression Evaluation:
- `number` - Повернення числового значення
- `string` - Повернення рядкового значення
- `variable` - Отримання значення змінної
- `binary` - Виконання бінарної операції
- `call` - Виклик функції

#### Function Call Mechanism:
```php
1. Validate function exists
2. Check argument count
3. Save current variables (scope backup)
4. Bind arguments to parameters
5. Execute function body
6. Extract return value
7. Restore previous variables (scope restore)
8. Return result
```

#### Example Flow:
```
Input AST:  [{'type': 'set', 'name': 'x', 'value': {'type': 'number', 'value': '10'}}]
Execution:  $variables['x'] = 10
Output:     (none)
```

### 4. TinyLang Facade

**Location:** `src/TinyLang.php`

**Responsibility:** Координація роботи всіх компонентів.

#### Key Methods:
- `run(string $code): void` - Виконання коду з рядка
- `runFile(string $filename): void` - Виконання коду з файлу
- `repl(): void` - Інтерактивний режим (Read-Eval-Print Loop)

#### Orchestration Flow:
```php
public function run(string $code): void
{
    // 1. Lexical Analysis
    $lexer = new Lexer($code);
    $tokens = $lexer->tokenize();

    if ($this->debug) {
        $this->printTokens($tokens);
    }

    // 2. Syntax Analysis
    $parser = new Parser($tokens);
    $ast = $parser->parse();

    if ($this->debug) {
        $this->printAST($ast);
    }

    // 3. Execution
    $interpreter = new Interpreter($this->debug);
    $interpreter->execute($ast);
}
```

## Data Flow Example

Повний приклад виконання: `set x = 5 + 3`

### Step 1: Lexical Analysis
```
Input:   "set x = 5 + 3"
Output:  [
  Token(SET, "set", 1, 1),
  Token(IDENTIFIER, "x", 1, 5),
  Token(ASSIGN, "=", 1, 7),
  Token(NUMBER, "5", 1, 9),
  Token(PLUS, "+", 1, 11),
  Token(NUMBER, "3", 1, 13),
  Token(EOF, null, 1, 14)
]
```

### Step 2: Syntax Analysis
```
Input:   Tokens from Step 1
Output:  [
  {
    'type': 'set',
    'name': 'x',
    'value': {
      'type': 'binary',
      'operator': 'PLUS',
      'left': {
        'type': 'number',
        'value': '5'
      },
      'right': {
        'type': 'number',
        'value': '3'
      }
    }
  }
]
```

### Step 3: Execution
```
Input:   AST from Step 2

Execution steps:
1. Execute statement type='set'
2. Evaluate expression type='binary', operator='PLUS'
3. Evaluate left: type='number', value='5' → 5
4. Evaluate right: type='number', value='3' → 3
5. evaluateBinaryOp('PLUS', 5, 3) → 8
6. $variables['x'] = 8

Final state:
  $variables = ['x' => 8]
```

## Error Handling

### Lexer Errors
- Unexpected character
- Unclosed string literal
- Invalid number format

```php
throw new \Exception("Unexpected character '{$char}' at line {$line}, column {$col}");
```

### Parser Errors
- Unexpected token
- Missing expected token
- Invalid syntax

```php
throw new \Exception("Expected {$type}, got {$token->type} at line {$token->line}, column {$token->column}");
```

### Interpreter Errors
- Undefined variable
- Undefined function
- Argument count mismatch
- Division by zero
- Unknown operator

```php
throw new \Exception("Undefined variable: {$expr['name']}");
```

## Performance Considerations

### Time Complexity
- **Lexer:** O(n) де n - довжина вихідного коду
- **Parser:** O(n) де n - кількість токенів
- **Interpreter:** O(n) де n - кількість AST вузлів (без урахування циклів)

### Space Complexity
- **Tokens:** O(n) - зберігання всіх токенів
- **AST:** O(n) - дерево вузлів
- **Runtime:** O(v + f) де v - кількість змінних, f - кількість функцій

### Optimizations
- Відсутні (educational purpose)
- Можливі покращення:
  - Bytecode compilation
  - JIT compilation
  - Constant folding
  - Dead code elimination

## Design Patterns

### Used Patterns

1. **Facade Pattern** - `TinyLang` class
   - Спрощує інтерфейс для користувача
   - Координує роботу Lexer, Parser, Interpreter

2. **Interpreter Pattern** - AST execution
   - Кожен тип вузла AST має свою логіку виконання

3. **Recursive Descent** - Parser implementation
   - Кожна граматична конструкція має свій метод

4. **Value Object** - `Token` class
   - Незмінний об'єкт з даними токена

## Extension Points

Для додавання нових можливостей:

### 1. New Keyword/Statement
1. Додати в `Lexer::KEYWORDS`
2. Додати case в `Parser::statement()`
3. Створити метод парсингу (наприклад, `forStatement()`)
4. Додати case в `Interpreter::executeStatement()`

### 2. New Operator
1. Додати токен в `Lexer::tokenize()`
2. Додати в відповідний precedence level в Parser
3. Додати case в `Interpreter::evaluateBinaryOp()`

### 3. New Built-in Function
1. Перевірити ім'я в `Interpreter::callFunction()`
2. Додати логіку виконання перед перевіркою користувацьких функцій

## Testing Strategy

### Unit Tests
- Lexer: тестування окремих типів токенів
- Parser: тестування окремих конструкцій
- Interpreter: тестування виконання простих операцій

### Integration Tests
- Повний pipeline: код → виконання
- Тестування прикладів з `/examples`

### Test Files Location
`tests/` directory contains:
- `LexerTest.php`
- `ParserTest.php`
- `InterpreterTest.php`
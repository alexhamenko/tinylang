# TinyLang Development Guide

Цей документ надає інструкції для розробників, які хочуть розширити або покращити TinyLang.

## Зміст

1. [Налаштування середовища](#налаштування-середовища)
2. [Структура проєкту](#структура-проєкту)
3. [Додавання нових функцій](#додавання-нових-функцій)
4. [Тестування](#тестування)
5. [Coding Standards](#coding-standards)
6. [Debugging](#debugging)
7. [Contributing](#contributing)

---

## Налаштування середовища

### Вимоги

- PHP >= 8.0
- Composer (опціонально, для dependency management)
- Git
- Текстовий редактор або IDE (рекомендовано: VS Code, PhpStorm)

### Клонування репозиторію

```bash
git clone <repository-url>
cd tiny-lang
```

### Встановлення залежностей

**З Composer:**
```bash
composer install
```

**Без Composer:**
```bash
# Проєкт використовує власний autoloader
chmod +x bin/tinylang
```

### Запуск тестів

```bash
./vendor/bin/phpunit tests/
```

### Інтерактивне тестування

```bash
./bin/tinylang  # REPL mode
```

---

## Структура проєкту

```
tiny-lang/
├── bin/
│   └── tinylang           # Виконуваний файл CLI
├── src/
│   ├── TinyLang.php       # Головний facade клас
│   ├── Lexer/
│   │   ├── Lexer.php      # Лексичний аналізатор
│   │   └── Token.php      # Клас токена
│   ├── Parser/
│   │   └── Parser.php     # Синтаксичний аналізатор
│   └── Interpreter/
│       └── Interpreter.php # Інтерпретатор
├── tests/
│   ├── LexerTest.php      # Тести Lexer
│   ├── ParserTest.php     # Тести Parser
│   └── InterpreterTest.php # Тести Interpreter
├── examples/
│   ├── hello.tl           # Приклад Hello World
│   ├── fibonacci.tl       # Приклад Fibonacci
│   └── factorial.tl       # Приклад Factorial
├── docs/
│   ├── LANGUAGE_SPEC.md   # Специфікація мови
│   ├── ARCHITECTURE.md    # Архітектура
│   ├── API.md             # API документація
│   ├── TUTORIAL.md        # Навчальний посібник
│   ├── EXAMPLES.md        # Пояснення прикладів
│   ├── DEVELOPMENT.md     # Цей документ
│   └── ROADMAP.md         # Дорожня карта
├── bootstrap.php          # PSR-4 autoloader
├── composer.json          # Composer config
├── CLAUDE.md             # Інструкції для Claude Code
└── README.md             # Головна документація
```

---

## Додавання нових функцій

### Приклад 1: Додавання нового оператора

Додамо оператор модуля `%`.

#### Крок 1: Додати токен у Lexer

**Файл:** `src/Lexer/Lexer.php`

```php
// У методі tokenize(), додайте новий case:
case '%':
    $tokens[] = new Token('MODULO', '%', $line, $col);
    $this->advance();
    break;
```

#### Крок 2: Додати обробку у Parser

**Файл:** `src/Parser/Parser.php`

```php
// У методі multiplicative(), додайте MODULO у список операторів:
private function multiplicative(): array
{
    $left = $this->primary();

    while (in_array($this->currentToken()->type, ['MULTIPLY', 'DIVIDE', 'MODULO'])) {
        $op = $this->currentToken()->type;
        $this->advance();
        $right = $this->primary();
        $left = [
            'type' => 'binary',
            'operator' => $op,
            'left' => $left,
            'right' => $right
        ];
    }

    return $left;
}
```

#### Крок 3: Додати виконання у Interpreter

**Файл:** `src/Interpreter/Interpreter.php`

```php
// У методі evaluateBinaryOp(), додайте новий case:
private function evaluateBinaryOp(string $op, mixed $left, mixed $right): mixed
{
    switch ($op) {
        // ... існуючі оператори ...

        case 'MODULO':
            if ($right == 0) {
                throw new \Exception("Modulo by zero");
            }
            return $left - floor($left / $right) * $right;

        // ... решта коду ...
    }
}
```

#### Крок 4: Написати тести

**Файл:** `tests/InterpreterTest.php`

```php
public function testModuloOperation()
{
    $code = '
        set result = 10 % 3
    ';

    $lexer = new Lexer($code);
    $tokens = $lexer->tokenize();
    $parser = new Parser($tokens);
    $ast = $parser->parse();
    $interpreter = new Interpreter();
    $interpreter->execute($ast);

    $this->assertEquals(1, $interpreter->getVariable('result'));
}
```

#### Крок 5: Оновити документацію

**Файл:** `docs/LANGUAGE_SPEC.md`

```markdown
#### Arithmetic Operators
- `+` - додавання
- `-` - віднімання
- `*` - множення
- `/` - ділення
- `%` - модуль (залишок від ділення)
```

---

### Приклад 2: Додавання нового statement (for loop)

#### Крок 1: Додати ключове слово у Lexer

**Файл:** `src/Lexer/Lexer.php`

Ключове слово `for` вже є в `KEYWORDS`, але не реалізоване.

#### Крок 2: Додати парсинг у Parser

**Файл:** `src/Parser/Parser.php`

```php
// У методі statement():
case 'FOR':
    return $this->forStatement();

// Додати новий метод:
private function forStatement(): array
{
    $this->expect('FOR');
    $init = $this->setStatement();  // set i = 0
    $this->expect('COMMA');
    $condition = $this->expression();  // i < 10
    $this->expect('COMMA');
    $update = $this->setStatement();  // set i = i + 1
    $this->expect('DO');

    $body = [];
    while ($this->currentToken()->type !== 'END') {
        $body[] = $this->statement();
    }

    $this->expect('END');

    return [
        'type' => 'for',
        'init' => $init,
        'condition' => $condition,
        'update' => $update,
        'body' => $body
    ];
}
```

#### Крок 3: Додати виконання у Interpreter

**Файл:** `src/Interpreter/Interpreter.php`

```php
// У методі executeStatement():
case 'for':
    // Execute initialization
    $this->executeStatement($statement['init']);

    // Execute loop
    while ($this->evaluateExpression($statement['condition'])) {
        foreach ($statement['body'] as $stmt) {
            $result = $this->executeStatement($stmt);
            if ($result !== null && isset($result['return'])) {
                return $result;
            }
        }
        // Execute update
        $this->executeStatement($statement['update']);
    }
    return null;
```

#### Крок 4: Приклад використання

```tinylang
for set i = 0, i < 10, set i = i + 1 do
    print i
end
```

---

### Приклад 3: Додавання вбудованих функцій

Додамо вбудовані функції `sqrt`, `abs`, `min`, `max`.

**Файл:** `src/Interpreter/Interpreter.php`

```php
private function callFunction(string $name, array $args): mixed
{
    // Built-in functions
    switch ($name) {
        case 'sqrt':
            if (count($args) !== 1) {
                throw new \Exception("sqrt expects 1 argument");
            }
            $value = $this->evaluateExpression($args[0]);
            return sqrt($value);

        case 'abs':
            if (count($args) !== 1) {
                throw new \Exception("abs expects 1 argument");
            }
            $value = $this->evaluateExpression($args[0]);
            return abs($value);

        case 'min':
            if (count($args) !== 2) {
                throw new \Exception("min expects 2 arguments");
            }
            $a = $this->evaluateExpression($args[0]);
            $b = $this->evaluateExpression($args[1]);
            return min($a, $b);

        case 'max':
            if (count($args) !== 2) {
                throw new \Exception("max expects 2 arguments");
            }
            $a = $this->evaluateExpression($args[0]);
            $b = $this->evaluateExpression($args[1]);
            return max($a, $b);
    }

    // User-defined functions
    if (!isset($this->functions[$name])) {
        throw new \Exception("Undefined function: {$name}");
    }

    // ... existing code ...
}
```

**Використання:**

```tinylang
set root = sqrt(16)
print root  # 4

set absolute = abs(-10)
print absolute  # 10

set minimum = min(5, 10)
print minimum  # 5
```

---

## Тестування

### Структура тестів

```
tests/
├── LexerTest.php      # Unit тести для Lexer
├── ParserTest.php     # Unit тести для Parser
└── InterpreterTest.php # Integration тести
```

### Написання Unit тесту

**Приклад тесту для Lexer:**

```php
<?php

namespace TinyLang\Tests;

use PHPUnit\Framework\TestCase;
use TinyLang\Lexer\Lexer;

class LexerTest extends TestCase
{
    public function testTokenizeNumber()
    {
        $lexer = new Lexer('42');
        $tokens = $lexer->tokenize();

        $this->assertCount(2, $tokens); // NUMBER + EOF
        $this->assertEquals('NUMBER', $tokens[0]->type);
        $this->assertEquals('42', $tokens[0]->value);
    }

    public function testTokenizeSetStatement()
    {
        $lexer = new Lexer('set x = 10');
        $tokens = $lexer->tokenize();

        $this->assertEquals('SET', $tokens[0]->type);
        $this->assertEquals('IDENTIFIER', $tokens[1]->type);
        $this->assertEquals('x', $tokens[1]->value);
        $this->assertEquals('ASSIGN', $tokens[2]->type);
        $this->assertEquals('NUMBER', $tokens[3]->type);
        $this->assertEquals('10', $tokens[3]->value);
    }
}
```

### Запуск тестів

```bash
# Всі тести
./vendor/bin/phpunit tests/

# Конкретний файл
./vendor/bin/phpunit tests/LexerTest.php

# Конкретний тест
./vendor/bin/phpunit --filter testTokenizeNumber tests/LexerTest.php

# З coverage (потрібен Xdebug)
./vendor/bin/phpunit --coverage-html coverage tests/
```

---

## Coding Standards

### PHP Standards

Проєкт слідує PSR-12 coding standard.

#### Naming Conventions

- **Classes:** PascalCase (`Lexer`, `Parser`, `Interpreter`)
- **Methods:** camelCase (`tokenize()`, `parse()`, `execute()`)
- **Variables:** camelCase (`$currentToken`, `$ast`)
- **Constants:** UPPER_SNAKE_CASE (`KEYWORDS`)

#### Formatting

```php
<?php

namespace TinyLang\Lexer;

class Lexer
{
    private int $pos = 0;

    public function __construct(string $text)
    {
        $this->text = $text;
    }

    public function tokenize(): array
    {
        // Code here
    }
}
```

#### Type Declarations

Завжди використовуйте type hints:

```php
public function execute(array $ast): void
{
    // ...
}

private function evaluateExpression(array $expr): mixed
{
    // ...
}
```

### Documentation

#### PHPDoc Comments

```php
/**
 * Tokenizes the source code into an array of tokens
 *
 * @return array<Token> Array of Token objects
 * @throws \Exception If invalid character encountered
 */
public function tokenize(): array
{
    // ...
}
```

#### Inline Comments

```php
// Save current variables (scope backup)
$savedVars = $this->variables;

// Set parameters
foreach ($func['params'] as $i => $param) {
    $this->variables[$param] = $this->evaluateExpression($args[$i]);
}
```

### Code Comments Language

**ВАЖЛИВО:** Весь код та коментарі у коді пишуться **англійською мовою**.

**Правильно:**
```php
// Skip whitespace characters
while ($this->currentChar() !== null && ctype_space($this->currentChar())) {
    $this->advance();
}
```

**Неправильно:**
```php
// Пропускаємо пробільні символи
while ($this->currentChar() !== null && ctype_space($this->currentChar())) {
    $this->advance();
}
```

Українська мова використовується тільки в:
- Документації (`.md` файли)
- Коментарях у прикладах TinyLang (`.tl` файли)
- Рядках виведення у прикладах

---

## Debugging

### Debug Mode

TinyLang має вбудований режим налагодження:

```bash
./bin/tinylang -d -f program.tl
```

Це виводить:
1. **Tokens** - результат лексичного аналізу
2. **AST** - абстрактне синтаксичне дерево
3. **Execution steps** - кроки виконання (якщо увімкнено)

### Приклад debug виводу

```bash
$ ./bin/tinylang -d -f examples/hello.tl

=== TOKENS ===
[0] SET (set) at 3:1
[1] IDENTIFIER (name) at 3:5
[2] ASSIGN (=) at 3:10
[3] STRING (Василь) at 3:12
[4] EOF () at 3:20

=== AST ===
Array
(
    [0] => Array
        (
            [type] => set
            [name] => name
            [value] => Array
                (
                    [type] => string
                    [value] => Василь
                )
        )
)

=== EXECUTION ===
Hello, World!
```

### Додавання debug виводу

**У Interpreter:**

```php
public function executeStatement(array $statement): mixed
{
    if ($this->debug) {
        echo "Executing: " . json_encode($statement) . "\n";
    }

    // ... rest of code
}
```

### PHP Built-in Debugging

```php
// Print variable
var_dump($variable);

// Print and exit
dd($variable);  // (якщо використовуєте Laravel helper)

// Error log
error_log("Debug: " . print_r($variable, true));

// Exception trace
try {
    // code
} catch (\Exception $e) {
    echo $e->getTraceAsString();
}
```

### Xdebug

Для покрокового debugging встановіть Xdebug:

```bash
# Ubuntu/Debian
sudo apt-get install php-xdebug

# MacOS
pecl install xdebug
```

**VS Code configuration** (`.vscode/launch.json`):

```json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for Xdebug",
            "type": "php",
            "request": "launch",
            "port": 9003,
            "pathMappings": {
                "/path/to/tiny-lang": "${workspaceFolder}"
            }
        }
    ]
}
```

---

## Contributing

### Git Workflow

1. **Fork** репозиторій
2. **Clone** ваш fork:
   ```bash
   git clone <your-fork-url>
   cd tiny-lang
   ```

3. **Create branch** для нової функції:
   ```bash
   git checkout -b feature/new-operator
   ```

4. **Make changes** та commit:
   ```bash
   git add .
   git commit -m "Add modulo operator support"
   ```

5. **Push** до вашого fork:
   ```bash
   git push origin feature/new-operator
   ```

6. **Create Pull Request** на GitHub/GitLab

### Commit Messages

Використовуйте зрозумілі commit messages:

**Добре:**
```
Add modulo operator (%) support

- Add MODULO token to Lexer
- Update Parser multiplicative() method
- Implement modulo operation in Interpreter
- Add tests for modulo operation
- Update documentation
```

**Погано:**
```
Fixed stuff
Update code
Changes
```

### Pull Request Guidelines

- Опишіть зміни детально
- Додайте тести для нової функціональності
- Оновіть документацію
- Переконайтесь що всі тести проходять
- Дотримуйтесь coding standards

### Code Review Process

1. Automated tests мають пройти
2. Code reviewer перевіряє:
   - Якість коду
   - Тести
   - Документацію
   - Відповідність coding standards
3. Необхідні зміни вносяться
4. PR merge після approve

---

## Performance Optimization

### Profiling

Використовуйте Xdebug для profiling:

```bash
php -d xdebug.mode=profile bin/tinylang -f large_program.tl
```

Аналізуйте результати з KCachegrind або webgrind.

### Common Optimizations

1. **Tokenization:** Використовуйте `isset()` замість `array_key_exists()`
2. **Parsing:** Cache часто використовувані patterns
3. **Interpretation:** Мінімізуйте array copying

**Приклад:**

```php
// Slow
if (array_key_exists($identifier, self::KEYWORDS)) {
    // ...
}

// Fast
if (isset(self::KEYWORDS[$identifier])) {
    // ...
}
```

---

## Tools and Resources

### Recommended Tools

- **IDE:** PhpStorm, VS Code with PHP extensions
- **Linter:** PHP_CodeSniffer
- **Formatter:** PHP CS Fixer
- **Testing:** PHPUnit
- **Profiling:** Xdebug, Blackfire

### Useful Commands

```bash
# Check syntax
php -l src/Lexer/Lexer.php

# Format code
./vendor/bin/php-cs-fixer fix src/

# Static analysis
./vendor/bin/phpstan analyse src/

# Generate documentation
./vendor/bin/phpdoc
```

### Learning Resources

- [PHP Manual](https://www.php.net/manual/en/)
- [PSR Standards](https://www.php-fig.org/psr/)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- Crafting Interpreters by Robert Nystrom
- Compilers: Principles, Techniques, and Tools (Dragon Book)

---

## Troubleshooting

### Common Issues

**Issue:** "Class not found"
```bash
# Regenerate autoload
composer dump-autoload
```

**Issue:** Permission denied on bin/tinylang
```bash
chmod +x bin/tinylang
```

**Issue:** Tests fail with "cannot read file"
```bash
# Check file paths are absolute
# Check file permissions
```

---

## Next Steps

1. Прочитайте [ARCHITECTURE.md](ARCHITECTURE.md) для розуміння дизайну
2. Вивчіть [API.md](API.md) для деталей про класи
3. Подивіться [ROADMAP.md](ROADMAP.md) для майбутніх features
4. Приєднуйтесь до розробки!

Happy coding! 🚀

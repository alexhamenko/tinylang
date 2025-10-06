# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Language Requirements

**IMPORTANT**: All responses, explanations, and communication must be in Ukrainian. However, all code and code comments must be written in English.

## Project Overview

TinyLang is a simple educational programming language interpreter written in PHP. It demonstrates classic interpreter architecture (Lexer → Parser → Interpreter) and is designed for learning purposes.

**Current Version:** v0.1.0

## Quick Reference

### Running the interpreter

```bash
# Interactive mode (REPL)
./bin/tinylang

# Execute a file
./bin/tinylang -f examples/hello.tl

# Debug mode (shows tokens and AST)
./bin/tinylang -d -f examples/hello.tl
```

### Testing

```bash
# Run all tests
./vendor/bin/phpunit tests/

# Run specific test file
./vendor/bin/phpunit tests/LexerTest.php

# Run with coverage (requires Xdebug)
./vendor/bin/phpunit --coverage-html coverage tests/
```

### Installation

```bash
# Without Composer (using custom autoloader)
git clone <repository>
cd tiny-lang
chmod +x bin/tinylang

# With Composer
git clone <repository>
cd tiny-lang
composer install
```

## Architecture Overview

TinyLang follows a classic three-phase interpreter architecture:

```
Source Code → Lexer → Tokens → Parser → AST → Interpreter → Output
```

### 1. Lexer (Lexical Analysis)

- **Location:** `src/Lexer/Lexer.php`, `src/Lexer/Token.php`
- **Entry point:** `Lexer::tokenize()`
- **Purpose:** Converts raw source code string into a stream of tokens
- **Features:**
  - Tracks line and column numbers for error reporting
  - Supports comments (`#`)
  - Handles numbers, strings, identifiers, keywords, operators
  - Token types: SET, PRINT, IF, THEN, ELSE, END, WHILE, DO, FUNC, RETURN, NUMBER, STRING, IDENTIFIER, operators, etc.

**Key methods:**
- `tokenize()` - Main tokenization method
- `currentChar()` - Get current character
- `advance()` - Move to next character
- `readNumber()`, `readIdentifier()`, `readString()` - Read specific token types

### 2. Parser (Syntax Analysis)

- **Location:** `src/Parser/Parser.php`
- **Entry point:** `Parser::parse()`
- **Purpose:** Converts token stream into Abstract Syntax Tree (AST)
- **Strategy:** Recursive descent parser with operator precedence climbing
- **Features:**
  - Statement parsing: set, print, if, while, func, return
  - Expression parsing with proper precedence (comparison → additive → multiplicative → primary)
  - Error reporting with line/column information

**Key methods:**
- `parse()` - Parse entire program
- `statement()` - Parse one statement
- `expression()` - Parse expression
- `setStatement()`, `printStatement()`, `ifStatement()`, `whileStatement()`, `funcStatement()`, `returnStatement()` - Statement parsers

**Operator Precedence (low to high):**
1. Comparison: `==`, `!=`, `<`, `<=`, `>`, `>=`
2. Additive: `+`, `-`
3. Multiplicative: `*`, `/`
4. Primary: literals, variables, function calls, parentheses

### 3. Interpreter (Execution)

- **Location:** `src/Interpreter/Interpreter.php`
- **Entry point:** `Interpreter::execute()`
- **Purpose:** Executes the AST
- **Features:**
  - Variable storage (global and function-local scope)
  - Function definitions and calls
  - Control flow (if/else, while)
  - Return statements
  - Scope management (saves/restores variables on function calls)
  - Debug mode for execution tracing

**Key methods:**
- `execute()` - Execute entire AST
- `executeStatement()` - Execute one statement
- `evaluateExpression()` - Evaluate expression
- `evaluateBinaryOp()` - Handle binary operations
- `callFunction()` - Function call with scope management

**Runtime state:**
- `$variables` - Variable storage (array)
- `$functions` - Function definitions (array)
- `$debug` - Debug mode flag

### 4. TinyLang Facade

- **Location:** `src/TinyLang.php`
- **Purpose:** Main interface orchestrating Lexer → Parser → Interpreter pipeline
- **Methods:**
  - `run(string $code)` - Execute code from string
  - `runFile(string $filename)` - Execute code from file
  - `repl()` - Interactive REPL mode

### Autoloading

The project uses a custom PSR-4 autoloader in `bootstrap.php` that maps `TinyLang\` namespace to `src/` directory. This allows running without Composer.

```php
// bootstrap.php
spl_autoload_register(function ($class) {
    $prefix = 'TinyLang\\';
    $base_dir = __DIR__ . '/src/';
    // ... PSR-4 mapping
});
```

## Language Features

### Supported Features (v0.1.0)

1. **Variables**
   ```tinylang
   set x = 10
   set name = "Alice"
   ```

2. **Arithmetic Operations**
   ```tinylang
   set sum = 5 + 3
   set product = (10 + 5) * 2
   ```

3. **Comparison Operators**
   - `==`, `!=`, `<`, `<=`, `>`, `>=`

4. **Print Statement**
   ```tinylang
   print "Hello, World!"
   print x
   ```

5. **Conditionals**
   ```tinylang
   if x > 10 then
       print "Greater"
   else
       print "Less or equal"
   end
   ```

6. **While Loops**
   ```tinylang
   while x > 0 do
       print x
       set x = x - 1
   end
   ```

7. **Functions**
   ```tinylang
   func add(a, b)
       return a + b
   end

   set result = add(5, 3)
   ```

8. **Recursion**
   ```tinylang
   func factorial(n)
       if n <= 1 then
           return 1
       else
           return n * factorial(n - 1)
       end
   end
   ```

9. **Comments**
   ```tinylang
   # This is a comment
   set x = 10  # Inline comment
   ```

### Type System

- **Dynamic typing** - types determined at runtime
- **Supported types:**
  - Number (integer and float)
  - String
  - Boolean (from comparisons)

## File Structure

```
tiny-lang/
├── bin/
│   └── tinylang              # CLI entry point
├── src/
│   ├── TinyLang.php          # Main facade
│   ├── Lexer/
│   │   ├── Lexer.php         # Tokenizer
│   │   └── Token.php         # Token class
│   ├── Parser/
│   │   └── Parser.php        # AST builder
│   └── Interpreter/
│       └── Interpreter.php   # Executor
├── tests/
│   ├── LexerTest.php         # Lexer unit tests
│   ├── ParserTest.php        # Parser unit tests
│   └── InterpreterTest.php   # Integration tests
├── examples/
│   ├── hello.tl              # Hello World
│   ├── fibonacci.tl          # Fibonacci sequence
│   └── factorial.tl          # Factorial calculation
├── docs/
│   ├── LANGUAGE_SPEC.md      # Language specification
│   ├── ARCHITECTURE.md       # Architecture details
│   ├── API.md                # API documentation
│   ├── TUTORIAL.md           # Tutorial
│   ├── EXAMPLES.md           # Example explanations
│   ├── DEVELOPMENT.md        # Developer guide
│   └── ROADMAP.md            # Project roadmap
├── bootstrap.php             # PSR-4 autoloader
├── composer.json             # Composer config
├── CLAUDE.md                 # This file
└── README.md                 # Main documentation
```

## Code Style and Conventions

### Naming Conventions

- **Classes:** PascalCase (`Lexer`, `Parser`, `Interpreter`, `Token`)
- **Methods:** camelCase (`tokenize()`, `parse()`, `execute()`)
- **Variables:** camelCase (`$currentToken`, `$ast`, `$variables`)
- **Constants:** UPPER_SNAKE_CASE (`KEYWORDS`)

### Type Declarations

All code uses PHP 8.0+ type declarations:

```php
public function tokenize(): array
public function parse(): array
public function execute(array $ast): void
private function evaluateExpression(array $expr): mixed
```

### Documentation

- Code uses PHPDoc comments
- All code and inline comments are in **English**
- Documentation files (`.md`) are in **Ukrainian**
- TinyLang example programs can use Ukrainian strings

### Example

```php
/**
 * Tokenizes the source code into an array of tokens
 *
 * @return array<Token> Array of Token objects
 * @throws \Exception If invalid character encountered
 */
public function tokenize(): array
{
    // Skip whitespace characters
    while ($this->currentChar() !== null && ctype_space($this->currentChar())) {
        $this->advance();
    }

    // ... rest of code
}
```

## Error Handling

### Error Types

1. **Lexer Errors:**
   - Unexpected character
   - Unclosed string literal
   - Invalid number format

2. **Parser Errors:**
   - Unexpected token
   - Missing expected token (e.g., missing `end`)
   - Invalid syntax

3. **Interpreter Errors:**
   - Undefined variable
   - Undefined function
   - Argument count mismatch
   - Division by zero
   - Unknown operator

### Error Format

All errors include position information:

```
Exception: Expected END, got EOF at line 5, column 1
Exception: Undefined variable: x
Exception: Division by zero
```

## Common Development Tasks

### Adding a New Operator

1. Add token type in `Lexer::tokenize()`
2. Handle in appropriate precedence method in Parser
3. Implement in `Interpreter::evaluateBinaryOp()`
4. Add tests
5. Update documentation

### Adding a New Statement

1. Add keyword to `Lexer::KEYWORDS`
2. Add case in `Parser::statement()`
3. Create parsing method (e.g., `forStatement()`)
4. Add case in `Interpreter::executeStatement()`
5. Add tests
6. Update documentation

### Adding Built-in Functions

Add check in `Interpreter::callFunction()` before user-defined function lookup:

```php
private function callFunction(string $name, array $args): mixed
{
    // Built-in functions
    if ($name === 'sqrt') {
        // Implementation
        return sqrt($this->evaluateExpression($args[0]));
    }

    // User-defined functions
    if (!isset($this->functions[$name])) {
        throw new \Exception("Undefined function: {$name}");
    }
    // ... existing code
}
```

## Testing Guidelines

### Test Structure

- **Unit tests:** Test individual components (Lexer, Parser)
- **Integration tests:** Test complete pipeline (Interpreter tests)

### Writing Tests

```php
public function testFactorial()
{
    $code = '
        func factorial(n)
            if n <= 1 then
                return 1
            else
                return n * factorial(n - 1)
            end
        end
        set result = factorial(5)
    ';

    $tinyLang = new TinyLang();
    $lexer = new Lexer($code);
    $tokens = $lexer->tokenize();
    $parser = new Parser($tokens);
    $ast = $parser->parse();
    $interpreter = new Interpreter();
    $interpreter->execute($ast);

    $this->assertEquals(120, $interpreter->getVariable('result'));
}
```

## Debug Mode

When debug flag is enabled, TinyLang outputs:

1. **Tokens:** Complete token list with types and positions
2. **AST:** JSON representation of the Abstract Syntax Tree
3. **Execution:** (Optional) Step-by-step execution trace

Example:

```bash
$ ./bin/tinylang -d -f examples/hello.tl

=== TOKENS ===
[0] PRINT (print) at 3:1
[1] STRING (Hello, World!) at 3:7
...

=== AST ===
Array
(
    [0] => Array
        (
            [type] => print
            [value] => Array
                (
                    [type] => string
                    [value] => Hello, World!
                )
        )
)

=== EXECUTION ===
Hello, World!
```

## Documentation

Comprehensive documentation is available in `docs/`:

- **LANGUAGE_SPEC.md** - Complete language specification with BNF grammar
- **ARCHITECTURE.md** - Detailed architecture documentation with diagrams
- **API.md** - API reference for all classes
- **TUTORIAL.md** - Step-by-step tutorial for learning TinyLang
- **EXAMPLES.md** - Detailed explanations of example programs
- **DEVELOPMENT.md** - Guide for contributors
- **ROADMAP.md** - Future plans and feature roadmap

## Roadmap

See `docs/ROADMAP.md` for complete roadmap.

**Current (v0.1.0):**
- ✅ Basic interpreter with Lexer, Parser, Interpreter
- ✅ Variables, functions, conditionals, loops
- ✅ REPL and debug modes
- ✅ Complete documentation

**Planned (v0.2.0):**
- [ ] Additional operators (`%`, `**`, `and`, `or`)
- [ ] Built-in functions (`sqrt`, `abs`, `min`, `max`)
- [ ] Enhanced error handling
- [ ] String operations

**Future:**
- [ ] Arrays and objects
- [ ] Module system
- [ ] Exception handling
- [ ] First-class functions

## Requirements

- PHP >= 8.0
- Composer (optional, for dependency management)
- PHPUnit ^9.5 (dev dependency, for testing)

## Helpful Resources

- [Crafting Interpreters](https://craftinginterpreters.com/) by Robert Nystrom - Inspiration for this project
- [PHP Manual](https://www.php.net/manual/en/) - PHP documentation
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/) - PHP coding style

## Notes for Claude

When working with this codebase:

1. **Always respond in Ukrainian** for all explanations and communication
2. **Write code and code comments in English**
3. Use type declarations for all methods
4. Follow PSR-12 coding standards
5. Add tests for new features
6. Update documentation when adding features
7. Refer to `docs/ARCHITECTURE.md` for detailed architecture understanding
8. Check `docs/ROADMAP.md` before suggesting new features

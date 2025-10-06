# TinyLang Roadmap

Цей документ описує поточний стан проєкту та плани на майбутнє.

## Поточний стан (v0.1.0)

### ✅ Реалізовано

#### Core Features
- ✅ Lexical Analysis (Tokenization)
  - Ключові слова: `set`, `print`, `if`, `then`, `else`, `end`, `while`, `do`, `func`, `return`
  - Оператори: `+`, `-`, `*`, `/`, `==`, `!=`, `<`, `<=`, `>`, `>=`
  - Літерали: numbers, strings
  - Коментарі: `# comment`
  - Ідентифікатори
  - Position tracking (line/column)

- ✅ Syntax Analysis (Parsing)
  - Recursive descent parser
  - Operator precedence handling
  - Statement parsing (set, print, if, while, func, return)
  - Expression parsing with proper precedence
  - Error reporting з позицією

- ✅ Interpretation (Execution)
  - Variable storage
  - Function definitions
  - Function calls з параметрами
  - Control flow (if/else, while)
  - Return statements
  - Scope management (local/global)

#### Tools
- ✅ CLI interface (`bin/tinylang`)
- ✅ REPL mode
- ✅ File execution mode
- ✅ Debug mode з токенами та AST

#### Documentation
- ✅ Language Specification
- ✅ Architecture Documentation
- ✅ API Reference
- ✅ Tutorial
- ✅ Examples with explanations
- ✅ Development Guide
- ✅ README

#### Examples
- ✅ Hello World
- ✅ Fibonacci (iterative)
- ✅ Factorial (iterative)

---

## Короткострокові плани (v0.2.0)

### Заплановані features

#### 1. Додаткові оператори
- [ ] Модуль `%`
- [ ] Степінь `**` або `^`
- [ ] Логічні оператори `and`, `or`, `not`
- [ ] Унарний мінус `-x`

**Priority:** High
**Effort:** Low

#### 2. For Loop
```tinylang
for set i = 0, i < 10, set i = i + 1 do
    print i
end
```

**Priority:** Medium
**Effort:** Medium

#### 3. Вбудовані функції
- [ ] `sqrt(n)` - квадратний корінь
- [ ] `abs(n)` - абсолютне значення
- [ ] `min(a, b)` - мінімум
- [ ] `max(a, b)` - максимум
- [ ] `pow(base, exp)` - степінь
- [ ] `floor(n)` - округлення вниз
- [ ] `ceil(n)` - округлення вгору
- [ ] `round(n)` - округлення

**Priority:** High
**Effort:** Low

#### 4. String операції
- [ ] Конкатенація `+` для рядків
- [ ] `length(str)` - довжина рядка
- [ ] `substr(str, start, len)` - підрядок
- [ ] String comparison

**Priority:** Medium
**Effort:** Medium

#### 5. Покращення error handling
- [ ] Більш детальні повідомлення про помилки
- [ ] Stack trace для runtime errors
- [ ] Suggestion для typos
- [ ] Error recovery

**Priority:** High
**Effort:** Medium

---

## Середньострокові плани (v0.3.0)

### Major Features

#### 1. Arrays (Масиви)
```tinylang
set arr = [1, 2, 3, 4, 5]
set first = arr[0]
set arr[2] = 10
set length = len(arr)
```

**Features:**
- Array literals
- Index access (read/write)
- `len()` function
- Array operations (`push`, `pop`, `append`)

**Priority:** High
**Effort:** High

#### 2. Objects/Maps (Асоціативні масиви)
```tinylang
set person = {
    "name": "Alice",
    "age": 25
}
set name = person["name"]
```

**Priority:** Medium
**Effort:** High

#### 3. Break та Continue
```tinylang
while condition do
    if should_skip then
        continue
    end

    if should_exit then
        break
    end
end
```

**Priority:** Medium
**Effort:** Low

#### 4. Input/Output
```tinylang
set name = input("Enter your name: ")
print "Hello, " + name
```

**Priority:** High
**Effort:** Medium

#### 5. File I/O
```tinylang
set content = readFile("data.txt")
writeFile("output.txt", content)
```

**Priority:** Low
**Effort:** Medium

---

## Довгострокові плани (v1.0.0)

### Advanced Features

#### 1. Модульна система
```tinylang
import "math"
import "strings"

set result = math.sqrt(16)
```

**Priority:** Medium
**Effort:** Very High

#### 2. Exceptions (Обробка помилок)
```tinylang
try
    set result = riskyOperation()
catch error
    print "Error: " + error
end
```

**Priority:** Low
**Effort:** High

#### 3. First-class functions
```tinylang
func makeAdder(x)
    func add(y)
        return x + y
    end
    return add
end

set add5 = makeAdder(5)
print add5(3)  # 8
```

**Priority:** Low
**Effort:** Very High

#### 4. Closures
```tinylang
func counter()
    set count = 0
    func increment()
        set count = count + 1
        return count
    end
    return increment
end
```

**Priority:** Low
**Effort:** Very High

#### 5. Classes/OOP
```tinylang
class Person
    func __init__(name, age)
        set this.name = name
        set this.age = age
    end

    func greet()
        print "Hello, I'm " + this.name
    end
end
```

**Priority:** Low
**Effort:** Very High

---

## Оптимізації та покращення

### Performance

#### 1. Bytecode compilation
- [ ] Compile AST to bytecode
- [ ] Bytecode interpreter
- [ ] Performance benchmarks

**Priority:** Low
**Effort:** Very High

#### 2. Optimization passes
- [ ] Constant folding
- [ ] Dead code elimination
- [ ] Common subexpression elimination

**Priority:** Low
**Effort:** High

### Tooling

#### 1. Language Server Protocol
- [ ] Autocomplete
- [ ] Go to definition
- [ ] Error highlighting в IDE

**Priority:** Low
**Effort:** Very High

#### 2. Syntax highlighting
- [ ] VS Code extension
- [ ] Sublime Text package
- [ ] Vim plugin

**Priority:** Medium
**Effort:** Medium

#### 3. Package manager
- [ ] Package registry
- [ ] Dependency management
- [ ] Version control

**Priority:** Low
**Effort:** Very High

#### 4. REPL improvements
- [ ] Syntax highlighting
- [ ] Auto-completion
- [ ] Multi-line editing
- [ ] History save/load

**Priority:** Medium
**Effort:** Medium

---

## Документація та навчання

### Розширення документації

#### 1. Додаткові туторіали
- [ ] Advanced patterns
- [ ] Best practices
- [ ] Common pitfalls
- [ ] Performance tips

**Priority:** Medium
**Effort:** Medium

#### 2. Video tutorials
- [ ] Getting started
- [ ] Building projects
- [ ] Deep dive into interpreter

**Priority:** Low
**Effort:** High

#### 3. Interactive playground
- [ ] Web-based REPL
- [ ] Share code snippets
- [ ] Embedded examples

**Priority:** Low
**Effort:** Very High

---

## Community та екосистема

### Community Building

#### 1. Community resources
- [ ] Forum або Discord server
- [ ] Contributing guidelines
- [ ] Code of conduct

**Priority:** Medium
**Effort:** Low

#### 2. Example projects
- [ ] Calculator
- [ ] Todo list manager
- [ ] Simple game
- [ ] Data processing scripts

**Priority:** Medium
**Effort:** Medium

#### 3. Package ecosystem
- [ ] Standard library
- [ ] Community packages
- [ ] Package index

**Priority:** Low
**Effort:** Very High

---

## Відомі обмеження

### Поточні обмеження

1. **Типи даних:** Тільки numbers та strings
2. **Структури даних:** Немає arrays, objects
3. **Scope:** Тільки global та function scope
4. **Error handling:** Немає try/catch
5. **I/O:** Тільки print, немає input
6. **Modules:** Немає import/export
7. **Concurrency:** Немає підтримки
8. **Type checking:** Dynamic typing, немає static analysis

### Технічні обмеження

1. **Performance:** Інтерпретація AST повільна
2. **Memory:** Немає garbage collection (покладається на PHP)
3. **Recursion:** Обмежена глибина рекурсії
4. **Numbers:** Підтримка чисел залежить від PHP (float precision)

---

## Версіонування

Проєкт дотримується [Semantic Versioning](https://semver.org/):

- **Major (1.0.0):** Breaking changes
- **Minor (0.1.0):** Нові features, backwards compatible
- **Patch (0.0.1):** Bug fixes

### Milestone версії

- **v0.1.0** (✅ Current) - Basic interpreter
- **v0.2.0** (Q2 2024) - Enhanced operators and built-ins
- **v0.3.0** (Q3 2024) - Arrays and objects
- **v0.4.0** (Q4 2024) - Module system
- **v1.0.0** (2025) - Stable release

---

## Внесення пропозицій

Якщо у вас є ідеї для покращення TinyLang:

1. **Відкрийте Issue** на GitHub/GitLab
2. **Опишіть feature:**
   - Чого ви хочете досягти
   - Приклади використання
   - Чому це корисно

3. **Обговорення** у community
4. **Implementation** (якщо схвалено)

### Template для пропозицій

```markdown
## Feature Request: [Назва]

### Опис
Коротко опишіть що ви хочете додати.

### Приклад використання
```tinylang
# Код приклад
```

### Чому це потрібно
Поясніть use case.

### Альтернативи
Чи є інші способи досягти цього?

### Складність
Low / Medium / High
```

---

## Пріоритети розробки

### Legend
- 🔴 **Critical** - Необхідно для базової функціональності
- 🟠 **High** - Важливо для користувацького досвіду
- 🟡 **Medium** - Корисно, але не критично
- 🟢 **Low** - Nice to have

### Поточні пріоритети (next 3 months)

1. 🟠 Built-in functions
2. 🟠 Error handling improvements
3. 🟡 String operations
4. 🟡 For loop
5. 🟢 Additional operators

---

## Contribution Opportunities

Шукаєте як допомогти? Ось деякі задачі для початківців:

### Good First Issues

1. **Додати оператор модуль (%)** - Low complexity
2. **Додати функцію `abs()`** - Low complexity
3. **Покращити error messages** - Medium complexity
4. **Написати більше тестів** - Low complexity
5. **Додати приклади** - Low complexity

### Help Wanted

1. **Implement for loop** - Medium complexity
2. **Add string concatenation** - Medium complexity
3. **Implement arrays** - High complexity
4. **Create VS Code extension** - High complexity

---

## Changelog

### v0.1.0 (Current)
- ✅ Базовий Lexer, Parser, Interpreter
- ✅ Змінні, функції, умови, цикли
- ✅ CLI з REPL та debug mode
- ✅ Повна документація
- ✅ Приклади програм

---

## Resources

- **Documentation:** `docs/`
- **Examples:** `examples/`
- **Tests:** `tests/`
- **Source:** `src/`

---

**Остання оновлення:** 2024

Цей roadmap є живим документом і може змінюватися в залежності від потреб спільноти та розвитку проєкту.

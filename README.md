# TinyLang

[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D8.0-blue.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

**TinyLang** - проста мова програмування написана на PHP для навчальних цілей. Ідеально підходить для вивчення основ інтерпретаторів та компіляторів.

## 🚀 Особливості

- ✅ **Простий синтаксис** - легко навчитися
- ✅ **Змінні та функції** - основи програмування
- ✅ **Умови та цикли** - повний контроль потоку виконання
- ✅ **Рекурсія** - підтримка рекурсивних функцій
- ✅ **REPL режим** - інтерактивне виконання коду
- ✅ **Debug mode** - перегляд токенів та AST
- ✅ **UTF-8 підтримка** - українська мова та інші символи

## 📦 Встановлення

### Без Composer

```bash
git clone <repository-url>
cd tiny-lang
chmod +x bin/tinylang  # Linux/Mac
```

### З Composer

```bash
git clone <repository-url>
cd tiny-lang
composer install
```

## 🎯 Швидкий старт

### Інтерактивний режим (REPL)

```bash
./bin/tinylang
```

```
TinyLang REPL v0.1.0
Type 'exit' or 'quit' to exit

>>> set x = 10
>>> print x
10
>>> exit
```

### Виконати файл

```bash
./bin/tinylang -f examples/hello.tl
```

### Debug режим

```bash
./bin/tinylang -d -f examples/fibonacci.tl
```

Debug режим показує:
- Tokens (результат лексичного аналізу)
- AST (абстрактне синтаксичне дерево)
- Execution steps (кроки виконання)

## 📖 Синтаксис

### Коментарі

```tinylang
# Це коментар
print "Hello"  # Коментар після коду
```

### Змінні

```tinylang
set x = 10
set name = "Василь"
set pi = 3.14
```

### Арифметичні операції

```tinylang
set sum = 5 + 3
set diff = 10 - 2
set prod = 4 * 5
set quot = 20 / 4
set result = (10 + 5) * 2  # 30
```

### Виведення

```tinylang
print "Hello, World!"
print x
print 42
```

### Оператори порівняння

```tinylang
x == y  # дорівнює
x != y  # не дорівнює
x < y   # менше
x <= y  # менше або дорівнює
x > y   # більше
x >= y  # більше або дорівнює
```

### Умови

```tinylang
if x > 10 then
    print "Більше 10"
else
    print "Менше або дорівнює 10"
end
```

### Цикли

```tinylang
set i = 0
while i < 5 do
    print i
    set i = i + 1
end
```

### Функції

```tinylang
func add(a, b)
    return a + b
end

set result = add(5, 3)
print result  # 8
```

### Рекурсія

```tinylang
func factorial(n)
    if n <= 1 then
        return 1
    else
        return n * factorial(n - 1)
    end
end

print factorial(5)  # 120
```

## 📚 Приклади

### Hello World

```tinylang
print "Hello, World!"
print "Вітаємо у TinyLang!"
```

### Числа Фібоначчі

```tinylang
set n = 10
set a = 0
set b = 1
set i = 0

while i < n do
    print a
    set temp = a
    set a = b
    set b = temp + b
    set i = i + 1
end
```

### Факторіал

```tinylang
set n = 5
set result = 1
set i = 1

while i <= n do
    set result = result * i
    set i = i + 1
end

print result  # 120
```

Більше прикладів у папці `examples/` та в [EXAMPLES.md](docs/EXAMPLES.md).

## 📘 Документація

Детальна документація доступна в директорії `docs/`:

- **[LANGUAGE_SPEC.md](docs/LANGUAGE_SPEC.md)** - Повна специфікація мови TinyLang
- **[TUTORIAL.md](docs/TUTORIAL.md)** - Покроковий навчальний посібник
- **[ARCHITECTURE.md](docs/ARCHITECTURE.md)** - Архітектура інтерпретатора
- **[API.md](docs/API.md)** - API документація класів
- **[EXAMPLES.md](docs/EXAMPLES.md)** - Детальні пояснення прикладів
- **[DEVELOPMENT.md](docs/DEVELOPMENT.md)** - Гід для розробників
- **[ROADMAP.md](docs/ROADMAP.md)** - Дорожня карта проєкту

## 🏗️ Архітектура

TinyLang використовує класичну архітектуру інтерпретатора:

```
Source Code → Lexer → Tokens → Parser → AST → Interpreter → Output
```

### Компоненти

1. **Lexer** (`src/Lexer/`) - Лексичний аналіз, перетворення коду на токени
2. **Parser** (`src/Parser/`) - Синтаксичний аналіз, побудова AST
3. **Interpreter** (`src/Interpreter/`) - Виконання AST
4. **TinyLang** (`src/TinyLang.php`) - Facade, координує всі компоненти

Детальніше в [ARCHITECTURE.md](docs/ARCHITECTURE.md).

## 🧪 Тестування

Запуск тестів з PHPUnit:

```bash
# Всі тести
./vendor/bin/phpunit tests/

# Конкретний файл
./vendor/bin/phpunit tests/LexerTest.php

# З coverage (потрібен Xdebug)
./vendor/bin/phpunit --coverage-html coverage tests/
```

## 🛠️ Розробка

### Структура проєкту

```
tiny-lang/
├── bin/tinylang          # CLI інтерфейс
├── src/                  # Вихідний код
│   ├── TinyLang.php
│   ├── Lexer/
│   ├── Parser/
│   └── Interpreter/
├── tests/                # Тести
├── examples/             # Приклади програм
├── docs/                 # Документація
└── bootstrap.php         # Autoloader
```

### Додавання нових функцій

1. Прочитайте [DEVELOPMENT.md](docs/DEVELOPMENT.md)
2. Перевірте [ROADMAP.md](docs/ROADMAP.md) для запланованих функцій
3. Створіть issue для обговорення
4. Напишіть код з тестами
5. Створіть Pull Request

## 🗺️ Roadmap

Дивіться [ROADMAP.md](docs/ROADMAP.md) для деталей.

### Поточний стан (v0.1.0)
- ✅ Базовий інтерпретатор
- ✅ Змінні, функції, умови, цикли
- ✅ REPL та debug mode
- ✅ Повна документація

### Найближчі плани (v0.2.0)
- [ ] Додаткові оператори (`%`, `**`, `and`, `or`)
- [ ] Вбудовані функції (`sqrt`, `abs`, `min`, `max`)
- [ ] Покращений error handling
- [ ] String операції

### Майбутнє
- [ ] Масиви та об'єкти
- [ ] Модульна система
- [ ] Обробка винятків
- [ ] First-class функції

## 🤝 Contributing

Внески вітаються! Будь ласка:

1. Fork проєкт
2. Створіть feature branch (`git checkout -b feature/amazing-feature`)
3. Commit зміни (`git commit -m 'Add amazing feature'`)
4. Push до branch (`git push origin feature/amazing-feature`)
5. Створіть Pull Request

Читайте [DEVELOPMENT.md](docs/DEVELOPMENT.md) для деталей.

## 📝 Вимоги

- PHP >= 8.0
- Composer (для розробки)
- PHPUnit ^9.5 (для тестування)

## 📄 Ліцензія

Цей проєкт ліцензований під MIT License - дивіться файл [LICENSE](LICENSE) для деталей.

## 👨‍💻 Автор

Створено як навчальний проєкт для вивчення розробки інтерпретаторів.

## 🙏 Подяки

- Натхнення: [Crafting Interpreters](https://craftinginterpreters.com/) by Robert Nystrom
- PHP Community за чудові інструменти та документацію

## 📞 Контакти та підтримка

- 🐛 Знайшли баг? [Створіть issue](../../issues)
- 💡 Маєте ідею? [Обговоріть у discussions](../../discussions)
- 📖 Потрібна допомога? Читайте [документацію](docs/)

## ⭐ Star History

Якщо вам сподобався проєкт, поставте зірку на GitHub!

---

**Happy coding!** 🚀

Вивчайте TinyLang, експериментуйте з кодом, та створюйте щось дивовижне!

# TinyLang Tutorial

Ласкаво просимо до TinyLang! Цей посібник допоможе вам навчитися програмувати на TinyLang від основ до складних концепцій.

## Зміст

1. [Початок роботи](#початок-роботи)
2. [Урок 1: Вивід та змінні](#урок-1-вивід-та-змінні)
3. [Урок 2: Арифметичні операції](#урок-2-арифметичні-операції)
4. [Урок 3: Умовні конструкції](#урок-3-умовні-конструкції)
5. [Урок 4: Цикли](#урок-4-цикли)
6. [Урок 5: Функції](#урок-5-функції)
7. [Урок 6: Рекурсія](#урок-6-рекурсія)
8. [Практичні вправи](#практичні-вправи)

---

## Початок роботи

### Встановлення

1. Клонуйте репозиторій:
```bash
git clone <repository-url>
cd tiny-lang
```

2. Зробіть інтерпретатор виконуваним (Linux/Mac):
```bash
chmod +x bin/tinylang
```

### Запуск програми

**Інтерактивний режим (REPL):**
```bash
./bin/tinylang
```

**Виконання файлу:**
```bash
./bin/tinylang -f program.tl
```

**Режим налагодження:**
```bash
./bin/tinylang -d -f program.tl
```

---

## Урок 1: Вивід та змінні

### Вивід тексту

Найпростіша програма виводить текст на екран:

```tinylang
print "Hello, World!"
```

**Запустіть:**
```bash
./bin/tinylang -f hello.tl
```

**Результат:**
```
Hello, World!
```

### Змінні

Змінні зберігають значення для подальшого використання:

```tinylang
set name = "Alice"
print name
```

**Результат:**
```
Alice
```

### Типи даних

TinyLang підтримує числа та рядки:

```tinylang
set age = 25
set name = "Bob"
set pi = 3.14

print age
print name
print pi
```

**Результат:**
```
25
Bob
3.14
```

### Вправа 1.1

Створіть програму, яка:
1. Зберігає ваше ім'я у змінній
2. Зберігає ваш вік у змінній
3. Виводить обидва значення

<details>
<summary>Розв'язок</summary>

```tinylang
set myName = "Іван"
set myAge = 20
print myName
print myAge
```
</details>

---

## Урок 2: Арифметичні операції

### Основні операції

TinyLang підтримує чотири арифметичні операції:

```tinylang
set a = 10
set b = 3

set sum = a + b
set diff = a - b
set prod = a * b
set quot = a / b

print sum    # 13
print diff   # 7
print prod   # 30
print quot   # 3.333...
```

### Порядок операцій

TinyLang дотримується математичного порядку операцій:

```tinylang
set result1 = 2 + 3 * 4
print result1  # 14 (спочатку 3*4, потім +2)

set result2 = (2 + 3) * 4
print result2  # 20 (спочатку 2+3, потім *4)
```

### Складні вирази

```tinylang
set x = 5
set y = 10
set z = 3

set result = (x + y) * z - x / y
print result  # 44.5
```

### Вправа 2.1

Обчисліть площу прямокутника зі сторонами 15 та 8.

<details>
<summary>Розв'язок</summary>

```tinylang
set length = 15
set width = 8
set area = length * width
print area  # 120
```
</details>

### Вправа 2.2

Обчисліть середнє арифметичне трьох чисел: 10, 20, 30.

<details>
<summary>Розв'язок</summary>

```tinylang
set num1 = 10
set num2 = 20
set num3 = 30
set average = (num1 + num2 + num3) / 3
print average  # 20
```
</details>

---

## Урок 3: Умовні конструкції

### Оператор if-then-end

Виконує код тільки якщо умова істинна:

```tinylang
set age = 18

if age >= 18 then
    print "Ви повнолітній"
end
```

### Оператор if-then-else-end

Виконує один з двох блоків коду:

```tinylang
set score = 75

if score >= 60 then
    print "Passed"
else
    print "Failed"
end
```

### Оператори порівняння

- `==` - дорівнює
- `!=` - не дорівнює
- `<` - менше
- `<=` - менше або дорівнює
- `>` - більше
- `>=` - більше або дорівнює

```tinylang
set x = 10
set y = 20

if x < y then
    print "x менше за y"
end

if x != y then
    print "x не дорівнює y"
end
```

### Вкладені умови

```tinylang
set score = 85

if score >= 90 then
    print "Відмінно"
else
    if score >= 70 then
        print "Добре"
    else
        print "Задовільно"
    end
end
```

### Вправа 3.1

Напишіть програму, яка перевіряє чи число додатнє, від'ємне чи нуль.

<details>
<summary>Розв'язок</summary>

```tinylang
set num = -5

if num > 0 then
    print "Додатнє"
else
    if num < 0 then
        print "Від'ємне"
    else
        print "Нуль"
    end
end
```
</details>

### Вправа 3.2

Напишіть програму, яка визначає чи рік високосний (ділиться на 4).

<details>
<summary>Розв'язок</summary>

```tinylang
set year = 2024
set remainder = year - (year / 4) * 4

if remainder == 0 then
    print "Високосний рік"
else
    print "Невисокосний рік"
end
```
</details>

---

## Урок 4: Цикли

### Цикл while

Виконує код поки умова істинна:

```tinylang
set counter = 0

while counter < 5 do
    print counter
    set counter = counter + 1
end
```

**Результат:**
```
0
1
2
3
4
```

### Сума чисел

```tinylang
set i = 1
set sum = 0

while i <= 10 do
    set sum = sum + i
    set i = i + 1
end

print sum  # 55
```

### Таблиця множення

```tinylang
set num = 5
set i = 1

while i <= 10 do
    set result = num * i
    print result
    set i = i + 1
end
```

### Вправа 4.1

Виведіть всі числа від 10 до 1 у зворотному порядку.

<details>
<summary>Розв'язок</summary>

```tinylang
set i = 10

while i >= 1 do
    print i
    set i = i - 1
end
```
</details>

### Вправа 4.2

Обчисліть факторіал числа 5 за допомогою циклу.

<details>
<summary>Розв'язок</summary>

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
</details>

---

## Урок 5: Функції

### Оголошення функції

Функції дозволяють повторно використовувати код:

```tinylang
func greet(name)
    print "Hello, "
    print name
end

greet("Alice")
greet("Bob")
```

### Повернення значення

Функції можуть повертати значення:

```tinylang
func add(a, b)
    return a + b
end

set result = add(5, 3)
print result  # 8
```

### Множинні параметри

```tinylang
func calculate(x, y, z)
    set sum = x + y + z
    set avg = sum / 3
    return avg
end

set average = calculate(10, 20, 30)
print average  # 20
```

### Локальні змінні

Змінні всередині функції є локальними:

```tinylang
set global = 100

func test(param)
    set local = 50
    print param   # параметр функції
    print global  # глобальна змінна доступна
end

test(25)
# print local  # Помилка: local не існує тут
```

### Вправа 5.1

Напишіть функцію `square`, яка приймає число і повертає його квадрат.

<details>
<summary>Розв'язок</summary>

```tinylang
func square(n)
    return n * n
end

set result = square(7)
print result  # 49
```
</details>

### Вправа 5.2

Напишіть функцію `max`, яка приймає два числа і повертає більше з них.

<details>
<summary>Розв'язок</summary>

```tinylang
func max(a, b)
    if a > b then
        return a
    else
        return b
    end
end

set result = max(15, 23)
print result  # 23
```
</details>

---

## Урок 6: Рекурсія

### Що таке рекурсія?

Рекурсія - це коли функція викликає саму себе.

### Факторіал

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

**Як це працює:**
```
factorial(5)
= 5 * factorial(4)
= 5 * 4 * factorial(3)
= 5 * 4 * 3 * factorial(2)
= 5 * 4 * 3 * 2 * factorial(1)
= 5 * 4 * 3 * 2 * 1
= 120
```

### Числа Фібоначчі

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

**Результат:**
```
0
1
1
2
3
5
8
13
21
34
```

### Сума чисел від 1 до n

```tinylang
func sumUpTo(n)
    if n <= 0 then
        return 0
    else
        return n + sumUpTo(n - 1)
    end
end

set result = sumUpTo(10)
print result  # 55
```

### Вправа 6.1

Напишіть рекурсивну функцію `power(base, exp)`, яка обчислює base^exp.

<details>
<summary>Розв'язок</summary>

```tinylang
func power(base, exp)
    if exp == 0 then
        return 1
    else
        return base * power(base, exp - 1)
    end
end

set result = power(2, 5)
print result  # 32
```
</details>

### Вправа 6.2

Напишіть рекурсивну функцію `countdown(n)`, яка виводить числа від n до 0.

<details>
<summary>Розв'язок</summary>

```tinylang
func countdown(n)
    if n >= 0 then
        print n
        countdown(n - 1)
    end
    return 0
end

countdown(5)
```
</details>

---

## Практичні вправи

### Вправа 1: Калькулятор

Створіть програму-калькулятор з функціями для додавання, віднімання, множення та ділення.

<details>
<summary>Розв'язок</summary>

```tinylang
func add(a, b)
    return a + b
end

func subtract(a, b)
    return a - b
end

func multiply(a, b)
    return a * b
end

func divide(a, b)
    return a / b
end

set x = 10
set y = 3

print add(x, y)       # 13
print subtract(x, y)  # 7
print multiply(x, y)  # 30
print divide(x, y)    # 3.333...
```
</details>

### Вправа 2: Перевірка простого числа

Напишіть функцію, яка перевіряє чи є число простим (ділиться тільки на 1 та себе).

<details>
<summary>Розв'язок</summary>

```tinylang
func isPrime(n)
    if n <= 1 then
        return 0
    end

    set i = 2
    while i < n do
        set remainder = n - (n / i) * i
        if remainder == 0 then
            return 0
        end
        set i = i + 1
    end

    return 1
end

set result = isPrime(17)
if result == 1 then
    print "Просте число"
else
    print "Не просте число"
end
```
</details>

### Вправа 3: Послідовність Фібоначчі (нерекурсивна)

Виведіть перші 15 чисел Фібоначчі без використання рекурсії.

<details>
<summary>Розв'язок</summary>

```tinylang
set a = 0
set b = 1
set count = 0

while count < 15 do
    print a
    set temp = a + b
    set a = b
    set b = temp
    set count = count + 1
end
```
</details>

### Вправа 4: Найбільший спільний дільник (НСД)

Реалізуйте алгоритм Евкліда для знаходження НСД двох чисел.

<details>
<summary>Розв'язок</summary>

```tinylang
func gcd(a, b)
    while b != 0 do
        set remainder = a - (a / b) * b
        set a = b
        set b = remainder
    end
    return a
end

set result = gcd(48, 18)
print result  # 6
```
</details>

### Вправа 5: Сума цифр числа

Напишіть функцію, яка обчислює суму цифр числа (наприклад, 123 → 6).

<details>
<summary>Підказка</summary>

Використайте ділення та віднімання для отримання окремих цифр.

```tinylang
func sumDigits(n)
    set sum = 0
    while n > 0 do
        set digit = n - (n / 10) * 10
        set sum = sum + digit
        set n = n / 10
    end
    return sum
end

set result = sumDigits(12345)
print result  # 15
```
</details>

### Вправа 6: Трикутник чисел

Виведіть трикутник чисел:
```
1
1 2
1 2 3
1 2 3 4
1 2 3 4 5
```

<details>
<summary>Розв'язок</summary>

```tinylang
set row = 1
while row <= 5 do
    set col = 1
    while col <= row do
        print col
        set col = col + 1
    end
    set row = row + 1
end
```
</details>

---

## Поради для успіху

### 1. Експериментуйте

Змінюйте приклади та дивіться що станеться. Не бійтеся помилок!

### 2. Використовуйте режим налагодження

```bash
./bin/tinylang -d -f program.tl
```

Це покаже вам токени та AST, допоможе зрозуміти як працює інтерпретатор.

### 3. Пишіть коментарі

```tinylang
# Це коментар - він пояснює код
set x = 10  # Встановлюємо x рівним 10
```

### 4. Розбивайте складні задачі на функції

Замість одного великого блоку коду, створіть кілька маленьких функцій.

### 5. Тестуйте покроково

Тестуйте кожну частину програми окремо перед об'єднанням.

---

## Наступні кроки

Після завершення цього туторіалу ви можете:

1. Читати [Language Specification](LANGUAGE_SPEC.md) для деталей про синтаксис
2. Вивчати [Examples](EXAMPLES.md) для більш складних прикладів
3. Читати [Architecture](ARCHITECTURE.md) щоб зрозуміти як працює інтерпретатор
4. Спробувати розширити TinyLang новими можливостями ([Development Guide](DEVELOPMENT.md))

Вітаємо з завершенням туторіалу! 🎉

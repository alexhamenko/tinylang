# TinyLang Examples

Цей документ містить детальні пояснення прикладів програм TinyLang з директорії `examples/`.

## Зміст

1. [Hello World](#hello-world)
2. [Fibonacci Numbers](#fibonacci-numbers)
3. [Factorial](#factorial)

---

## Hello World

**Файл:** `examples/hello.tl`

```tinylang
# examples/hello.tl

print "Hello, World!"
print "Вітаємо у TinyLang!"

set name = "Василь"
print "Привіт, "
print name
```

### Опис

Це найпростіша програма TinyLang, яка демонструє базові можливості:

1. **Коментарі** - рядок `# examples/hello.tl` є коментарем
2. **Вивід рядків** - `print "Hello, World!"` виводить текст
3. **Підтримка Unicode** - "Вітаємо у TinyLang!" показує роботу з українськими символами
4. **Змінні** - `set name = "Василь"` зберігає значення у змінній
5. **Використання змінних** - `print name` виводить значення змінної

### Запуск

```bash
./bin/tinylang -f examples/hello.tl
```

### Очікуваний результат

```
Hello, World!
Вітаємо у TinyLang!
Привіт,
Василь
```

### Що тут відбувається

1. **Рядок 3:** Виводить англійське привітання
2. **Рядок 4:** Виводить українське привітання (демонстрація UTF-8)
3. **Рядок 6:** Створює змінну `name` зі значенням "Василь"
4. **Рядок 7:** Виводить рядок "Привіт, "
5. **Рядок 8:** Виводить значення змінної `name`

### Навчальні цілі

- Базовий синтаксис TinyLang
- Використання `print` для виводу
- Оголошення змінних з `set`
- Робота з рядковими літералами
- Коментарі починаються з `#`

---

## Fibonacci Numbers

**Файл:** `examples/fibonacci.tl`

```tinylang
# examples/fibonacci.tl
# Числа Фібоначчі

set n = 10
set a = 0
set b = 1
set i = 0

print "Перші 10 чисел Фібоначчі:"

while i < n do
    print a
    set temp = a
    set a = b
    set b = temp + b
    set i = i + 1
end
```

### Опис

Ця програма обчислює та виводить перші 10 чисел послідовності Фібоначчі. Послідовність Фібоначчі - це серія чисел, де кожне наступне число є сумою двох попередніх.

Послідовність: 0, 1, 1, 2, 3, 5, 8, 13, 21, 34, ...

### Запуск

```bash
./bin/tinylang -f examples/fibonacci.tl
```

### Очікуваний результат

```
Перші 10 чисел Фібоначчі:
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

### Покрокове пояснення

#### Ініціалізація (рядки 4-7)

```tinylang
set n = 10    # Кількість чисел для виведення
set a = 0     # Перше число Фібоначчі
set b = 1     # Друге число Фібоначчі
set i = 0     # Лічильник циклу
```

- `n` - скільки чисел Фібоначчі ми хочемо вивести
- `a` та `b` - два перших числа послідовності (0 та 1)
- `i` - лічильник для відстеження ітерацій

#### Основний цикл (рядки 11-17)

```tinylang
while i < n do
    print a              # Виводимо поточне число
    set temp = a         # Зберігаємо a у тимчасовій змінній
    set a = b            # a стає b
    set b = temp + b     # b стає сумою старих a та b
    set i = i + 1        # Збільшуємо лічильник
end
```

**Ітерація по ітерації:**

| Ітерація | i | a (вивід) | b | temp | нове a | нове b |
|----------|---|-----------|---|------|--------|--------|
| 1 | 0 | 0 | 1 | 0 | 1 | 1 |
| 2 | 1 | 1 | 1 | 1 | 1 | 2 |
| 3 | 2 | 1 | 2 | 1 | 2 | 3 |
| 4 | 3 | 2 | 3 | 2 | 3 | 5 |
| 5 | 4 | 3 | 5 | 3 | 5 | 8 |
| 6 | 5 | 5 | 8 | 5 | 8 | 13 |
| 7 | 6 | 8 | 13 | 8 | 13 | 21 |
| 8 | 7 | 13 | 21 | 13 | 21 | 34 |
| 9 | 8 | 21 | 34 | 21 | 34 | 55 |
| 10 | 9 | 34 | 55 | 34 | 55 | 89 |

### Алгоритм

1. **Вивести** поточне значення `a`
2. **Зберегти** `a` в `temp`
3. **Оновити** `a` значенням `b`
4. **Обчислити** нове `b` як суму старих `a` (temp) та `b`
5. **Повторити** поки не буде виведено `n` чисел

### Навчальні цілі

- Використання циклу `while`
- Маніпулювання змінними всередині циклу
- Тимчасові змінні для обміну значень
- Обчислення математичних послідовностей
- Лічильники циклів

### Модифікації

**Вивести більше чисел:**
```tinylang
set n = 20  # Замість 10
```

**Починати з різних значень:**
```tinylang
set a = 1
set b = 1
# Послідовність: 1, 1, 2, 3, 5, 8, ...
```

---

## Factorial

**Файл:** `examples/factorial.tl`

```tinylang
# examples/factorial.tl
# Обчислення факторіалу

set n = 5
set result = 1
set i = 1

while i <= n do
    set result = result * i
    set i = i + 1
end

print "Факторіал 5 = "
print result
```

### Опис

Ця програма обчислює факторіал числа 5. Факторіал n (позначається як n!) - це добуток всіх натуральних чисел від 1 до n.

Наприклад: 5! = 5 × 4 × 3 × 2 × 1 = 120

### Запуск

```bash
./bin/tinylang -f examples/factorial.tl
```

### Очікуваний результат

```
Факторіал 5 =
120
```

### Покрокове пояснення

#### Ініціалізація (рядки 4-6)

```tinylang
set n = 5         # Число, для якого обчислюємо факторіал
set result = 1    # Початкове значення результату
set i = 1         # Лічильник, починаємо з 1
```

- `n` - число для обчислення факторіалу
- `result` - накопичувач результату (починаємо з 1)
- `i` - лічильник від 1 до n

#### Основний цикл (рядки 8-11)

```tinylang
while i <= n do
    set result = result * i    # Множимо result на поточне i
    set i = i + 1              # Збільшуємо лічильник
end
```

**Ітерація по ітерації:**

| Ітерація | i | result перед | result * i | result після |
|----------|---|--------------|------------|--------------|
| 1 | 1 | 1 | 1 × 1 | 1 |
| 2 | 2 | 1 | 1 × 2 | 2 |
| 3 | 3 | 2 | 2 × 3 | 6 |
| 4 | 4 | 6 | 6 × 4 | 24 |
| 5 | 5 | 24 | 24 × 5 | 120 |

#### Вивід результату (рядки 13-14)

```tinylang
print "Факторіал 5 = "
print result    # 120
```

### Алгоритм

1. **Ініціалізувати** `result = 1`
2. **Для кожного** числа від 1 до n:
   - Помножити `result` на поточне число
3. **Вивести** результат

### Математична формула

```
n! = 1 × 2 × 3 × ... × n
```

Спеціальні випадки:
- 0! = 1 (за визначенням)
- 1! = 1

### Навчальні цілі

- Цикл `while` з умовою `<=`
- Акумулювання результату (паттерн накопичення)
- Інкремент лічильника
- Множення в циклі
- Виведення змішаного тексту та чисел

### Модифікації

**Обчислити факторіал іншого числа:**
```tinylang
set n = 7  # 7! = 5040
```

**Факторіал з функцією (ітеративний):**
```tinylang
func factorial(n)
    set result = 1
    set i = 1
    while i <= n do
        set result = result * i
        set i = i + 1
    end
    return result
end

set answer = factorial(5)
print answer
```

**Факторіал з функцією (рекурсивний):**
```tinylang
func factorial(n)
    if n <= 1 then
        return 1
    else
        return n * factorial(n - 1)
    end
end

set answer = factorial(5)
print answer
```

### Обмеження

Через обмеження типів даних, дуже великі факторіали можуть призвести до переповнення:

- 10! = 3,628,800
- 15! = 1,307,674,368,000
- 20! = 2,432,902,008,176,640,000

---

## Додаткові приклади

Нижче наведені додаткові приклади, які ви можете спробувати.

### Приклад: Сума чисел від 1 до N

```tinylang
# Сума чисел від 1 до 100
set n = 100
set sum = 0
set i = 1

while i <= n do
    set sum = sum + i
    set i = i + 1
end

print "Сума чисел від 1 до 100:"
print sum  # 5050
```

### Приклад: Таблиця множення

```tinylang
# Таблиця множення на 7
set num = 7
set i = 1

print "Таблиця множення на 7:"

while i <= 10 do
    set result = num * i
    print result
    set i = i + 1
end
```

### Приклад: Перевірка парності

```tinylang
# Перевірка чи число парне
set num = 42
set remainder = num - (num / 2) * 2

if remainder == 0 then
    print "Число парне"
else
    print "Число непарне"
end
```

### Приклад: Знаходження максимуму

```tinylang
# Знаходження максимуму з трьох чисел
func max3(a, b, c)
    set maxVal = a

    if b > maxVal then
        set maxVal = b
    end

    if c > maxVal then
        set maxVal = c
    end

    return maxVal
end

set result = max3(15, 42, 28)
print result  # 42
```

### Приклад: Степінь числа

```tinylang
# Обчислення 2^10
set base = 2
set exponent = 10
set result = 1
set i = 0

while i < exponent do
    set result = result * base
    set i = i + 1
end

print "2^10 = "
print result  # 1024
```

### Приклад: Найбільший спільний дільник (НСД)

```tinylang
# Алгоритм Евкліда для НСД(48, 18)
set a = 48
set b = 18

while b != 0 do
    set remainder = a - (a / b) * b
    set a = b
    set b = remainder
end

print "НСД = "
print a  # 6
```

### Приклад: Рекурсивна сума цифр

```tinylang
# Сума цифр числа 12345
set num = 12345
set sum = 0

while num > 0 do
    set digit = num - (num / 10) * 10
    set sum = sum + digit
    set num = num / 10
end

print "Сума цифр:"
print sum  # 15
```

---

## Поради для написання власних програм

### 1. Почніть просто

Перш ніж писати складну програму, перевірте базові операції:

```tinylang
# Тест базових операцій
set a = 5
set b = 3
print a + b
print a - b
print a * b
print a / b
```

### 2. Використовуйте коментарі

```tinylang
# Описуйте що робить код
set counter = 0  # Лічильник ітерацій

# Головний цикл обробки
while counter < 10 do
    # Тіло циклу
    set counter = counter + 1
end
```

### 3. Тестуйте покроково

Додавайте `print` для перевірки проміжних значень:

```tinylang
set x = 10
print x  # Перевірка початкового значення

set x = x * 2
print x  # Перевірка після операції
```

### 4. Розбивайте на функції

Замість:
```tinylang
# Великий блок коду
set a = 5
set b = 10
set sum = a + b
set product = a * b
print sum
print product
```

Краще:
```tinylang
func calculate(a, b)
    set sum = a + b
    set product = a * b
    print sum
    print product
    return sum
end

calculate(5, 10)
```

### 5. Використовуйте режим налагодження

```bash
./bin/tinylang -d -f myprogram.tl
```

Це покаже вам токени та AST, що допоможе знайти помилки.

---

## Спільні патерни програмування

### Патерн: Накопичення

```tinylang
set accumulator = 0  # або 1 для множення

while condition do
    set accumulator = accumulator + value  # або * для множення
end
```

### Патерн: Лічильник

```tinylang
set counter = 0

while counter < limit do
    # Тіло циклу
    set counter = counter + 1
end
```

### Патерн: Обмін значень

```tinylang
set temp = a
set a = b
set b = temp
```

### Патерн: Пошук мінімуму/максимуму

```tinylang
set max = first_value

while more_values do
    if current_value > max then
        set max = current_value
    end
end
```

### Патерн: Рекурсивна функція

```tinylang
func recursive(n)
    if base_case then
        return base_value
    else
        return recursive(n - 1)  # або інший крок
    end
end
```

---

## Наступні кроки

Після вивчення цих прикладів:

1. Спробуйте модифікувати існуючі приклади
2. Створіть власні програми
3. Вивчіть [TUTORIAL.md](TUTORIAL.md) для більш детального навчання
4. Прочитайте [LANGUAGE_SPEC.md](LANGUAGE_SPEC.md) для повної специфікації мови

Успіхів у програмуванні на TinyLang! 🚀

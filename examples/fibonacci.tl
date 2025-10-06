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
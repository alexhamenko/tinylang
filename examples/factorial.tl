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
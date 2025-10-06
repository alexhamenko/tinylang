<?php

namespace TinyLang\Lexer;

class Token
{
    public function __construct(
        public string $type,
        public mixed $value,
        public int $line = 1,
        public int $column = 1
    ) {}

    public function __toString(): string
    {
        return "Token({$this->type}, {$this->value}, line:{$this->line}, col:{$this->column})";
    }

    public function is(string $type): bool
    {
        return $this->type === $type;
    }
}
<?php

namespace TinyLang\Lexer;

class Lexer
{
    private int $pos = 0;
    private int $line = 1;
    private int $column = 1;
    private string $text;
    private int $length;

    private const KEYWORDS = [
        'set' => 'SET',
        'print' => 'PRINT',
        'if' => 'IF',
        'then' => 'THEN',
        'else' => 'ELSE',
        'end' => 'END',
        'while' => 'WHILE',
        'do' => 'DO',
        'for' => 'FOR',
        'func' => 'FUNC',
        'return' => 'RETURN',
    ];

    public function __construct(string $text)
    {
        $this->text = $text;
        $this->length = strlen($text);
    }

    private function currentChar(): ?string
    {
        if ($this->pos >= $this->length) {
            return null;
        }
        return $this->text[$this->pos];
    }

    private function peek(int $offset = 1): ?string
    {
        $pos = $this->pos + $offset;
        if ($pos >= $this->length) {
            return null;
        }
        return $this->text[$pos];
    }

    private function advance(): void
    {
        if ($this->pos < $this->length && $this->text[$this->pos] === "\n") {
            $this->line++;
            $this->column = 1;
        } else {
            $this->column++;
        }
        $this->pos++;
    }

    private function skipWhitespace(): void
    {
        while ($this->currentChar() !== null && ctype_space($this->currentChar())) {
            $this->advance();
        }
    }

    private function readNumber(): string
    {
        $number = '';
        while ($this->currentChar() !== null && (ctype_digit($this->currentChar()) || $this->currentChar() === '.')) {
            $number .= $this->currentChar();
            $this->advance();
        }
        return $number;
    }

    private function readIdentifier(): string
    {
        $identifier = '';
        while ($this->currentChar() !== null && (ctype_alnum($this->currentChar()) || $this->currentChar() === '_')) {
            $identifier .= $this->currentChar();
            $this->advance();
        }
        return $identifier;
    }

    private function readString(): string
    {
        $this->advance(); // Skip opening quote
        $string = '';
        while ($this->currentChar() !== null && $this->currentChar() !== '"') {
            if ($this->currentChar() === '\\' && $this->peek() === '"') {
                $this->advance();
                $string .= '"';
                $this->advance();
            } else {
                $string .= $this->currentChar();
                $this->advance();
            }
        }
        $this->advance(); // Skip closing quote
        return $string;
    }

    public function tokenize(): array
    {
        $tokens = [];

        while ($this->currentChar() !== null) {
            $char = $this->currentChar();

            // Skip whitespace
            if (ctype_space($char)) {
                $this->skipWhitespace();
                continue;
            }

            // Skip comments
            if ($char === '#') {
                while ($this->currentChar() !== null && $this->currentChar() !== "\n") {
                    $this->advance();
                }
                continue;
            }

            // Numbers
            if (ctype_digit($char)) {
                $line = $this->line;
                $col = $this->column;
                $number = $this->readNumber();
                $tokens[] = new Token('NUMBER', $number, $line, $col);
                continue;
            }

            // Identifiers and keywords
            if (ctype_alpha($char) || $char === '_') {
                $line = $this->line;
                $col = $this->column;
                $identifier = $this->readIdentifier();

                $type = self::KEYWORDS[$identifier] ?? 'IDENTIFIER';
                $tokens[] = new Token($type, $identifier, $line, $col);
                continue;
            }

            // Strings
            if ($char === '"') {
                $line = $this->line;
                $col = $this->column;
                $string = $this->readString();
                $tokens[] = new Token('STRING', $string, $line, $col);
                continue;
            }

            // Operators and punctuation
            $line = $this->line;
            $col = $this->column;

            switch ($char) {
                case '+':
                    $tokens[] = new Token('PLUS', '+', $line, $col);
                    $this->advance();
                    break;
                case '-':
                    $tokens[] = new Token('MINUS', '-', $line, $col);
                    $this->advance();
                    break;
                case '*':
                    $tokens[] = new Token('MULTIPLY', '*', $line, $col);
                    $this->advance();
                    break;
                case '/':
                    $tokens[] = new Token('DIVIDE', '/', $line, $col);
                    $this->advance();
                    break;
                case '=':
                    if ($this->peek() === '=') {
                        $tokens[] = new Token('EQUALS', '==', $line, $col);
                        $this->advance();
                        $this->advance();
                    } else {
                        $tokens[] = new Token('ASSIGN', '=', $line, $col);
                        $this->advance();
                    }
                    break;
                case '!':
                    if ($this->peek() === '=') {
                        $tokens[] = new Token('NOT_EQUALS', '!=', $line, $col);
                        $this->advance();
                        $this->advance();
                    } else {
                        throw new \Exception("Unexpected character '!' at line {$line}, column {$col}");
                    }
                    break;
                case '<':
                    if ($this->peek() === '=') {
                        $tokens[] = new Token('LESS_EQUALS', '<=', $line, $col);
                        $this->advance();
                        $this->advance();
                    } else {
                        $tokens[] = new Token('LESS', '<', $line, $col);
                        $this->advance();
                    }
                    break;
                case '>':
                    if ($this->peek() === '=') {
                        $tokens[] = new Token('GREATER_EQUALS', '>=', $line, $col);
                        $this->advance();
                        $this->advance();
                    } else {
                        $tokens[] = new Token('GREATER', '>', $line, $col);
                        $this->advance();
                    }
                    break;
                case '(':
                    $tokens[] = new Token('LPAREN', '(', $line, $col);
                    $this->advance();
                    break;
                case ')':
                    $tokens[] = new Token('RPAREN', ')', $line, $col);
                    $this->advance();
                    break;
                case ',':
                    $tokens[] = new Token('COMMA', ',', $line, $col);
                    $this->advance();
                    break;
                default:
                    throw new \Exception("Unexpected character '{$char}' at line {$line}, column {$col}");
            }
        }

        $tokens[] = new Token('EOF', null, $this->line, $this->column);
        return $tokens;
    }
}

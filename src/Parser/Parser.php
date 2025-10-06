<?php

namespace TinyLang\Parser;

use TinyLang\Lexer\Token;

class Parser
{
    private array $tokens;
    private int $pos = 0;

    public function __construct(array $tokens)
    {
        $this->tokens = $tokens;
    }

    private function currentToken(): Token
    {
        return $this->tokens[$this->pos];
    }

    private function advance(): void
    {
        if ($this->currentToken()->type !== 'EOF') {
            $this->pos++;
        }
    }

    private function expect(string $type): Token
    {
        $token = $this->currentToken();
        if ($token->type !== $type) {
            throw new \Exception("Expected {$type}, got {$token->type} at line {$token->line}, column {$token->column}");
        }
        $this->advance();
        return $token;
    }

    public function parse(): array
    {
        $statements = [];

        while ($this->currentToken()->type !== 'EOF') {
            $statements[] = $this->statement();
        }

        return $statements;
    }

    private function statement(): array
    {
        $token = $this->currentToken();

        switch ($token->type) {
            case 'SET':
                return $this->setStatement();
            case 'PRINT':
                return $this->printStatement();
            case 'IF':
                return $this->ifStatement();
            case 'WHILE':
                return $this->whileStatement();
            case 'FUNC':
                return $this->funcStatement();
            case 'RETURN':
                return $this->returnStatement();
            default:
                throw new \Exception("Unexpected token {$token->type} at line {$token->line}, column {$token->column}");
        }
    }

    private function setStatement(): array
    {
        $this->expect('SET');
        $name = $this->expect('IDENTIFIER');
        $this->expect('ASSIGN');
        $value = $this->expression();

        return [
            'type' => 'set',
            'name' => $name->value,
            'value' => $value
        ];
    }

    private function printStatement(): array
    {
        $this->expect('PRINT');
        $value = $this->expression();

        return [
            'type' => 'print',
            'value' => $value
        ];
    }

    private function ifStatement(): array
    {
        $this->expect('IF');
        $condition = $this->expression();
        $this->expect('THEN');

        $thenBlock = [];
        while ($this->currentToken()->type !== 'ELSE' && $this->currentToken()->type !== 'END') {
            $thenBlock[] = $this->statement();
        }

        $elseBlock = [];
        if ($this->currentToken()->type === 'ELSE') {
            $this->advance();
            while ($this->currentToken()->type !== 'END') {
                $elseBlock[] = $this->statement();
            }
        }

        $this->expect('END');

        return [
            'type' => 'if',
            'condition' => $condition,
            'then' => $thenBlock,
            'else' => $elseBlock
        ];
    }

    private function whileStatement(): array
    {
        $this->expect('WHILE');
        $condition = $this->expression();
        $this->expect('DO');

        $body = [];
        while ($this->currentToken()->type !== 'END') {
            $body[] = $this->statement();
        }

        $this->expect('END');

        return [
            'type' => 'while',
            'condition' => $condition,
            'body' => $body
        ];
    }

    private function funcStatement(): array
    {
        $this->expect('FUNC');
        $name = $this->expect('IDENTIFIER');
        $this->expect('LPAREN');

        $params = [];
        if ($this->currentToken()->type !== 'RPAREN') {
            $params[] = $this->expect('IDENTIFIER')->value;
            while ($this->currentToken()->type === 'COMMA') {
                $this->advance();
                $params[] = $this->expect('IDENTIFIER')->value;
            }
        }

        $this->expect('RPAREN');

        $body = [];
        while ($this->currentToken()->type !== 'END') {
            $body[] = $this->statement();
        }

        $this->expect('END');

        return [
            'type' => 'func',
            'name' => $name->value,
            'params' => $params,
            'body' => $body
        ];
    }

    private function returnStatement(): array
    {
        $this->expect('RETURN');
        $value = $this->expression();

        return [
            'type' => 'return',
            'value' => $value
        ];
    }

    private function expression(): array
    {
        return $this->comparison();
    }

    private function comparison(): array
    {
        $left = $this->additive();

        while (in_array($this->currentToken()->type, ['EQUALS', 'NOT_EQUALS', 'LESS', 'LESS_EQUALS', 'GREATER', 'GREATER_EQUALS'])) {
            $op = $this->currentToken()->type;
            $this->advance();
            $right = $this->additive();
            $left = [
                'type' => 'binary',
                'operator' => $op,
                'left' => $left,
                'right' => $right
            ];
        }

        return $left;
    }

    private function additive(): array
    {
        $left = $this->multiplicative();

        while (in_array($this->currentToken()->type, ['PLUS', 'MINUS'])) {
            $op = $this->currentToken()->type;
            $this->advance();
            $right = $this->multiplicative();
            $left = [
                'type' => 'binary',
                'operator' => $op,
                'left' => $left,
                'right' => $right
            ];
        }

        return $left;
    }

    private function multiplicative(): array
    {
        $left = $this->primary();

        while (in_array($this->currentToken()->type, ['MULTIPLY', 'DIVIDE'])) {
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

    private function primary(): array
    {
        $token = $this->currentToken();

        if ($token->type === 'NUMBER') {
            $this->advance();
            return [
                'type' => 'number',
                'value' => $token->value
            ];
        }

        if ($token->type === 'STRING') {
            $this->advance();
            return [
                'type' => 'string',
                'value' => $token->value
            ];
        }

        if ($token->type === 'IDENTIFIER') {
            $this->advance();

            // Function call
            if ($this->currentToken()->type === 'LPAREN') {
                $this->advance();
                $args = [];

                if ($this->currentToken()->type !== 'RPAREN') {
                    $args[] = $this->expression();
                    while ($this->currentToken()->type === 'COMMA') {
                        $this->advance();
                        $args[] = $this->expression();
                    }
                }

                $this->expect('RPAREN');

                return [
                    'type' => 'call',
                    'name' => $token->value,
                    'args' => $args
                ];
            }

            // Variable
            return [
                'type' => 'variable',
                'name' => $token->value
            ];
        }

        if ($token->type === 'LPAREN') {
            $this->advance();
            $expr = $this->expression();
            $this->expect('RPAREN');
            return $expr;
        }

        throw new \Exception("Unexpected token {$token->type} at line {$token->line}, column {$token->column}");
    }
}
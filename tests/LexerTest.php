<?php

namespace TinyLang\Tests;

use PHPUnit\Framework\TestCase;
use TinyLang\Lexer\Lexer;

class LexerTest extends TestCase
{
    public function testTokenizeNumber()
    {
        $lexer = new Lexer('42');
        $tokens = $lexer->tokenize();

        $this->assertEquals('NUMBER', $tokens[0]->type);
        $this->assertEquals(42, $tokens[0]->value);
    }

    public function testTokenizeString()
    {
        $lexer = new Lexer('"Hello"');
        $tokens = $lexer->tokenize();

        $this->assertEquals('STRING', $tokens[0]->type);
        $this->assertEquals('Hello', $tokens[0]->value);
    }

    public function testTokenizeKeywords()
    {
        $lexer = new Lexer('set print if while');
        $tokens = $lexer->tokenize();

        $this->assertEquals('SET', $tokens[0]->type);
        $this->assertEquals('PRINT', $tokens[1]->type);
        $this->assertEquals('IF', $tokens[2]->type);
        $this->assertEquals('WHILE', $tokens[3]->type);
    }
}
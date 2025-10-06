<?php


namespace TinyLang;

use TinyLang\Lexer\Lexer;
use TinyLang\Parser\Parser;
use TinyLang\Interpreter\Interpreter;

/**
 * Головний клас TinyLang - фасад для роботи з мовою
 */
class TinyLang
{
    private Interpreter $interpreter;
    private bool $debug;

    public function __construct(bool $debug = false)
    {
        $this->debug = $debug;
        $this->interpreter = new Interpreter($debug);
    }

    /**
     * Виконати код TinyLang
     */
    public function run(string $code): void
    {
        $lexer = new Lexer($code);
        $tokens = $lexer->tokenize();

        if ($this->debug) {
            $this->printTokens($tokens);
        }

        $parser = new Parser($tokens);
        $ast = $parser->parse();

        if ($this->debug) {
            $this->printAST($ast);
        }

        $this->interpreter->execute($ast);
    }

    /**
     * Виконати файл TinyLang
     */
    public function runFile(string $filename): void
    {
        if (!file_exists($filename)) {
            throw new \Exception("Файл не знайдено: {$filename}");
        }

        $code = file_get_contents($filename);
        $this->run($code);
    }

    /**
     * Інтерактивний режим (REPL)
     */
    public function repl(): void
    {
        echo "TinyLang REPL v1.0\n";
        echo "Введіть 'exit' для виходу\n\n";

        while (true) {
            echo "> ";
            $input = trim(fgets(STDIN));

            if ($input === 'exit' || $input === 'quit') {
                break;
            }

            if (empty($input)) {
                continue;
            }

            try {
                $this->run($input);
            } catch (\Exception $e) {
                echo "Помилка: " . $e->getMessage() . "\n";
            }
        }
    }

    private function printTokens(array $tokens): void
    {
        echo "=== ТОКЕНИ ===\n";
        foreach ($tokens as $token) {
            echo $token . "\n";
        }
        echo "\n";
    }

    private function printAST(array $ast): void
    {
        echo "=== AST ===\n";
        print_r($ast);
        echo "\n";
    }
}
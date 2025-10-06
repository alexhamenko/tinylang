<?php

namespace TinyLang\Interpreter;

class Interpreter
{
    private array $variables = [];
    private array $functions = [];
    private bool $debug = false;

    public function __construct(bool $debug = false)
    {
        $this->debug = $debug;
    }

    public function execute(array $ast): void
    {
        foreach ($ast as $statement) {
            $this->executeStatement($statement);
        }
    }

    public function setVariable(string $name, mixed $value): void
    {
        $this->variables[$name] = $value;
    }

    public function getVariable(string $name): mixed
    {
        return $this->variables[$name] ?? null;
    }

    private function executeStatement(array $statement): mixed
    {
        if ($this->debug) {
            echo "Executing: " . json_encode($statement) . "\n";
        }

        switch ($statement['type']) {
            case 'set':
                $value = $this->evaluateExpression($statement['value']);
                $this->variables[$statement['name']] = $value;
                return null;

            case 'print':
                $value = $this->evaluateExpression($statement['value']);
                echo $value . "\n";
                return null;

            case 'if':
                $condition = $this->evaluateExpression($statement['condition']);
                if ($condition) {
                    foreach ($statement['then'] as $stmt) {
                        $result = $this->executeStatement($stmt);
                        if ($result !== null && isset($result['return'])) {
                            return $result;
                        }
                    }
                } else {
                    foreach ($statement['else'] as $stmt) {
                        $result = $this->executeStatement($stmt);
                        if ($result !== null && isset($result['return'])) {
                            return $result;
                        }
                    }
                }
                return null;

            case 'while':
                while ($this->evaluateExpression($statement['condition'])) {
                    foreach ($statement['body'] as $stmt) {
                        $result = $this->executeStatement($stmt);
                        if ($result !== null && isset($result['return'])) {
                            return $result;
                        }
                    }
                }
                return null;

            case 'func':
                $this->functions[$statement['name']] = [
                    'params' => $statement['params'],
                    'body' => $statement['body']
                ];
                return null;

            case 'return':
                return [
                    'return' => true,
                    'value' => $this->evaluateExpression($statement['value'])
                ];

            default:
                throw new \Exception("Unknown statement type: {$statement['type']}");
        }
    }

    private function evaluateExpression(array $expr): mixed
    {
        switch ($expr['type']) {
            case 'number':
                return is_numeric($expr['value']) ? (float)$expr['value'] : 0;

            case 'string':
                return $expr['value'];

            case 'variable':
                if (!isset($this->variables[$expr['name']])) {
                    throw new \Exception("Undefined variable: {$expr['name']}");
                }
                return $this->variables[$expr['name']];

            case 'binary':
                $left = $this->evaluateExpression($expr['left']);
                $right = $this->evaluateExpression($expr['right']);
                return $this->evaluateBinaryOp($expr['operator'], $left, $right);

            case 'call':
                return $this->callFunction($expr['name'], $expr['args']);

            default:
                throw new \Exception("Unknown expression type: {$expr['type']}");
        }
    }

    private function evaluateBinaryOp(string $op, mixed $left, mixed $right): mixed
    {
        switch ($op) {
            case 'PLUS':
                return $left + $right;
            case 'MINUS':
                return $left - $right;
            case 'MULTIPLY':
                return $left * $right;
            case 'DIVIDE':
                if ($right == 0) {
                    throw new \Exception("Division by zero");
                }
                return $left / $right;
            case 'EQUALS':
                return $left == $right;
            case 'NOT_EQUALS':
                return $left != $right;
            case 'LESS':
                return $left < $right;
            case 'LESS_EQUALS':
                return $left <= $right;
            case 'GREATER':
                return $left > $right;
            case 'GREATER_EQUALS':
                return $left >= $right;
            default:
                throw new \Exception("Unknown operator: {$op}");
        }
    }

    private function callFunction(string $name, array $args): mixed
    {
        if (!isset($this->functions[$name])) {
            throw new \Exception("Undefined function: {$name}");
        }

        $func = $this->functions[$name];

        if (count($args) !== count($func['params'])) {
            throw new \Exception("Function {$name} expects " . count($func['params']) . " arguments, got " . count($args));
        }

        // Save current variables
        $savedVars = $this->variables;

        // Set parameters
        foreach ($func['params'] as $i => $param) {
            $this->variables[$param] = $this->evaluateExpression($args[$i]);
        }

        // Execute function body
        $returnValue = null;
        foreach ($func['body'] as $stmt) {
            $result = $this->executeStatement($stmt);
            if ($result !== null && isset($result['return'])) {
                $returnValue = $result['value'];
                break;
            }
        }

        // Restore variables
        $this->variables = $savedVars;

        return $returnValue;
    }
}
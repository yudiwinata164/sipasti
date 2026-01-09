<?php
class Proses {
    private array $rules = [];

    public function __construct(array $rulesData) {
        foreach ($rulesData as $rule) {
            $this->rules[] = new Rule(
                $rule['if'],
                $rule['then'],
                $rule['cf']
            );
        }
    }

    public function infer(array $facts): array {
        $results = [];

        foreach ($this->rules as $rule) {
            if (count(array_diff($rule->conditions, $facts)) === 0) {
                if (!isset($results[$rule->result])) {
                    $results[$rule->result] = $rule->cf;
                } else {
                    $results[$rule->result] =
                        Factor::combine(
                            $results[$rule->result],
                            $rule->cf
                        );
                }
            }
        }
        return $results;
    }
}

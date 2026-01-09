<?php
class Rule {
    public array $conditions;
    public string $result;
    public float $cf;

    public function __construct(array $conditions, string $result, float $cf) {
        $this->conditions = $conditions;
        $this->result = $result;
        $this->cf = $cf;
    }
}

<?php
class Factor {
    public static function combine(float $cf1, float $cf2): float {
        return $cf1 + $cf2 * (1 - $cf1);
    }
}

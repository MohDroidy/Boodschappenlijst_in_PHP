
<?php

class Validator
{
    public function string($value, $min = 1, $max = INF)
    {
        $length = strlen(trim($value));

        return $length >= $min && $length <= $max;
    }

    public function integer($value, $min = 1, $max = INF)
    {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return $value !== false
            && $value >= $min
            && $value <= $max;
    }

    public function decimal($value, $min = 0, $max = INF)
    {
        return is_numeric($value)
            && (float) $value >= $min
            && (float) $value <= $max;
    }
}

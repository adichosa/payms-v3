<?php

if (!function_exists('calculate_withholding_tax')) {

    /**
     * Compute withholding tax based on progressive tax brackets
     *
     * @param float $taxableIncome
     * @return float
     */
    function calculate_withholding_tax(float $taxableIncome): float
    {
        $tax = 0;
        $remainingIncome = $taxableIncome;

        // Example tax table (EDIT THIS BASED ON YOUR COUNTRY RULES)
        // Format: [amount_limit, rate]
        $brackets = [
            [10000, 0.05],     // 5% for first 10,000
            [20000, 0.10],     // 10% for next 20,000
            [30000, 0.15],     // 15% for next 30,000
            [PHP_FLOAT_MAX, 0.20] // 20% for the rest
        ];

        foreach ($brackets as $bracket) {
            [$limit, $rate] = $bracket;

            if ($remainingIncome <= 0) {
                break;
            }

            $taxableAmount = min($remainingIncome, $limit);
            $tax += $taxableAmount * $rate;
            $remainingIncome -= $taxableAmount;
        }

        return round($tax, 2); // round to 2 decimal places
    }
}

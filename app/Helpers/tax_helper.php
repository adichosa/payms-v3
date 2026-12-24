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

if (! function_exists('calculate_ph_semi_monthly_withholding_tax')) {
    /**
     * Calculate Philippine compensation withholding tax using BIR Annex E's
     * semi-monthly table, effective January 1, 2023 and onwards.
     */
    function calculate_ph_semi_monthly_withholding_tax(float $taxableCompensation): float
    {
        $taxableCompensation = max(0, $taxableCompensation);

        if ($taxableCompensation <= 10417) {
            return 0.0;
        }
        if ($taxableCompensation <= 16666) {
            return round(($taxableCompensation - 10417) * 0.15, 2);
        }
        if ($taxableCompensation <= 33332) {
            return round(937.50 + (($taxableCompensation - 16667) * 0.20), 2);
        }
        if ($taxableCompensation <= 83332) {
            return round(4270.70 + (($taxableCompensation - 33333) * 0.25), 2);
        }
        if ($taxableCompensation <= 333332) {
            return round(16770.70 + (($taxableCompensation - 83333) * 0.30), 2);
        }

        return round(91770.70 + (($taxableCompensation - 333333) * 0.35), 2);
    }
}

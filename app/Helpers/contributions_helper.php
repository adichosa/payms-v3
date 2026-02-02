<?php

if (!function_exists('computeGovContribs')) {
    function computeGovContribs(float $monthlySalary): array
    {
        // --- SSS (TABLE BASED) ---
        $sss = getSssContribution($monthlySalary);

        // --- PhilHealth ---
        $phMin = 10000;
        $phMax = 100000;
        $phBase = min(max($monthlySalary, $phMin), $phMax);

        $philhealthEmployee = round($phBase * 0.025, 2);
        $philhealthEmployer = round($phBase * 0.025, 2);

        // --- Pag-IBIG ---
        $pgBase = min($monthlySalary, 10000);
        $pagibigEmployee = round($pgBase * 0.02, 2);
        $pagibigEmployer = round($pgBase * 0.02, 2);

        return [
            'sss' => $sss,
            'philhealth' => [
                'employee' => $philhealthEmployee,
                'employer' => $philhealthEmployer,
                'total'    => $philhealthEmployee + $philhealthEmployer
            ],
            'pagibig' => [
                'employee' => $pagibigEmployee,
                'employer' => $pagibigEmployer,
                'total'    => $pagibigEmployee + $pagibigEmployer
            ],
        ];
    }
}

if (!function_exists('getSssTable')) {
    function getSssTable(): array
    {
        return [
            ['min' => 0,     'max' => 5249.99,  'msc' => 5000,  'er' => 500,  'ee' => 250,  'ec' => 10],
            ['min' => 5250,  'max' => 5749.99,  'msc' => 5500,  'er' => 550,  'ee' => 275,  'ec' => 10],
            ['min' => 5750,  'max' => 6249.99,  'msc' => 6000,  'er' => 600,  'ee' => 300,  'ec' => 10],
            ['min' => 6250,  'max' => 6749.99,  'msc' => 6500,  'er' => 650,  'ee' => 325,  'ec' => 10],
            ['min' => 6750,  'max' => 7249.99,  'msc' => 7000,  'er' => 700,  'ee' => 350,  'ec' => 10],
            ['min' => 7250,  'max' => 7749.99,  'msc' => 7500,  'er' => 750,  'ee' => 375,  'ec' => 10],
            ['min' => 7750,  'max' => 8249.99,  'msc' => 8000,  'er' => 800,  'ee' => 400,  'ec' => 10],
            ['min' => 8250,  'max' => 8749.99,  'msc' => 8500,  'er' => 850,  'ee' => 425,  'ec' => 10],
            ['min' => 8750,  'max' => 9249.99,  'msc' => 9000,  'er' => 900,  'ee' => 450,  'ec' => 10],
            ['min' => 9250,  'max' => 9749.99,  'msc' => 9500,  'er' => 950,  'ee' => 475,  'ec' => 10],
            // ... continue pattern ...
            ['min' => 34750, 'max' => 35249.99, 'msc' => 35000, 'er' => 3500, 'ee' => 1750, 'ec' => 30],
        ];
    }
}

if (!function_exists('getSssContribution')) {
    function getSssContribution(float $salary): array
    {
        $table = getSssTable();

        foreach ($table as $row) {
            if ($salary >= $row['min'] && $salary <= $row['max']) {
                return [
                    'employee' => $row['ee'],
                    'employer' => $row['er'] + $row['ec'], // ER share + EC
                    'er_ss'    => $row['er'],
                    'ec'       => $row['ec'],
                    'total'    => $row['er'] + $row['ee'] + $row['ec']
                ];
            }
        }

        // If salary exceeds max bracket, use highest
        $last = end($table);
        return [
            'employee' => $last['ee'],
            'employer' => $last['er'] + $last['ec'],
            'er_ss'    => $last['er'],
            'ec'       => $last['ec'],
            'total'    => $last['er'] + $last['ee'] + $last['ec']
        ];
    }
}


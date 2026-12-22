<?php
use App\Models\rirdispenseFifoModel;
use App\Models\stockcarddetailModel;

if (!function_exists('GotAccess')) {
    function isSuperAdmin(): bool
    {
        return strtolower(trim((string) session()->get('email'))) === 'admin@example.com';
    }

    function isAdminUser(): bool
    {
        return isSuperAdmin() || in_array((int) session()->get('role_id'), [1, 4], true);
    }

    function isCompanyWideAdmin(): bool
    {
        return isSuperAdmin();
    }

    function employeeIsInCurrentCompany(int $employeeId): bool
    {
        if ($employeeId <= 0) {
            return false;
        }
        if (isSuperAdmin()) {
            return (new \App\Models\EmployeeModel())->find($employeeId) !== null;
        }

        $companyId = (int) session()->get('company_id');
        if ($companyId <= 0) {
            return false;
        }

        return (new \App\Models\EmployeeModel())
            ->where('id', $employeeId)
            ->where('company_id', $companyId)
            ->countAllResults() > 0;
    }

    function normalizeAccessFormName(string $form): string
    {
        $aliases = [
            'employee' => 'Employees', 'employees' => 'Employees',
            'leaves' => 'Leave', 'leave' => 'Leave',
            'fs' => 'Field Assignment', 'rs' => 'Field Assignment',
        ];

        return $aliases[strtolower(trim($form))] ?? trim($form);
    }

    function access_rights_map($serialized = null): array
    {
        $serialized ??= session()->get('access_rights');
        $rights = is_string($serialized)
            ? @unserialize($serialized, ['allowed_classes' => false])
            : $serialized;

        if (! is_array($rights)) {
            return [];
        }

        $map = [];
        foreach ($rights as $right) {
            $fields = is_object($right) ? get_object_vars($right) : $right;
            if (! is_array($fields) || empty($fields['form'])) {
                continue;
            }

            $form = normalizeAccessFormName((string) $fields['form']);
            $level = $fields['access_right'] ?? 'none';
            $map[$form] = in_array($level, ['none', 'read', 'read/write'], true) ? $level : 'none';
        }

        return $map;
    }

    function hasPageAccess(string $form, string $operation = 'read'): bool
    {
        if (isAdminUser()) {
            return true;
        }

        $level = access_rights_map()[normalizeAccessFormName($form)] ?? 'none';
        return $operation === 'write'
            ? $level === 'read/write'
            : in_array($level, ['read', 'read/write'], true);
    }

    function GotAccess($page, $save = 0, $delete = 0, $new = 0)
    {
        $operation = ($save || $delete || $new) ? 'write' : 'read';
        return hasPageAccess((string) $page, $operation) ? '' : 'd-none';
    }
}

if (!function_exists('disp')) {
    function disp($msg){
        echo "<pre>";
        var_dump($msg);
        echo "</pre>";

        die();
    }
}

if (!function_exists('generateRandomEmail')) {
    function generateRandomEmail() {
        $characters = 'abcdefghijklmnopqrstuvwxyz0123456789';
        $length = rand(6, 12);

        $username = '';
        for ($i = 0; $i < $length; $i++) {
            $username .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $username . '@example.com';
    }
}

if (!function_exists('toMoney')){
    function toMoney($amount){
        // $fmt = new NumberFormatter('en_PH', NumberFormatter::CURRENCY);


        // if ($amount < 0) {
        //     return '(' . $fmt->formatCurrency(abs($amount), 'PHP') . ')';
        // }
        // return $fmt->formatCurrency($amount, 'PHP');


        $fmt = new NumberFormatter('en_PH', NumberFormatter::DECIMAL);
        $fmt->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 2);
        $fmt->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, 2);

        if ($amount < 0) {
            return '(' . $fmt->format(abs($amount)) . ')';
        }

        return $fmt->format($amount);
   
    }
}

if (!function_exists('getAvailableItemStock_2')){
    function getAvailableItemStock_2($stockcard, $wrs_id, $qty_needed){
        $rirdispenseFifoModel = model(rirdispenseFifoModel::class);
        $stockcarddetailModel = model(stockcarddetailModel::class);
        // echo "<pre>";

        // foreach ($stockcard as $key => $value) {
            $value=$stockcard[0];

            $qty_released=0;
            $stockcard_detail = $stockcarddetailModel
                ->where(['stock_card_id'=>$value['id'], 'movement_type'=>'IN'])
                ->findAll();
            
                $qty_available=0;
                $total_qty_released=0;
            foreach ($stockcard_detail as $key2 => $value2) {
                $qty_released_prev = $rirdispenseFifoModel
                    ->getQtyReleased($value2['id']);
                // var_dump($qty_released);


                if (!empty($qty_released_prev)){
                    $qty_available = $value2['quantity'] - $qty_released_prev[0]['total_qty_released'];
                }else{
                    $qty_available = $value2['quantity'];
                }

                if ($qty_available > 0){
                    if ($qty_needed <= $qty_available){
                        $qty_released = $qty_needed;
                        $qty_available -= $qty_released;
                    }else{
                        $qty_released = $qty_available;
                        $qty_available = 0;
                    }

                    $rirdispenseFifoModel->insert([
                        'stockcard_detail_id'   => $value2['id'],
                        'wrs_id'                => $wrs_id,
                        'rir_id'                => $value2['rir_id'],
                        'qty_released'          => $qty_released

                    ]);

                    $qty_needed -= $qty_released;
                    $total_qty_released += $qty_released;
                }
                
                if ($qty_needed == 0){
                     return $total_qty_released;
                }


                // echo "<br /><br />";
            }

           

            
           
        // }

        // echo "</pre>";
        // die();
    }
}

if (!function_exists('getValueByName')){
    function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if (is_array($item)){
                if ($item['name'] == $name) {
                    return $item['value'];
                }
            }else{
                if ($item->name == $name) {
                    return $item->value;
                }
            }
            
        }
        return null; // return null if not found
    }
}


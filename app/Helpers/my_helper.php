<?php
use App\Models\rirdispenseFifoModel;
use App\Models\stockcarddetailModel;

if (!function_exists('GotAccess')) {
    function GotAccess($page,$save=0,$delete=0,$new=0)
    {
        //fetch user access-rights
        $access_rights = unserialize( session()->get('access_rights') );

        if (!empty($access_rights)){
            foreach ($access_rights as $key => $ar) {
                if ($page == $ar->form){
                    
                    if ($delete && !in_array($ar->access_right,['read/write'])){ //For delete button
                        return "d-none";
                        
                    }
                    
                    
                    // else{
                    //     if (in_array(session()->get('role_id'),[1,4])){
                    //         return;
                    //     }else{
                    //         return "d-none";
                    //     }
                    // }

                    if ($save && !in_array(@$ar->access_right,['read/write'])){ //For save button
                        return "d-none";
                        
                    }
                    if ($new && !in_array(@$ar->access_right,['read/write'])){  //For save button
                        return "d-none";
                        
                    }
                    if (!in_array(@$ar->access_right,['read','read/write'])){ //For page
                        return "d-none";
                        
                    }
                        
                    return;// $page."-".$save."-".$delete."-".$new;
                    
                }
            }
        }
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
        $fmt = new NumberFormatter('en_PH', NumberFormatter::CURRENCY);


        if ($amount < 0) {
            return '(' . $fmt->formatCurrency(abs($amount), 'PHP') . ')';
        }
        return $fmt->formatCurrency($amount, 'PHP');


        // return $fmt->formatCurrency($amount, 'PHP');
   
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


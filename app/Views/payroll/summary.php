<?= $this->extend('main') ?>
<?= $this->section('styles') ?>


<?= $this->endSection() ?>

<?= $this->section('content') ?>
<button id="fab-bottom">↓</button>
<div class="card card-primary card-outline mb-4">
<!--begin::Header-->
<div class="card-header">
<div class="card-title">Period: <?=$payroll['from'] . " to ". $payroll['to']?></div>
</div>
<!--end::Header-->
<!--begin::Body-->
<div class="card-body">

<div class="table-responsive">
        <table class="table table-bordered align-middle w-10" id="timesheetTable">
        <thead class="">
            <tr>
            <th rowspan="2" class="">ID</th>   
            <th rowspan="2">Employee No</th>
            <th rowspan="2">Name of Employee</th>
            <th rowspan="2">Rate</th>
            <th rowspan="2">Regular Pay</th>
            <th rowspan="2">Allowances</th>  
            <th rowspan="2">Leave</th>
            <!-- <th rowspan="2">VL</th> -->
            <th rowspan="2">OT</th>
            <th rowspan="2">Holiday</th>
            <th colspan="3">Less</th>
            <th rowspan="2">GROSS PAY</th>
            <th rowspan="2">Advances</th>
            <th colspan="2">Pag-ibig</th>
            <th colspan="2">SSS</th>
            <th colspan="2">Philhealth</th>
            <th rowspan="2">SSS Loan Payment</th>
            <th rowspan="2">Income Tax W/held</th>
            <th rowspan="2">TOTAL DEDUCTION</th>
            <th rowspan="2">NET TAKE HOME PAY</th>           
            </tr>
            <tr>            

               
            <th>Late</th>
            <th>Undertime</th>
            <th>Absences</th>
            <th>Employer</th>
            <th>Employee</th>
            <th>Employer</th>
            <th>Employee</th>
            <th>Employer</th>
            <th>Employee</th>
            <!-- <th>Payment</th> -->
            <!-- <th>W/held</th> -->
            </tr>
        </thead>
        <tbody>
           <?php foreach ($employees as $key2 => $value2) {
            ?>
            <tr data-id="<?=@$value2['id']?>" class="new-row">
                <td class="id"><?=@$value2['id']?></td>
                <td class="employee-no"><?=@$value2['employee_no']?></td>
                <td class="employee-name"><?=@$value2['last_name'].", ".@$value2['first_name']?></td>
                <td><?=toMoney(@$value2['rate'])?></td>
                <td><?=toMoney(@$value2['compensation']['basic_pay'])?></td>
                <td><?=toMoney(@$value2['allowance'])?></td>
                <td><?=toMoney($value2['leave'])?></td>
               
                <td><?=toMoney($value2['ot'])?></td>
                <td><?=toMoney($value2['holiday'])?></td>
                <td><?=toMoney($value2['totals']->late_amt)?></td>
                <td><?=toMoney($value2['totals']->undertime_amt)?></td>
                <td><?=toMoney($value2['totals']->absences_amt)?></td>
                <td><?=toMoney($value2['gross-pay'])?></td>
                <td><?=toMoney($value2['advances'])?></td>
                <td><?=toMoney($value2['contributions']['pagibig']['employer_share'])?></td>
                <td><?=toMoney($value2['contributions']['pagibig']['employee_share'])?></td>
                <td><?=toMoney(@$value2['contributions']['sss']['employer_share'])?></td>
                <td><?=toMoney(@$value2['contributions']['sss']['employee_share'])?></td>
                <td><?=toMoney($value2['contributions']['philhealth']['employer_share'])?></td>
                <td><?=toMoney($value2['contributions']['philhealth']['employee_share'])?></td>
                <td contenteditable="true" class="sss-loan"><?=$value2['sss-loan']?></td>
                <td><?=toMoney($value2['w-tax'])?></td>
                <td class="less-2"><?=toMoney($value2['less-2'])?></td>
                <td><?=toMoney($value2['net-pay'])?></td>
            </tr>
            <?php }?>
        </tbody>
        <tfoot class="table"></tfoot>
        </table>
        
</div>
<div class="col-auto">                
    <button type="button" id="btnPay1" class="btn btn-primary  btnSave <?=GotAccess('Payroll',0,0,1)?>">
        <i class="bi bi-floppy"></i>
    </button>
    <!-- <button type="button" class="btn btn-primary  btnNext <?=GotAccess('Payroll',0,0,1)?>">Next >></button> -->

    <a href="<?= base_url('payroll/summary/'.@session()->get('payroll')['id']) ?>" class="btn btn-primary <?=GotAccess('Payroll',0,0,1)?>">
        Finalize
    </a>
</div>
</div>
<!--end::Body-->
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() 
{ 

    

      document.addEventListener('change', function (e) {
      
        // Safety check
        if (!e.target || !e.target.closest) return;

        if (e.target.closest('.sss-loan')) {
            e.target.closest('.less-2') = $(this).text();
            console.log("SSS-Loan", $(this).text());
        }
        // let id = $(this).val();                     
        // let row = $(this).closest('tr');          

        // $.getJSON("<?= base_url('items/get-item-info2')?>",{item_id:id}, function(data) {
        //     console.log ("Item", data);
        
        //     row.find('.item_name').text(data.description); 
        //     row.find('.unit').text(data.unit.name); 
        // });
    });

}); 
</script>
<?= $this->endSection() ?>
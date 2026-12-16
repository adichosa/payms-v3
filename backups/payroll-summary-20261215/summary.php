<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>

#timesheetTable th,
#timesheetTable td {
    white-space: nowrap;
}

#timesheetTable th:nth-child(1),
#timesheetTable td:nth-child(1) {
    position: sticky;
    left: 0;
    z-index: 5;
    background: #fff;
    
}

#timesheetTable th:nth-child(2),
#timesheetTable td:nth-child(2) {
    position: sticky;
    left: 30px;
    z-index: 5;
    background: #fff;
}

#timesheetTable th:nth-child(3),
#timesheetTable td:nth-child(3) {
    position: sticky;
    left: 120px;
    z-index: 5;
    background: #fff;
}

#timesheetTable th:not(:nth-child(-n+3)),
#timesheetTable td:not(:nth-child(-n+3)) {
    position: relative;
    z-index: 1;
}

#timesheetTable th:nth-child(-n+3),
#timesheetTable td:nth-child(-n+3) {
    background: #f8f9fa;
    border-right: 1px solid #dee2e6;
}

</style>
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
            <th rowspan="2" class="" style="z-index:99999999;">ID</th>   
            <th rowspan="2" style="z-index:999999;">Employee No</th>
            <th rowspan="2" style="z-index:999999;">Name of Employee</th>
            <th rowspan="2">Rate</th>
            <th rowspan="2">Regular Pay</th>
            <th rowspan="2">Allowances</th>  
            <th rowspan="2">SL/VL<br />PAY</th>
            <!-- <th rowspan="2">VL</th> -->
            <th rowspan="2">OT</th>
            <th rowspan="2">Holiday</th>
            <th colspan="3">Less</th>
            <th rowspan="2">GROSS <br />PAY</th>
            <th rowspan="2">Advances</th>
            <th colspan="2">Pag-ibig</th>
            <th colspan="2">SSS</th>
            <th colspan="2">Philhealth</th>
            <th rowspan="2">HDMF Loan</th>
            <th rowspan="2">SSS Loan</th>
            <th rowspan="2">Income Tax <br />W/held</th>
            <th rowspan="2">TOTAL <br />DEDUCTION</th>
            <th rowspan="2">NET <br />TAKE HOME PAY</th>           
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
                <td><?=toMoney(@$value2['monthly_pay'])?></td>
                <td class="regular_pay"><?=toMoney(@$value2['regular_pay'])?></td>
                <td class="allowances"><?=toMoney(@$value2['allowance'])?></td>
                <td class="leave"><?=toMoney($value2['leave_in_amt'])?></td>
               
                <td class="ot"><?=toMoney($value2['ot'])?></td>
                <td class="holiday"><?=toMoney($value2['holiday'])?></td>
                <td class="late"><?=toMoney($value2['late'])?></td>
                <td class="undertime"><?=toMoney(@$value2['dtr']['total_undertime'])?></td>
                <td class="absences"><?=toMoney($value2['dtr']['total_absences_amt'])?></td>
                <td class="gross-pay"><?=toMoney(@$value2['gross_pay'])?></td>
                <td class="advances"><?=toMoney($value2['advances'])?></td>
                <td class="pagibig-employer" contenteditable="true"><?=toMoney($value2['contributions']['pagibig']['employer_share'])?></td>
                <td class="pagibig-employee" contenteditable="true"><?=toMoney($value2['contributions']['pagibig']['employee_share'])?></td>
                <td class="sss-employer" contenteditable="true"><?=toMoney(@$value2['contributions']['sss']['employer_share'])?></td>
                <td class="sss-employee" contenteditable="true"><?=toMoney(@$value2['contributions']['sss']['employee_share'])?></td>
                <td class="philhealth-employer" contenteditable="true"><?=toMoney($value2['contributions']['philhealth']['employer_share'])?></td>
                <td class="philhealth-employee" contenteditable="true"><?=toMoney($value2['contributions']['philhealth']['employee_share'])?></td>
                <td class="hdmf-loan" contenteditable="true"><?=toMoney(@$value2['hdmf-loan'])?></td>
                <td class="sss-loan" contenteditable="true"><?=toMoney($value2['sss-loan'])?></td>
                
                <td class="w-tax" contenteditable="true"><?=toMoney($value2['w-tax'])?></td>
                <td class="less-2"><?=toMoney($value2['less-2'])?></td>
                <td class="net-pay"><?=toMoney(@$value2['net-pay'])?></td>
            </tr>
            <?php }?>
            <tr>
            <td>&nbsp;</td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td>
            </tr>   
            <tr>
            <td colspan="3" class="fw-bold">TOTAL:</td><td></td>
            <td class="total_regular_pay"></td>
            <td class="total_allowances"></td>
            <td class="total_leave"></td>
            <td class="total_ot"></td>
            <td class="total_holiday"></td>
            <td class="total_late"></td>
            <td class="total_undertime"></td>
            <td class="total_absences"></td>
            <td class="total_gross_pay"></td>
            <td class="total_advances"></td>
            <td class="total_pagibig_employer"></td>
            <td class="total_pagibig_employee"></td>
            <td class="total_sss_employer"></td>
            <td class="total_sss_employee"></td>
            <td class="total_philhealth_employer"></td>
            <td class="total_philhealth_employee"></td>
            <td class="total_hdmf_loan"></td>
            <td class="total_sss_loan"></td>
            <td class="total_wtax"></td>
            <td class="total_deduction"></td>
            <td class="total_net_pay"></td>
            </tr> 
        </tbody>
        <tfoot class="table"></tfoot>
        </table>
        
</div>
<div class="col-auto">                
    <button type="button" id="btnPay1" class="btn btn-primary  btnSave <?=GotAccess('Payroll',0,0,1)?>">
        <i class="bi bi-floppy"></i>
    </button>
    <!-- <button type="button" class="btn btn-primary  btnNext <?=GotAccess('Payroll',0,0,1)?>">Next >></button> -->

    <a href="<?= base_url() ?>" class="btn btn-default me-1 <?=GotAccess('Payroll',0,0,1)?>">
        Re-build from DTR
    </a>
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
        
    });

    function toNumber(value) {
        value = $.trim(value);
        value = value.replace(/,/g, '');
        return parseFloat(value) || 0;
    }

    function computeNetPay(row) {

        let grossPay = toNumber(row.find('.gross-pay').text());

        let advances = toNumber(row.find('.advances').text());

        let pagibigEmployee = toNumber(row.find('.pagibig-employee').text());
        let sssEmployee = toNumber(row.find('.sss-employee').text());
        let philhealthEmployee = toNumber(row.find('.philhealth-employee').text());

        let hdmfLoan = toNumber(row.find('.hdmf-loan').text());
        let sssLoan = toNumber(row.find('.sss-loan').text());
        let wTax = toNumber(row.find('.w-tax').text());

        let totalDeduction =
            advances +
            pagibigEmployee +
            sssEmployee +
            philhealthEmployee +
            hdmfLoan +
            sssLoan +
            wTax;

        let netPay = grossPay - totalDeduction;

        // row.find('.less-2').text(totalDeduction.toFixed(2));
        row.find('.less-2').text(
            totalDeduction.toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
        );
        // row.find('.net-pay').text(netPay.toFixed(2));
        row.find('.net-pay').text(
            netPay.toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
        );

        computeTotals();
    }

    function computeTotals() {
        let totalRegularPay = 0;
        let totalAllowances = 0;
        let totalLeave = 0;
        let totalOt = 0;
        let totalHoliday = 0;
        let totalLate = 0;
        let totalUndertime = 0;
        let totalAbsences= 0;

        let totalGross = 0;
        let totalAdvances = 0;
        let totalPagibigEmployee = 0;
        let totalSssEmployee = 0;
        let totalPhilhealthEmployee = 0;
        let totalPagibigEmployer = 0;
        let totalSssEmployer = 0;
        let totalPhilhealthEmployer = 0;
        let totalHdmfLoan = 0;
        let totalSssLoan = 0;
        let totalWTax = 0;
        let totalDeduction = 0;
        let totalNetPay = 0;

        $('#timesheetTable tbody tr.new-row').each(function () {

            let row = $(this);

            let regular_pay = toNumber(row.find('.regular_pay').text());
            let allowances = toNumber(row.find('.allowances').text());
            let leave = toNumber(row.find('.leave').text());
            let ot = toNumber(row.find('.ot').text());
            let holiday = toNumber(row.find('.holiday').text());
            let late = toNumber(row.find('.late').text());
            let undertime = toNumber(row.find('.undertime').text());
            let absences = toNumber(row.find('.absences').text());

            let grossPay = toNumber(row.find('.gross-pay').text());
            let advances = toNumber(row.find('.advances').text());

            let pagibigEmployer = toNumber(row.find('.pagibig-employer').text());
            let pagibigEmployee = toNumber(row.find('.pagibig-employee').text());
            let sssEmployer = toNumber(row.find('.sss-employer').text());
            let sssEmployee = toNumber(row.find('.sss-employee').text());
            let philhealthEmployer = toNumber(row.find('.philhealth-employer').text());
            let philhealthEmployee = toNumber(row.find('.philhealth-employee').text());

            let hdmfLoan = toNumber(row.find('.hdmf-loan').text());
            let sssLoan = toNumber(row.find('.sss-loan').text());
            let wTax = toNumber(row.find('.w-tax').text());

            let less2 = toNumber(row.find('.less-2').text());
            let netPay = toNumber(row.find('.net-pay').text());

            totalRegularPay += regular_pay;
            totalAllowances += allowances;
            totalLeave += leave;
            totalOt += ot;
            totalHoliday += holiday;
            totalLate += late;
            totalUndertime += undertime;
            totalAbsences += absences;
            totalGross += grossPay;
            totalAdvances += advances;

            totalPagibigEmployee += pagibigEmployee;
            totalSssEmployee += sssEmployee;
            totalPhilhealthEmployee += philhealthEmployee;
            totalPagibigEmployer += pagibigEmployer;
            totalSssEmployer += sssEmployer;
            totalPhilhealthEmployer += philhealthEmployer;

            totalHdmfLoan += hdmfLoan;
            totalSssLoan += sssLoan;
            totalWTax += wTax;

            totalDeduction += less2;
            totalNetPay += netPay;
        });

        // update TOTAL row
        $('.total_regular_pay').text(formatAmount(totalRegularPay));
        $('.total_allowances').text(formatAmount(totalAllowances));
        $('.total_leave').text(formatAmount(totalLeave));

        $('.total_ot').text(formatAmount(totalOt));
        $('.total_holiday').text(formatAmount(totalHoliday));
        $('.total_late').text(formatAmount(totalLate));
        $('.total_undertime').text(formatAmount(totalUndertime));
        $('.total_absences').text(formatAmount(totalAbsences));

        $('.total_gross_pay').text(formatAmount(totalGross));
        $('.total_advances').text(formatAmount(totalAdvances));

        $('.total_pagibig_employee').text(formatAmount(totalPagibigEmployee));
        $('.total_sss_employee').text(formatAmount(totalSssEmployee));
        $('.total_philhealth_employee').text(formatAmount(totalPhilhealthEmployee));
        $('.total_pagibig_employer').text(formatAmount(totalPagibigEmployer));
        $('.total_sss_employer').text(formatAmount(totalSssEmployer));
        $('.total_philhealth_employer').text(formatAmount(totalPhilhealthEmployer));

        $('.total_hdmf_loan').text(formatAmount(totalHdmfLoan));
        $('.total_sss_loan').text(formatAmount(totalSssLoan));
        $('.total_wtax').text(formatAmount(totalWTax));

        $('.total_deduction').text(formatAmount(totalDeduction));
        $('.total_net_pay').text(formatAmount(totalNetPay));
    }

    function formatAmount(value) {
        value = Number(value);

        if (value < 0) {
            return '(' + Math.abs(value).toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ')';
        }

        return value.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Recompute when any editable deduction field changes
    $(document).on('input blur', `
        .advances,
        .pagibig-employer,
        .pagibig-employee,
        .sss-employer,
        .sss-employee,
        .philhealth-employer,
        .philhealth-employee,
        .hdmf-loan,
        .sss-loan,
        .w-tax,
        .less-2,
        .net-pay
    `, function () {

        let row = $(this).closest('tr');
        // console.log('Edit on')
        computeNetPay(row);
    });

    $('#timesheetTable tbody tr.new-row').each(function () {
        computeNetPay($(this));
    });

}); 
</script>
<?= $this->endSection() ?>
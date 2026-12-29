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

#timesheetTable.thirteenth-summary th:nth-child(2),
#timesheetTable.thirteenth-summary td:nth-child(2) {
    left: 0;
}

#timesheetTable.thirteenth-summary th:nth-child(3),
#timesheetTable.thirteenth-summary td:nth-child(3) {
    left: 110px;
}

#loanBreakdownModal {
    z-index: 100000000 !important;
}

.modal-backdrop.loan-breakdown-backdrop {
    z-index: 99999999 !important;
}

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $selectedContributions = $payroll['selected_contributions'] ?? []; ?>
<button id="fab-bottom">↓</button>
<div class="card card-primary card-outline mb-4">
<!--begin::Header-->
<div class="card-header">
<div class="card-title">Period: <?=esc($payroll['from'] . ' to ' . $payroll['to'])?></div>
</div>
<!--end::Header-->
<!--begin::Body-->
<div class="card-body">

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (! empty($summary_warning)): ?>
    <div class="alert alert-warning" role="alert"><?= esc($summary_warning) ?></div>
<?php endif; ?>

<?php
$isThirteenthMonth = ! empty($is_thirteenth_month);
$hideForThirteenthMonth = $isThirteenthMonth ? 'd-none' : '';
$periodStatus = $payroll_status ?? ($payroll['status'] ?? 'Draft');
$isPayrollLocked = in_array($periodStatus, ['Finalized', 'Paid'], true);
$nextPeriodStatus = ['Draft' => 'Reviewed', 'Reviewed' => 'Finalized', 'Finalized' => 'Paid'][$periodStatus] ?? null;
?>
<div class="d-flex align-items-center flex-wrap gap-2 mb-3">
    <span class="text-secondary">Status:</span>
    <span class="badge text-bg-<?= $periodStatus === 'Paid' ? 'success' : ($periodStatus === 'Finalized' ? 'primary' : ($periodStatus === 'Reviewed' ? 'warning' : 'secondary')) ?> fs-6"><?= esc($periodStatus) ?></span>
    <?php if ($nextPeriodStatus !== null): ?>
        <?= form_open(base_url('payroll/status/' . $payroll_id), ['class' => 'd-inline', 'id' => 'payrollStatusForm']) ?>
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="<?= esc($nextPeriodStatus) ?>">
            <button type="submit" class="btn btn-sm <?= $nextPeriodStatus === 'Finalized' || $nextPeriodStatus === 'Paid' ? 'btn-primary' : 'btn-outline-primary' ?>"
                    onclick="return confirm('Change payroll status to <?= esc($nextPeriodStatus, 'attr') ?>?<?= $nextPeriodStatus === 'Finalized' ? ' This will lock payroll edits.' : '' ?>')">
                Mark <?= esc($nextPeriodStatus) ?>
            </button>
        <?= form_close() ?>
    <?php endif; ?>
    <?php if ($isPayrollLocked): ?><span class="text-secondary small">Payroll edits and attendance regeneration are locked.</span><?php endif; ?>
</div>
<div class="table-responsive">
        <table class="table table-bordered align-middle w-10 <?= $isThirteenthMonth ? 'thirteenth-summary' : '' ?>" id="timesheetTable">
        <thead class="">
            <tr>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>" style="z-index:99999999;">ID</th>   
            <th rowspan="2" style="z-index:999999;">Employee No</th>
            <th rowspan="2" style="z-index:999999;">Name of Employee</th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">Rate</th>
            <th rowspan="2"><?= $isThirteenthMonth ? 'Basic Earned' : 'Regular Pay' ?></th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">Allowances</th>  
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">Retro</th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">SL/VL<br />PAY</th>
            <!-- <th rowspan="2">VL</th> -->
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">OT</th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">Holiday</th>
            <th colspan="4" class="<?= $hideForThirteenthMonth ?>">Less</th>
            <th rowspan="2"><?= $isThirteenthMonth ? '13th Month Pay' : 'GROSS <br />PAY' ?></th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">CA Balance</th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">CA Payment</th>
            <th rowspan="2" class="<?= $hideForThirteenthMonth ?>">CA Remaining</th>
            <th colspan="2" class="<?= $hideForThirteenthMonth ?>">Pag-ibig</th>
            <th colspan="2" class="<?= $hideForThirteenthMonth ?>">SSS</th>
            <th colspan="2" class="<?= $hideForThirteenthMonth ?>">Philhealth</th>
            <th rowspan="2">HDMF Loan</th>
            <th rowspan="2">SSS Loan</th>
            <th rowspan="2">Income Tax <br />W/held</th>
            <th rowspan="2">TOTAL <br />DEDUCTION</th>
            <th rowspan="2">NET <br />TAKE HOME PAY</th>           
            <th rowspan="2">Payslip</th>
            </tr>
            <tr>            

               
            <th class="<?= $hideForThirteenthMonth ?>">Late</th>
            <th class="<?= $hideForThirteenthMonth ?>">Period Late Grace</th>
            <th class="<?= $hideForThirteenthMonth ?>">Undertime</th>
            <th class="<?= $hideForThirteenthMonth ?>">Absences</th>
            <th class="<?= $hideForThirteenthMonth ?>">Employer</th>
            <th class="<?= $hideForThirteenthMonth ?>">Employee</th>
            <th class="<?= $hideForThirteenthMonth ?>">Employer</th>
            <th class="<?= $hideForThirteenthMonth ?>">Employee</th>
            <th class="<?= $hideForThirteenthMonth ?>">Employer</th>
            <th class="<?= $hideForThirteenthMonth ?>">Employee</th>
            <!-- <th>Payment</th> -->
            <!-- <th>W/held</th> -->
            </tr>
        </thead>
        <tbody>
           <?php foreach ($employees as $key2 => $value2) {
            $defaultLoanBreakdown = [
                'hdmf_multi_purpose' => (float) ($value2['hdmf-loan'] ?? 0),
                'hdmf_calamity' => 0,
                'hdmf_safe' => 0,
                'sss_calamity' => 0,
                'sss_salary' => (float) ($value2['sss-loan'] ?? 0),
                'sss_emergency' => 0,
            ];
            $loanBreakdown = array_merge($defaultLoanBreakdown, is_array($value2['loan_breakdown'] ?? null) ? $value2['loan_breakdown'] : []);
            ?>
            <tr data-id="<?=@$value2['id']?>" data-loan-breakdown="<?= esc(json_encode($loanBreakdown), 'attr') ?>" class="new-row"
                data-late-weighted-minutes="<?= esc((string) ($value2['late_weighted_minutes'] ?? 0)) ?>"
                data-late-minute-rate="<?= esc((string) ($value2['late_minute_rate'] ?? 0)) ?>">
                <td class="id <?= $hideForThirteenthMonth ?>"><?=esc($value2['id'])?></td>
                <td class="employee-no"><?=esc($value2['employee_no'])?></td>
                <td class="employee-name"><?=esc($value2['last_name'] . ', ' . $value2['first_name'])?></td>
                <td class="salary-rate <?= $hideForThirteenthMonth ?>" title="<?= esc(($value2['pay_rate'] ?? 'Monthly') === 'Daily' ? 'Daily rate; ' . (int) ($value2['days_worked'] ?? 0) . ' worked days' . ((int) ($value2['daily_paid_holidays'] ?? 0) > 0 ? '; ' . (int) $value2['daily_paid_holidays'] . ' qualifying unworked regular holiday(s)' : '') : 'Monthly rate') ?>">
                    <?=toMoney(@$value2['monthly_pay'])?>
                    <?php if (($value2['pay_rate'] ?? 'Monthly') === 'Daily'): ?>
                        <div class="small text-muted">Daily · <?= esc((string) ($value2['days_worked'] ?? 0)) ?> days</div>
                    <?php endif; ?>
                </td>
                <td class="regular_pay"><?=toMoney(@$value2['regular_pay'])?></td>
                <td class="allowances <?= $hideForThirteenthMonth ?>"><?=toMoney(@$value2['allowance'])?></td>
                <td class="retro-amount <?= $hideForThirteenthMonth ?>"><?=toMoney(@$value2['retro'] ?? 0)?></td>
                <td class="leave <?= $hideForThirteenthMonth ?>"><?=toMoney($value2['leave_in_amt'])?></td>
               
                <td class="ot <?= $hideForThirteenthMonth ?>"><?=toMoney($value2['ot'])?></td>
                <td class="holiday <?= $hideForThirteenthMonth ?>"><?=toMoney($value2['holiday'])?></td>
                <td class="late <?= $hideForThirteenthMonth ?>"><?=toMoney($value2['late'])?></td>
                <td class="late-grace-cell <?= $hideForThirteenthMonth ?>">
                    <div class="small text-muted">Weighted: <span class="late-weighted-display"><?= esc((string) ($value2['late_weighted_minutes'] ?? 0)) ?></span> min</div>
                    <input type="number" class="form-control form-control-sm late-grace-minutes" min="0" max="999999" step="1"
                        value="<?= esc((string) ($value2['late_grace_minutes'] ?? 0)) ?>"
                        aria-label="Period late grace minutes for <?= esc($value2['first_name'] . ' ' . $value2['last_name']) ?>"
                        <?= $isPayrollLocked ? 'readonly' : '' ?>>
                    <div class="small">Adjusted: <span class="late-adjusted-display"><?= esc((string) ($value2['late_adjusted_minutes'] ?? 0)) ?></span> min</div>
                    <input type="text" class="form-control form-control-sm late-grace-reason mt-1" maxlength="255"
                        placeholder="Description (optional)"
                        value="<?= esc((string) ($value2['late_grace_reason'] ?? '')) ?>"
                        aria-label="Reason for period late grace for <?= esc($value2['first_name'] . ' ' . $value2['last_name']) ?>"
                        <?= $isPayrollLocked ? 'readonly' : '' ?>>
                </td>
                <td class="undertime <?= $hideForThirteenthMonth ?>"><?=toMoney($value2['undertime_amount'] ?? 0)?></td>
                <td class="absences <?= $hideForThirteenthMonth ?>"><?=toMoney($value2['dtr']['total_absences_amt'])?></td>
                <td class="gross-pay"><?=toMoney(@$value2['gross_pay'])?></td>
                <td class="ca-balance <?= $hideForThirteenthMonth ?>"
                    title="Opening balance: <?= esc(number_format((float) ($value2['ca_balance_opening'] ?? 0), 2)) ?>; approved CA issued this period: <?= esc(number_format((float) ($value2['ca_issued_this_period'] ?? 0), 2)) ?>; balance before this period's payment: <?= esc(number_format((float) ($value2['ca_balance_before_payment'] ?? 0), 2)) ?>"><?=toMoney($value2['ca_balance_before_payment'] ?? 0)?></td>
                <td class="advances <?= $hideForThirteenthMonth ?>"
                    contenteditable="<?= $isPayrollLocked || $isThirteenthMonth ? 'false' : 'true' ?>"
                    title="Enter the CA amount to deduct from this payroll. Maximum available: <?= esc(number_format((float) ($value2['ca_balance_before_payment'] ?? 0), 2)) ?>"><?=toMoney($value2['advances'])?></td>
                <td class="ca-remaining <?= $hideForThirteenthMonth ?>"><?=toMoney(max(0, (float) ($value2['ca_balance_before_payment'] ?? 0) - (float) ($value2['advances'] ?? 0)))?></td>
                <td class="pagibig-employer <?= $hideForThirteenthMonth ?>" contenteditable="<?= in_array('pagibig', $selectedContributions, true) && ! $isPayrollLocked ? 'true' : 'false' ?>"><?=toMoney($value2['contributions']['pagibig']['employer_share'])?></td>
                <td class="pagibig-employee <?= $hideForThirteenthMonth ?>" contenteditable="<?= in_array('pagibig', $selectedContributions, true) && ! $isPayrollLocked ? 'true' : 'false' ?>"><?=toMoney($value2['contributions']['pagibig']['employee_share'])?></td>
                <td class="sss-employer <?= $hideForThirteenthMonth ?>" contenteditable="<?= in_array('sss', $selectedContributions, true) && ! $isPayrollLocked ? 'true' : 'false' ?>"><?=toMoney(@$value2['contributions']['sss']['employer_share'])?></td>
                <td class="sss-employee <?= $hideForThirteenthMonth ?>" contenteditable="<?= in_array('sss', $selectedContributions, true) && ! $isPayrollLocked ? 'true' : 'false' ?>"><?=toMoney(@$value2['contributions']['sss']['employee_share'])?></td>
                <td class="philhealth-employer <?= $hideForThirteenthMonth ?>" contenteditable="<?= in_array('philhealth', $selectedContributions, true) && ! $isPayrollLocked ? 'true' : 'false' ?>"><?=toMoney($value2['contributions']['philhealth']['employer_share'])?></td>
                <td class="philhealth-employee <?= $hideForThirteenthMonth ?>" contenteditable="<?= in_array('philhealth', $selectedContributions, true) && ! $isPayrollLocked ? 'true' : 'false' ?>"><?=toMoney($value2['contributions']['philhealth']['employee_share'])?></td>
                <td class="hdmf-loan"><span class="loan-total-value"><?=toMoney(@$value2['hdmf-loan'])?></span>
                    <button type="button" class="btn btn-sm btn-outline-secondary edit-loan-breakdown" title="Edit HDMF and SSS loan categories" aria-label="Edit loan categories for <?= esc($value2['first_name'] . ' ' . $value2['last_name']) ?>" <?= $isPayrollLocked ? 'disabled' : '' ?>><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                </td>
                <td class="sss-loan"><?=toMoney($value2['sss-loan'])?></td>
                
                <td class="w-tax" contenteditable="<?= ($payroll['payroll_type'] === 'bi-monthly' || $isPayrollLocked) ? 'false' : 'true' ?>" title="<?= $payroll['payroll_type'] === 'bi-monthly' ? 'Calculated using the BIR semi-monthly withholding tax table.' : '' ?>"><?=toMoney($value2['w-tax'])?></td>
                <td class="less-2"><?=toMoney($value2['less-2'])?></td>
                <td class="net-pay"><?=toMoney(@$value2['net-pay'])?></td>
                <td><button type="button" class="btn btn-sm btn-outline-primary generate-payslip <?= GotAccess('Payroll', 0, 0, 1) ?>" aria-label="Generate payslip for <?= esc($value2['first_name'] . ' ' . $value2['last_name']) ?>" title="Generate Payslip">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Generate Payslip
                </button></td>
            </tr>
            <?php }?>
            <tr class="<?= $hideForThirteenthMonth ?>">
            <td colspan="3" class="fw-bold">TOTAL:</td><td></td>
            <td class="total_regular_pay"></td>
            <td class="total_allowances"></td>
            <td class="total_retro <?= $hideForThirteenthMonth ?>"></td>
            <td class="total_leave"></td>
            <td class="total_ot"></td>
            <td class="total_holiday"></td>
            <td class="total_late"></td>
            <td></td>
            <td class="total_undertime"></td>
            <td class="total_absences"></td>
            <td class="total_gross_pay"></td>
            <td></td>
            <td class="total_advances"></td>
            <td class="total_ca_remaining"></td>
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
            <td></td>
            </tr> 
        </tbody>
        <tfoot class="table"></tfoot>
        </table>
        
</div>
<div class="modal fade" id="loanBreakdownModal" style="z-index: 100000000;" tabindex="-1" aria-labelledby="loanBreakdownModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loanBreakdownModalLabel">Loan Repayment Breakdown</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">Split the payroll deduction across the loan categories. The category amounts become the SSS and HDMF totals used for payroll deductions.</p>
                <h6>SSS</h6>
                <div class="row g-2 mb-3">
                    <div class="col-4"><label class="form-label" for="loan-sss-calamity">Calamity</label><input id="loan-sss-calamity" class="form-control loan-breakdown-input" data-loan-type="sss_calamity" type="number" min="0" step="0.01"></div>
                    <div class="col-4"><label class="form-label" for="loan-sss-salary">Salary</label><input id="loan-sss-salary" class="form-control loan-breakdown-input" data-loan-type="sss_salary" type="number" min="0" step="0.01"></div>
                    <div class="col-4"><label class="form-label" for="loan-sss-emergency">Emergency</label><input id="loan-sss-emergency" class="form-control loan-breakdown-input" data-loan-type="sss_emergency" type="number" min="0" step="0.01"></div>
                </div>
                <div class="small mb-3">SSS total: <strong id="loan-sss-total">0.00</strong></div>
                <h6>HDMF</h6>
                <div class="row g-2 mb-3">
                    <div class="col-4"><label class="form-label" for="loan-hdmf-multi-purpose">Multi-Purpose</label><input id="loan-hdmf-multi-purpose" class="form-control loan-breakdown-input" data-loan-type="hdmf_multi_purpose" type="number" min="0" step="0.01"></div>
                    <div class="col-4"><label class="form-label" for="loan-hdmf-calamity">Calamity</label><input id="loan-hdmf-calamity" class="form-control loan-breakdown-input" data-loan-type="hdmf_calamity" type="number" min="0" step="0.01"></div>
                    <div class="col-4"><label class="form-label" for="loan-hdmf-safe">Safe</label><input id="loan-hdmf-safe" class="form-control loan-breakdown-input" data-loan-type="hdmf_safe" type="number" min="0" step="0.01"></div>
                </div>
                <div class="small">HDMF total: <strong id="loan-hdmf-total">0.00</strong></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveLoanBreakdown">Apply Breakdown</button>
            </div>
        </div>
    </div>
</div>
<div class="col-auto">                
    <button type="button" id="btnPay1" class="btn btn-primary btnSave <?=GotAccess('Payroll',0,0,1)?>" <?= $employees === [] || $isPayrollLocked ? 'disabled' : '' ?> aria-label="Save payroll adjustments" title="Save payroll adjustments">
        <i class="bi bi-floppy"></i>
    </button>
    <span id="summary-save-status" class="ms-2 text-secondary" role="status" aria-live="polite"></span>
    <?php if (! $isThirteenthMonth && ! $isPayrollLocked): ?>
        <a href="<?= base_url('payroll/edit/' . $payroll_id) ?>" class="btn btn-outline-secondary me-1">
            Review attendance
        </a>
    <?php endif; ?>
    <a href="<?= base_url('payroll/') ?>" class="btn btn-outline-primary">
        Back to payroll
    </a>
    <button type="button" id="btnGeneratePayslips" class="btn btn-primary ms-1" <?= $employees === [] ? 'disabled' : '' ?>>
        <i class="bi bi-files me-1" aria-hidden="true"></i> Generate All Payslips
    </button>
    <button type="button" id="btnPrintPeriodSummary" class="btn btn-outline-primary ms-1" <?= $employees === [] ? 'disabled' : '' ?>>
        <i class="bi bi-printer me-1" aria-hidden="true"></i> Print Period Summary
    </button>
</div>
</div>
<!--end::Body-->
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() 
{ 
    let payrollCsrfHash = <?= json_encode(csrf_hash()) ?>;
    const autoSemiMonthlyWht = <?= json_encode(($payroll['payroll_type'] ?? '') === 'bi-monthly') ?>;
    const updateCsrfHash = (response) => {
        if (response && response.csrf_hash) payrollCsrfHash = response.csrf_hash;
    };
    let activeLoanBreakdownRow = null;
    const loanBreakdownTypes = ['hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe', 'sss_calamity', 'sss_salary', 'sss_emergency'];
    const getLoanBreakdown = (row) => {
        try {
            const breakdown = JSON.parse(row.attr('data-loan-breakdown') || '{}');
            return Object.fromEntries(loanBreakdownTypes.map((type) => [type, Number(breakdown[type]) || 0]));
        } catch (error) {
            return Object.fromEntries(loanBreakdownTypes.map((type) => [type, 0]));
        }
    };
    const refreshLoanBreakdownTotals = () => {
        let sssTotal = 0;
        let hdmfTotal = 0;
        $('#loanBreakdownModal .loan-breakdown-input').each(function() {
            const amount = Math.max(0, Number($(this).val()) || 0);
            if ($(this).data('loan-type').startsWith('sss_')) sssTotal += amount;
            else hdmfTotal += amount;
        });
        $('#loan-sss-total').text(formatAmount(sssTotal));
        $('#loan-hdmf-total').text(formatAmount(hdmfTotal));
    };

    $('#timesheetTable').on('click', '.edit-loan-breakdown', function() {
        activeLoanBreakdownRow = $(this).closest('tr');
        const breakdown = getLoanBreakdown(activeLoanBreakdownRow);
        $('#loanBreakdownModal .loan-breakdown-input').each(function() {
            $(this).val((breakdown[$(this).data('loan-type')] || 0).toFixed(2));
        });
        refreshLoanBreakdownTotals();
        $('#loanBreakdownModal').modal('show');
    });

    $('#loanBreakdownModal').on('input', '.loan-breakdown-input', refreshLoanBreakdownTotals);
    $('#loanBreakdownModal').on('shown.bs.modal', function() {
        $('.modal-backdrop').last().addClass('loan-breakdown-backdrop');
    }).on('hidden.bs.modal', function() {
        $('.modal-backdrop.loan-breakdown-backdrop').removeClass('loan-breakdown-backdrop');
    });
    $('#saveLoanBreakdown').on('click', function() {
        if (!activeLoanBreakdownRow) return;
        const breakdown = {};
        let invalid = false;
        $('#loanBreakdownModal .loan-breakdown-input').each(function() {
            const raw = String($(this).val() ?? '').trim();
            if (raw !== '' && !/^\d+(?:\.\d{1,2})?$/.test(raw)) {
                invalid = true;
                return false;
            }
            breakdown[$(this).data('loan-type')] = Math.round((Number(raw) || 0) * 100) / 100;
        });
        if (invalid) {
            alert('Enter non-negative loan amounts with up to two decimal places.');
            return;
        }

        const hdmfTotal = breakdown.hdmf_multi_purpose + breakdown.hdmf_calamity + breakdown.hdmf_safe;
        const sssTotal = breakdown.sss_calamity + breakdown.sss_salary + breakdown.sss_emergency;
        activeLoanBreakdownRow.attr('data-loan-breakdown', JSON.stringify(breakdown));
        activeLoanBreakdownRow.find('.hdmf-loan .loan-total-value').text(formatAmount(hdmfTotal));
        activeLoanBreakdownRow.find('.sss-loan').text(formatAmount(sssTotal));
        computeNetPay(activeLoanBreakdownRow);
        $('#loanBreakdownModal').modal('hide');
    });

    $('#payrollStatusForm').on('submit', function() {
        const csrfFieldName = <?= json_encode(csrf_token()) ?>;
        $(this).find('input[name="' + csrfFieldName + '"]').val(payrollCsrfHash);
    });

    function toNumber(value) {
        value = $.trim(value);
        const negative = value.startsWith('(') && value.endsWith(')');
        value = value.replace(/[(),]/g, '');
        const amount = parseFloat(value);
        return Number.isFinite(amount) ? amount * (negative ? -1 : 1) : 0;
    }

    function computeNetPay(row) {

        let grossPay = toNumber(row.find('.gross-pay').text());

        let advances = toNumber(row.find('.advances').text());
        const caBalance = toNumber(row.find('.ca-balance').text());
        row.find('.ca-remaining').text(formatAmount(Math.max(0, caBalance - advances)));

        let pagibigEmployee = toNumber(row.find('.pagibig-employee').text());
        let sssEmployee = toNumber(row.find('.sss-employee').text());
        let philhealthEmployee = toNumber(row.find('.philhealth-employee').text());

        let hdmfLoan = toNumber(row.find('.hdmf-loan').text());
        let sssLoan = toNumber(row.find('.sss-loan').text());
        let wTax = toNumber(row.find('.w-tax').text());

        if (autoSemiMonthlyWht) {
            const taxableCompensation = Math.max(0, grossPay - pagibigEmployee - sssEmployee - philhealthEmployee);
            if (taxableCompensation <= 10417) wTax = 0;
            else if (taxableCompensation <= 16666) wTax = (taxableCompensation - 10417) * 0.15;
            else if (taxableCompensation <= 33332) wTax = 937.50 + (taxableCompensation - 16667) * 0.20;
            else if (taxableCompensation <= 83332) wTax = 4270.70 + (taxableCompensation - 33333) * 0.25;
            else if (taxableCompensation <= 333332) wTax = 16770.70 + (taxableCompensation - 83333) * 0.30;
            else wTax = 91770.70 + (taxableCompensation - 333333) * 0.35;
            wTax = Math.round((wTax + Number.EPSILON) * 100) / 100;
            row.find('.w-tax').text(wTax.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        }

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

    function applyLateGrace(row) {
        const weightedMinutes = Math.max(0, Number(row.attr('data-late-weighted-minutes')) || 0);
        const minuteRate = Math.max(0, Number(row.attr('data-late-minute-rate')) || 0);
        const graceInput = row.find('.late-grace-minutes');
        const graceMinutes = Math.max(0, Math.floor(Number(graceInput.val()) || 0));
        graceInput.val(graceMinutes);

        const adjustedMinutes = Math.max(0, weightedMinutes - graceMinutes);
        const previousLateAmount = toNumber(row.find('.late').text());
        const adjustedLateAmount = Math.round((adjustedMinutes * minuteRate + Number.EPSILON) * 100) / 100;
        const grossPay = toNumber(row.find('.gross-pay').text()) + previousLateAmount - adjustedLateAmount;

        row.find('.late-adjusted-display').text(Number(adjustedMinutes.toFixed(2)).toString());
        row.find('.late').text(formatAmount(adjustedLateAmount));
        row.find('.gross-pay').text(formatAmount(grossPay));
        computeNetPay(row);
    }

    function computeTotals() {
        let totalRegularPay = 0;
        let totalAllowances = 0;
        let totalRetro = 0;
        let totalLeave = 0;
        let totalOt = 0;
        let totalHoliday = 0;
        let totalLate = 0;
        let totalUndertime = 0;
        let totalAbsences= 0;

        let totalGross = 0;
        let totalAdvances = 0;
        let totalCaRemaining = 0;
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
            let retro = toNumber(row.find('.retro-amount').text());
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
            totalRetro += retro;
            totalLeave += leave;
            totalOt += ot;
            totalHoliday += holiday;
            totalLate += late;
            totalUndertime += undertime;
            totalAbsences += absences;
            totalGross += grossPay;
            totalAdvances += advances;
            totalCaRemaining += toNumber(row.find('.ca-remaining').text());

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
        $('.total_retro').text(formatAmount(totalRetro));
        $('.total_leave').text(formatAmount(totalLeave));

        $('.total_ot').text(formatAmount(totalOt));
        $('.total_holiday').text(formatAmount(totalHoliday));
        $('.total_late').text(formatAmount(totalLate));
        $('.total_undertime').text(formatAmount(totalUndertime));
        $('.total_absences').text(formatAmount(totalAbsences));

        $('.total_gross_pay').text(formatAmount(totalGross));
        $('.total_advances').text(formatAmount(totalAdvances));
        $('.total_ca_remaining').text(formatAmount(totalCaRemaining));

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

    $(document).on('input', '.late-grace-minutes', function() {
        applyLateGrace($(this).closest('tr'));
    });

    $('#timesheetTable tbody tr.new-row').each(function () {
        computeNetPay($(this));
    });

    $('#btnPay1').on('click', function() {
        const button = $(this);
        const updates = [];
        $('#timesheetTable tbody tr.new-row').each(function() {
            const row = $(this);
            const amount = (selector) => toNumber(row.find(selector).text());
            updates.push({
                employee_id: Number(row.data('id')),
                basic_salary_earned: (amount('.regular_pay') + amount('.leave') - amount('.late') - amount('.undertime') - amount('.absences')).toFixed(2),
                pagibig_employer: row.find('.pagibig-employer').text().trim(),
                pagibig_employee: row.find('.pagibig-employee').text().trim(),
                sss_employer: row.find('.sss-employer').text().trim(),
                sss_employee: row.find('.sss-employee').text().trim(),
                philhealth_employer: row.find('.philhealth-employer').text().trim(),
                philhealth_employee: row.find('.philhealth-employee').text().trim(),
                hdmf_loan: row.find('.hdmf-loan').text().trim(),
                sss_loan: row.find('.sss-loan').text().trim(),
                loan_breakdown: getLoanBreakdown(row),
                ca_payment: row.find('.advances').text().trim(),
                withholding_tax: row.find('.w-tax').text().trim(),
                late_grace_minutes: row.find('.late-grace-minutes').val() || '0',
                late_grace_reason: row.find('.late-grace-reason').val()?.trim() || ''
            });
        });

        button.prop('disabled', true);
        $('#summary-save-status').text('Saving…');
        $.ajax({
            url: <?= json_encode(base_url('payroll/summary/' . $payroll_id . '/save')) ?>,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                adjustments: updates,
                net_total: $('.total_net_pay').text().trim()
            }),
            beforeSend: function(xhr) {
                xhr.setRequestHeader(<?= json_encode(config('Security')->headerName) ?>, payrollCsrfHash);
            },
            success: function(response) {
                updateCsrfHash(response);
                $('#summary-save-status').text(response.msg || 'Saved.');
            },
            error: function(xhr) {
                updateCsrfHash(xhr.responseJSON);
                $('#summary-save-status').text(xhr.responseJSON?.msg || 'Could not save summary adjustments.');
            },
            complete: function(xhr) {
                updateCsrfHash(xhr.responseJSON);
                button.prop('disabled', false);
            }
        });
    });

    function payslipData(row) {
        const amount = (selector) => toNumber(row.find(selector).text());
        return {
            employee_id: Number(row.data('id')),
            salary_rate: amount('.salary-rate'),
            regular_pay: amount('.regular_pay'),
            allowances: amount('.allowances'),
            retro: amount('.retro-amount'),
            leave: amount('.leave'),
            overtime: amount('.ot'),
            holiday: amount('.holiday'),
            late: amount('.late'),
            undertime: amount('.undertime'),
            absences: amount('.absences'),
            gross_pay: amount('.gross-pay'),
            advances: amount('.advances'),
            ca_payment: amount('.advances'),
            sss: amount('.sss-employee'),
            philhealth: amount('.philhealth-employee'),
            pagibig: amount('.pagibig-employee'),
            pagibig_loan: amount('.hdmf-loan'),
            sss_loan: amount('.sss-loan'),
            loan_breakdown: getLoanBreakdown(row),
            withholding_tax: amount('.w-tax'),
            total_deductions: amount('.less-2'),
            net_pay: amount('.net-pay')
        };
    }

    function payrollSummaryRowData(row) {
        const amount = (selector) => toNumber(row.find(selector).text());
        return {
            employee_id: Number(row.data('id')),
            salary_rate: amount('.salary-rate'),
            regular_pay: amount('.regular_pay'),
            allowances: amount('.allowances'),
            retro: amount('.retro-amount'),
            leave: amount('.leave'),
            overtime: amount('.ot'),
            holiday: amount('.holiday'),
            late: amount('.late'),
            undertime: amount('.undertime'),
            absences: amount('.absences'),
            gross_pay: amount('.gross-pay'),
            advances: amount('.advances'),
            ca_payment: amount('.advances'),
            pagibig_employer: amount('.pagibig-employer'),
            pagibig_employee: amount('.pagibig-employee'),
            sss_employer: amount('.sss-employer'),
            sss_employee: amount('.sss-employee'),
            philhealth_employer: amount('.philhealth-employer'),
            philhealth_employee: amount('.philhealth-employee'),
            hdmf_loan: amount('.hdmf-loan'),
            sss_loan: amount('.sss-loan'),
            withholding_tax: amount('.w-tax'),
            total_deductions: amount('.less-2'),
            net_pay: amount('.net-pay')
        };
    }

    async function openPayslipPdf(button, url, body) {
        const pdfWindow = window.open('', '_blank');
        if (!pdfWindow) {
            alert('Allow pop-ups to open the printable PDF.');
            return false;
        }

        button.prop('disabled', true);
        try {
            const response = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    <?= json_encode(config('Security')->headerName) ?>: payrollCsrfHash
                },
                body: JSON.stringify(body)
            });
            const nextCsrfHash = response.headers.get('X-CSRF-Hash');
            if (nextCsrfHash) payrollCsrfHash = nextCsrfHash;
            if (!response.ok) {
                const error = await response.json().catch(() => ({}));
                throw new Error(error.message || 'Could not generate the PDF.');
            }
            const pdfUrl = URL.createObjectURL(await response.blob());
            pdfWindow.location = pdfUrl;
            setTimeout(() => URL.revokeObjectURL(pdfUrl), 60000);
        } catch (error) {
            pdfWindow.close();
            alert(error.message || 'Could not generate the PDF.');
        } finally {
            button.prop('disabled', false);
        }
        return true;
    }

    $('#timesheetTable').on('click', '.generate-payslip', function() {
        const row = $(this).closest('tr');
        openPayslipPdf(
            $(this),
            <?= json_encode(base_url('payroll/summary/' . $payroll_id . '/payslip/')) ?> + encodeURIComponent(row.data('id')),
            payslipData(row)
        );
    });

    $('#btnGeneratePayslips').on('click', function() {
        const rows = $('#timesheetTable tbody tr.new-row');
        const payslips = rows.map(function() { return payslipData($(this)); }).get();
        openPayslipPdf(
            $(this),
            <?= json_encode(base_url('payroll/summary/' . $payroll_id . '/payslips')) ?>,
            { payslips: payslips }
        );
    });

    $('#btnPrintPeriodSummary').on('click', function() {
        const rows = $('#timesheetTable tbody tr.new-row');
        const summaryRows = rows.map(function() { return payrollSummaryRowData($(this)); }).get();
        openPayslipPdf(
            $(this),
            <?= json_encode(base_url('payroll/summary/' . $payroll_id . '/report')) ?>,
            { rows: summaryRows }
        );
    });

    $('#fab-bottom').on('click', function() {
        window.scrollTo({
            top: document.documentElement.scrollHeight,
            behavior: 'smooth'
        });
    });

}); 
</script>
<?= $this->endSection() ?>

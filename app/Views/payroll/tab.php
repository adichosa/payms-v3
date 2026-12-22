<div class="card border-0 shadow-sm dtr-card">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 mb-0">Attendance records</h2>
            <small class="text-muted">Edit punch times, then save to recalculate worked minutes and deductions.</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge text-bg-warning">Missing punch</span>
            <span class="badge text-bg-danger">Invalid time order</span>
            <span class="badge text-bg-light border"><?= array_sum(array_map('count', $result)) ?> rows</span>
        </div>
    </div>
    <div class="card-body p-0">
<div class="table-responsive">    

        <table class="table table-bordered table-striped table-hover align-middle w-100 mb-0" id="timesheetTable">
        <thead class="">
            <tr>
            <!-- <th><input type="checkbox" id="selectAll"></th> -->
            <th class="">ID</th>   
            <th>Bio No</th>
            <th>Date</th>
            <th>AM-in</th>
            <th>AM-out</th>  
            <th>PM-in</th>
            <th>PM-out</th>
            <th>Hrs Worked <sup>(mins)</sup></th>
            <th>Late <sup>(mins)</sup></th>
            <th>Undertime <sup>(mins)</sup></th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($result as $key => $value) {
                
            ?>
            <tr><th colspan="10" class="align-middle text-center wday"><?=$key?></th></tr>
            <?php
            foreach ($value as $key2 => $value2) {
                $clocked = static fn ($time): bool => ! in_array(trim((string) ($time ?? '')), ['', '00:00', '00:00:00'], true);
                $hasMissingPunch = false;
                $hasInvalidOrder = false;
                foreach ([['am_in', 'am_out'], ['pm_in', 'pm_out']] as [$clockIn, $clockOut]) {
                    $hasIn = $clocked($value2[$clockIn] ?? null);
                    $hasOut = $clocked($value2[$clockOut] ?? null);
                    if (! $hasIn || ! $hasOut) $hasMissingPunch = true;
                    if ($hasIn && $hasOut) {
                        $inTimestamp = strtotime(($value2['date'] ?? '') . ' ' . $value2[$clockIn]);
                        $outTimestamp = strtotime(($value2['date'] ?? '') . ' ' . $value2[$clockOut]);
                        if ($inTimestamp !== false && $outTimestamp !== false && $outTimestamp <= $inTimestamp) $hasInvalidOrder = true;
                    }
                }
                $attentionClass = $hasInvalidOrder
                    ? 'table-danger dtr-invalid-time'
                    : ($hasMissingPunch ? 'table-warning dtr-missing-punch' : '');
                $attentionTitle = $hasInvalidOrder
                    ? 'Clock-out time is not after its clock-in time.'
                    : ($hasMissingPunch ? 'One or more clock-in or clock-out times are missing.' : '');
            ?>
            <tr data-id="<?=@$value2['id']?>" class="new-row <?= $attentionClass ?>" title="<?= esc($attentionTitle) ?>">
                <td class="id"><?=@$value2['id']?></td>
                <td class="employee-no"><?=@$value2['emp_no']?></td>
                <td class="wday"><?=@$value2['date']?></td>
                <td contenteditable="true" class="time-cell editable am-in"><?=@$value2['am_in']?></td>
                <!-- <td contenteditable="true"
                    class="time-cell editable pm-out"
                    style="color: <?= (@$value2['am_in'] === '00:00:00') ? 'orange' : 'black' ?>;">
                    <?= @$value2['am_in'] ?>
                </td> -->
                <td contenteditable="true" class="time-cell editable am-out"><?=@$value2['am_out']?></td>
                <!-- <td contenteditable="true"
                    class="time-cell editable pm-out"
                    style="color: <?= (@$value2['am_out'] === '00:00:00') ? 'orange' : 'black' ?>;">
                    <?= @$value2['am_out'] ?>
                </td> -->
                <td contenteditable="true" class="time-cell editable pm-in"><?=@$value2['pm_in']?></td>
                <!-- <td contenteditable="true"
                    class="time-cell editable pm-out"
                    style="color: <?= (@$value2['pm_in'] === '00:00:00') ? 'orange' : 'black' ?>;">
                    <?= @$value2['pm_in'] ?>
                </td> -->
                <td contenteditable="true" class="time-cell editable pm-out"><?=@$value2['pm_out']?></td>
                <!-- <td contenteditable="true"
                    class="time-cell editable pm-out"
                    style="color: <?= (@$value2['pm_out'] === '00:00:00') ? 'orange' : 'black' ?>;">
                    <?= @$value2['pm_out'] ?>
                </td> -->
                <td class="hours-worked"><?=@$value2['hrs_worked']?></td>
                <td class="hours-late"><?=@$value2['late']?></td>
                <td class="hours-undertime"><?=@$value2['undertime']?></td>
            </tr>
            <?php }?>
            <?php }?>
        </tbody>
        <tfoot class="table"></tfoot>
        </table>
</div>
    </div>
</div>



<?php $isEditDtr = ! empty($is_edit); ?>
<div class="d-flex flex-wrap justify-content-start align-items-center gap-2 mt-3 dtr-actions">
    <button type="button" id="btnPay1" class="btn btn-primary btnSave <?=GotAccess('Payroll',0,0,1)?>" <?= $isEditDtr ? 'disabled' : '' ?> aria-label="Save DTR" title="Save DTR">
        <i class="bi bi-floppy" aria-hidden="true"></i>
    </button>

    <div class="btn-group" role="group" aria-label="Payroll navigation">
    <?php if ($isEditDtr): ?>
    <a href="<?= base_url('payroll') ?>" class="btn btn-outline-secondary" onclick="if (document.referrer && new URL(document.referrer).origin === window.location.origin) { window.history.back(); return false; }">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Back
    </a>
    <?php endif; ?>
    <a href="<?= base_url('payroll/summary/'. ($payroll_id ?? session()->get('payroll')['id'])) ?>" class="btn btn-primary next-summary <?= $isEditDtr ? '' : 'disabled' ?> <?=GotAccess('Payroll',0,0,1)?>" aria-disabled="<?= $isEditDtr ? 'false' : 'true' ?>" tabindex="<?= $isEditDtr ? '0' : '-1' ?>">
        Next <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </a>
    </div>
</div>


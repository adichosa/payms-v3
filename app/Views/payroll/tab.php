<div class="table-responsive">    

        <table class="table table-bordered align-middle w-10" id="timesheetTable">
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
                
            ?>
            <tr data-id="<?=@$value2['id']?>" class="new-row">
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




<div class="col-auto">                
    <button type="button" id="btnPay1" class="btn btn-primary  btnSave <?=GotAccess('Payroll',0,0,1)?>">
        <i class="bi bi-floppy"></i>
    </button>
    

    <a href="<?= base_url('payroll/summary/'. ($payroll_id ?? session()->get('payroll')['id'])) ?>" class="btn btn-primary <?=GotAccess('Payroll',0,0,1)?>">
        Next >>
    </a>
</div>


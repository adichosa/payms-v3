
<div class="mb-3 d-flex justify-content-end gap-2">
<button type="button" id="addRowBtnSSS" class="btn btn-primary btn-sm <?=GotAccess('Contributions',0,0,1)?>">Add Row</button>
<button type="button" id="deleteSelectedBtnSSS" class="btn btn-danger btn-sm <?=GotAccess('Contributions',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="sssTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th class="d-none">ID</th>   
        <th class="">Salary From</th>
        <th class="">Salary To</th>
        <th>Regular SS MSC</th>
        <th>MPF MSC</th>
        <th>Employee Regular SS</th>
        <th>Employer Regular SS</th>
        <th>Employee MPF</th>
        <th>Employer MPF</th>
        <th>Employer EC</th>
        <th>Effective From</th>
        <th>Effective To</th>
        <th>Previous Employee Share</th>
        <th>Previous Employer Share</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    </tfoot>
    </table>
</div>



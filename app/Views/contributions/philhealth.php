
<div class="mb-3 d-flex justify-content-end gap-2">
<!-- <button type="button" id="addRowBtnPHILHEALTH" class="btn btn-primary btn-sm <?=GotAccess('Contributions',0,0,1)?>">Add Row</button>
<button type="button" id="deleteSelectedBtnPHILHEALTH" class="btn btn-danger btn-sm <?=GotAccess('Contributions',0,1,0)?>">Delete Selected</button> -->
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="philhealthTable">
    <thead class="">
        <tr>
        <th class="d-none"><input type="checkbox" id="selectAll"></th>
        <th class="d-none">ID</th>   
        <th class="">Employee Share (in %)</th>
        <th class="">Employer Share (in %)</th>        
        <th class="">% of Basic Pay</th>        
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    </tfoot>
    </table>
</div>





<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn-skills" class="btn btn-primary btn-sm <?=GotAccess('Employee',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn-skills" class="btn btn-danger btn-sm <?=GotAccess('Employee',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="skillsTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th class="d-none">ID</th>   
        <th>Skill</th>
              
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
   
    </tfoot>
    </table>
</div>



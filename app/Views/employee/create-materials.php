

<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('RS',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn" class="btn btn-danger btn-sm <?=GotAccess('RS',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="itemTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th>ID</th>   
        <th>Description of Item</th>
        <th>Category</th>        
        <th>Unit</th>
        <th>Qty</th>
       
        <th>PO#</th>
        <th>Remarks</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    <tr>
        <th colspan="10" class="">
            <div class=" p-2">
                   
                <label for="name" class="form-label">Purpose</label>
                <textarea class="form-control" id="purpose" name="purpose" ><?=@$rs['purpose']?></textarea>
            </div>
        
        </th>
        <!-- <th id="totalPrice" colspan="2">0.00</th> -->
    </tr>
    </tfoot>
    </table>
</div>





<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn-children" class="btn btn-primary btn-sm <?=GotAccess('Employee',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn-children" class="btn btn-danger btn-sm <?=GotAccess('Employee',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="childrenTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th class="d-none">ID</th>   
        <th>Name</th>
              
        </tr>
    </thead>
    <tbody>
    <?php
    if (!empty($employee['name_of_children'])){
    $children = unserialize(@$employee['name_of_children']);
    // dd($children);
    if (!empty($children)){
        foreach ($children as $key => $child) {
            

    ?>
        <tr data-id="—" class="new-row">
            <td width="5%"><input type="checkbox" class="row-check"></td>
            <td width="5%" class="d-none">—</td>
            <?php if (is_array($child)){?>
                <td width="90%" contenteditable="true" class="name"><?=@$child['name']?></td>
            <?php }else{?>
                <td width="90%" contenteditable="true" class="name"><?=@$child->name?></td>  
            <?php }?>              
        </tr>
    <?php }}}?>

    </tbody>
    <tfoot class="table">
   
    </tfoot>
    </table>
</div>



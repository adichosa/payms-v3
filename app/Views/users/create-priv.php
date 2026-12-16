
<div class="mb-3 d-flex justify-content-end gap-2">
    <!-- <button id="addRowBtn" class="btn btn-primary btn-sm">Add Row</button>
    <button id="deleteSelectedBtn" class="btn btn-danger btn-sm">Delete Selected</button> -->
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="accessrightTable">
    <thead class="">
        <tr>        
        <th>Form</th>
        <th>Access Right</th>        
        </tr>
    </thead>
    <tbody>
        <?php foreach ($forms as $form): ?>
            <?php $selected = $access_rights[normalizeAccessFormName($form['name'])] ?? 'none'; ?>
            <tr>
                <td class="form"><?= esc($form['name']) ?></td>
                <td>
                    <select class="form-select form-select-sm access-right-select">
                        <option value="none" <?= $selected === 'none' ? 'selected' : '' ?>>None</option>
                        <option value="read" <?= $selected === 'read' ? 'selected' : '' ?>>Read</option>
                        <option value="read/write" <?= $selected === 'read/write' ? 'selected' : '' ?>>Read/Write</option>
                    </select>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    </table>
</div>



<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  
</style>
<?= $this->endSection() ?> 

<?= $this->section('content') ?>
    <form action="" method="post" id="contributionForm">
        <div class="accordion pb-5" id="sssAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#sss">
                    SSS
                </button>
                </h2>
                <div id="sss" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <?=view('contributions/sss',[])?>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion pb-5" id="pagibigAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#pagibig">
                    Pag-ibig
                </button>
                </h2>
                <div id="pagibig" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <?=view('contributions/pag-ibig',[])?>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion pb-5" id="philhealthAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#philhealth">
                    Phil Health
                </button>
                </h2>
                <div id="philhealth" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <?=view('contributions/philhealth',[])?>
                    </div>
                </div>
            </div>
        </div>

        

        <div class="p-3">
            <button type="button" class="btn btn-success btnSave <?=GotAccess('Contributions',0,0,1)?>">Save</button>
            <a href="<?= base_url('contributions') ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    
    $(function(){
    });

    $(document).ready(function() {
        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            $('.btnSave').prop('disabled', true);
            

            let contributions = [];
            let rows = [];
            $('#sssTable tbody tr').each(function() {
                const row = $(this);
                rows.push({
                    id: row.data('id'),                    
                    salary_from: row.find('.salary_from').text(),
                    salary_to: row.find('.salary_to').text(),                    
                    regular_ss_msc: row.find('.regular_ss_msc').text(),
                    mpf_msc: row.find('.mpf_msc').text(),
                    employee_regular_ss: row.find('.employee_regular_ss').text(),
                    employer_regular_ss: row.find('.employer_regular_ss').text(),
                    employee_mpf: row.find('.employee_mpf').text(),
                    employer_mpf: row.find('.employer_mpf').text(),
                    ec: row.find('.ec').text(),
                    effective_from: row.find('.effective_from').text(),
                    effective_to: row.find('.effective_to').text(),
                });
            });
            contributions.push({ name: "sss", value: rows});


            rows=[];
            $('#pagibigTable tbody tr').each(function() {
                const row = $(this);
                rows.push({
                    id: row.data('id'),                    
                    salary_from: row.find('.salary_from').text(),
                    salary_to: row.find('.salary_to').text(),                    
                    employee_share: row.find('.employee_share').text(),
                    employer_share: row.find('.employer_share').text(),
                    max_contribution: row.find('.max_contribution').text(),
                });
            });
            contributions.push({ name: "pagibig", value: rows});
            
            rows=[];
            $('#philhealthTable tbody tr').each(function() {
                const row = $(this);
                rows.push({
                    id: row.data('id'),                    
                    employee_share: row.find('.employee_share').text(),
                    employer_share: row.find('.employer_share').text(),    
                    rate: row.find('.rate').text(),
                });
            });
            contributions.push({ name: "philhealth", value: rows});

            

            const cleaned = contributions.map(group => ({
                ...group,
                value: group.value.filter(row => {
                    return Object.entries(row).some(([key, val]) => {
                        if (key === "id") return false; // ignore 
                        
                        return val !== null && val !== "";
                    });
                })
            }));

            
            
            console.log("Contributions",cleaned);


            // return;

            $.ajax({
                url: "<?= base_url('contributions/store'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(contributions),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        // return ;
                        window.location.href = "<?= base_url('contributions/'); ?>";
                    


                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });

            $('.btnSave').prop('disabled', false);
        });


        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });
 
        // Add new row
        $('#addRowBtnSSS').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check"></td>
                <td  class='d-none'>—</td>                
                <td contenteditable="true" class="salary_from"></td>               
                <td contenteditable="true" class="salary_to"></td>
                <td contenteditable="true" class="regular_ss_msc"></td>
                <td contenteditable="true" class="mpf_msc">0</td>
                <td contenteditable="true" class="employee_regular_ss"></td>
                <td contenteditable="true" class="employer_regular_ss"></td>
                <td contenteditable="true" class="employee_mpf">0</td>
                <td contenteditable="true" class="employer_mpf">0</td>
                <td contenteditable="true" class="ec"></td>
                <td contenteditable="true" class="effective_from"></td>
                <td contenteditable="true" class="effective_to"></td>
                <td class="legacy_employee_share">—</td>
                <td class="legacy_employer_share">—</td>
            </tr>`;

            $('#sssTable tbody').prepend(newRow);
        });

        // Add new row
        // $('#addRowBtnPAGIBIG').click(function() {
        //     const newRow = `
        //     <tr data-id="—" class="new-row">
        //         <td><input type="checkbox" class="row-check"></td>
        //         <td  class='d-none'>—</td>
        //         <td contenteditable="true" class="employee_share"></td>
        //         <td contenteditable="true" class="employer_share"></td>
                
        //     </tr>`;

        //     $('#pagibigTable tbody').prepend(newRow);
        // });

        // Add new row
        // $('#addRowBtnPHILHEALTH').click(function() {
        //     const newRow = `
        //     <tr data-id="—" class="new-row">
        //         <td><input type="checkbox" class="row-check"></td>
        //         <td  class='d-none'>—</td>                
        //         <td contenteditable="true" class="salary_from"></td>               
        //         <td contenteditable="true" class="salary_to"></td>
        //         <td contenteditable="true" class="rate"></td>                
        //     </tr>`;

        //     $('#philhealthTable tbody').prepend(newRow);
        // });

       

        // Delete selected rows
        $('#deleteSelectedBtnSSS').click(function() {
            let selectedIds = [];

            if (!confirm('Delete selected rows?')) return;

            $('#sssTable tbody tr').each(function() {
                if ($(this).find('.row-check').is(':checked')) {
                    let id = $(this).data('id');
                    
                    selectedIds.push(id);

                    if (selectedIds.length === 0) {
                        alert('Please select rows to delete.');
                        return;
                    }else{
                        $(this).remove();

                    }
                        
                    
                }
            });
        });





         function loadData(sss,philhealth,pagibig){
            // console.log("SSS", sss);
            sss = JSON.parse(sss);
            if (sss.length > 0){
                sss.forEach((row, index) => {
                    const newRow = `
                    <tr data-id="${row.id}" class="new-row">
                        <td><input type="checkbox" class="row-check"></td>
                        <td class='d-none'>—</td>                
                        <td contenteditable="true" class="salary_from">${row.salary_from ?? ''}</td>               
                        <td contenteditable="true" class="salary_to">${row.salary_to ?? ''}</td>
                        <td contenteditable="true" class="regular_ss_msc">${row.regular_ss_msc ?? ''}</td>
                        <td contenteditable="true" class="mpf_msc">${row.mpf_msc ?? ''}</td>
                        <td contenteditable="true" class="employee_regular_ss">${row.employee_regular_ss ?? ''}</td>
                        <td contenteditable="true" class="employer_regular_ss">${row.employer_regular_ss ?? ''}</td>
                        <td contenteditable="true" class="employee_mpf">${row.employee_mpf ?? ''}</td>
                        <td contenteditable="true" class="employer_mpf">${row.employer_mpf ?? ''}</td>
                        <td contenteditable="true" class="ec">${row.ec ?? ''}</td>
                        <td contenteditable="true" class="effective_from">${row.effective_from ?? ''}</td>
                        <td contenteditable="true" class="effective_to">${row.effective_to ?? ''}</td>
                        <td class="legacy_employee_share">${row.employee_share ?? ''}</td>
                        <td class="legacy_employer_share">${row.employer_share ?? ''}</td>
                    </tr>`;

                    $('#sssTable tbody').prepend(newRow);
                });
            }else{
                //populate table with default five rows       
                $('#addRowBtnSSS').click(); //Initialize with one row                
            }

            pagibig = JSON.parse(pagibig);
            if (pagibig.length > 0){
                pagibig.forEach((row, index) => {
                    const newRow = `
                    <tr data-id="${row.id}" class="new-row">
                        <td class="d-none"><input type="checkbox" class="row-check"></td>
                        <td  class='d-none'>—</td>                
                        <td contenteditable="true" class="employee_share">${row.employee_share}</td>
                        <td contenteditable="true" class="employer_share">${row.employer_share ?? ''}</td>
                        
                    </tr>`;

                    $('#pagibigTable tbody').prepend(newRow);
                });
            }else{
                //populate table with default five rows       
                const newRow = `
                <tr data-id="—" class="new-row">
                    <td class="d-none"><input type="checkbox" class="row-check"></td>
                    <td  class='d-none'>—</td>
                    <td contenteditable="true" class="employee_share">0</td>
                    <td contenteditable="true" class="employer_share">0</td>
                    
                </tr>`;

                $('#pagibigTable tbody').prepend(newRow);
            }

            philhealth = JSON.parse(philhealth);
            if (philhealth.length > 0){
                philhealth.forEach((row, index) => {
                    const newRow = `
                    <tr data-id="${row.id}" class="new-row">
                        <td class='d-none'><input type="checkbox" class="row-check"></td>
                        <td  class='d-none'>—</td>                
                        <td contenteditable="true" class="employee_share">${row.employee_share}</td>               
                        <td contenteditable="true" class="employer_share">${row.employer_share}</td>
                        <td contenteditable="true" class="rate">${row.rate}</td>
                        
                    </tr>`;

                    $('#philhealthTable tbody').prepend(newRow);
                });
            }else{
                //populate table with default five rows     
                const newRow = `
                <tr data-id="—" class="new-row">
                    <td class='d-none'><input type="checkbox" class="row-check"></td>
                    <td  class='d-none'>—</td>                
                    <td contenteditable="true" class="employee_share">0</td>               
                    <td contenteditable="true" class="employer_share">0</td>
                    <td contenteditable="true" class="rate">0</td>                
                </tr>`;

                $('#philhealthTable tbody').prepend(newRow);
                }


        }
        

        loadData(`<?=$sss?>`,`<?=$philhealth?>`,`<?=$pagibig?>`)
    });   



   
     
    console.log('End of script');
</script>
<?= $this->endSection() ?>



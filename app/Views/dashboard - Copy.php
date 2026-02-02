<?= $this->extend('main') ?>
<?= $this->section('content') ?>
 
  <?php  
  //dd(session()->get())
  
  ?>
            <!--begin::Row-->
            <div class="row">
              <div class="row">
                <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Employees</p>
                  </div>

                  <!-- Employee SVG Icon -->
                  <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4z"/>
                    <path d="M4 20a6 6 0 0 1 12 0v1H4z"/>
                    <path d="M17.5 11a3 3 0 1 0-2.5-5 3.5 3.5 0 0 1 0 5z"/>
                    <path d="M18 20v-1a5 5 0 0 0-2-4 4.5 4.5 0 0 1 6 4v1z"/>
                  </svg>

                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
              </div>
            </div>
            <!--end::Row-->


            <div class="modal fade" 
            id="myModal" 
            data-backdrop="static"
            data-keyboard="false"            
            tabindex="-1"
           
            
            >


              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                  <div class="modal-header">
                    <h5 class="modal-title">Company</h5>
                    <button type="button" class="close" id="closeBtn" data-dismiss="modal">&times;</button>
                  </div>

                  <div class="modal-body">
                   
                    
                    <div calss="row">
                      <div class="col-md-12">
                        <label for="company_id" class="form-label">Select a Company</label>
                          <select class="form-control form-select" id="company_id" name="company_id" 
                              style="width:100%"></select>
                      </div>
                    </div>
                  </div>

                  <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                    <button id="proceed" type="button" class="btn btn-primary" >Proceed</button>
                  </div>

                </div>
              </div>
            </div>

            
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function() 
{

    $('#company_id').select2({
        placeholder: '',
        allowClear: true,
        width: 'resolve', // makes it fit input group width
        containerCssClass: 'form-control select2-custom',
        dropdownParent: $('#myModal'),
        ajax: {
            url: '<?=base_url("companies/get-companies")?>', // your backend endpoint
            dataType: 'json',
            // delay: 250,
            
            data: function (params) {
                return {
                search: params.term // search term from user input
                };
            },
            processResults: function (data) {
                return {
                results: data.map(company => ({
                    id: company.id,
                    text: company.company_code
                }))
                };
            },
            cache: true
        }
    });   


    <?php if(!session()->get('company')){?>
    $('#myModal').modal('show');
    <?php }else{?>
      console.log('Company set. '+  '<?= session()->get('company')['company_code'] ?>');

      $('.logged-in-user').text('<?=session()->get('fullname')?>' + ' <span class="badge bg-info"><?=session()->get('company')['company_code'] ?></span>' );
    <?php }?>

    $('#myModal').on('hide.bs.modal', function (e) {
      if (!$('#company_id').val()) {
        e.preventDefault();
        alert('Please select a company first.');
      }
    });

  

    $('#company_id').on('change', function () {
      const selectedValue = $(this).val();
      // alert(selectedValue);

      if (!selectedValue) return;

      $.ajax({
        url: "<?= site_url('companies/set-company') ?>",
        type: "POST",
        data: {
          selected_id: selectedValue
        },
        success: function (res) {
          console.log('Company set. '+  res.company_code);

          $('.logged-in-user').html($('.logged-in-user').text() + ' <span class="badge bg-info">' + res.company_code + '</span>');
           
            
        },
        error: function (res) {
          alert('Failed to set company. ' +   res);
        }
      });
    });


    function toggleModalLock() 
    {
      const isEmpty = !$('#company_id').val();

      if (isEmpty) {
        $('#myModal').data('bs.modal')._config.backdrop = 'static';
        $('#myModal').data('bs.modal')._config.keyboard = false;
      } else {
        $('#myModal').data('bs.modal')._config.backdrop = true;
        $('#myModal').data('bs.modal')._config.keyboard = true;
      }
    }

    // Close button control
    $('#closeBtn, #proceed').on('click', function () 
    {
      if ($('#company_id').val()) {
        $('#myModal').modal('hide');
        // window.location.href = "<?= base_url('/'); ?>";
      } else {
        alert('Please select a company first.');
      }
    });
}); 
</script>
<?= $this->endSection() ?>

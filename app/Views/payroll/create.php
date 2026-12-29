<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
.time-cell:empty::before {
    content: "HH:MM";
    color: #aaa;
}

#cellMenu { 
    min-width: 160px;
    border-radius: 10px;
    padding: 6px 0;
    animation: fadeIn .08s ease-out;
}
#cellMenu .dropdown-item {
    font-size: 14px;
    cursor: pointer;
}
@keyframes fadeIn {
    from {opacity:0; transform: scale(.95);}
    to {opacity:1; transform: scale(1);}
}

</style>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

<button id="fab-bottom" class="dtr-scroll-fab" type="button" aria-label="Scroll to bottom" title="Scroll to bottom">↓</button>
<input type="hidden" id="payroll_id" value="<?= session()->get('payroll')['id'] ?? '' ?>">



<div class="row payroll">  
  
</div>

<div class="modal fade" 
id="myModal" 
data-backdrop="static"
data-keyboard="false"            
tabindex="-1">


  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Payroll Period</h5>
        <!-- <button type="button" class="close" id="closeBtn" data-dismiss="modal">&times;</button> -->
      </div>

      <div class="modal-body">
        <?php
        //payroll access types
        $pat = unserialize(session()->get('payroll_access_type'));
        if (empty($pat) || !$pat) $pat=[];

        // dd($pat);
        ?>
        <div class="row">
          <div class="col col-7">
            <label for="to" class="form-label">Type</label>
            <select class="form-control form-select" name="payroll_type" id="payroll_type" 
            style="width:100%" placeholder="">
              <option value="" disabled selected>- Select Payroll Type -</option>
              <option value="weekly" class='<?=(in_array("weekly",$pat))?"":"d-none"?>'>Weekly</option>
              <option value="bi-monthly" class='<?=(in_array("bi-monthly",$pat))?"":"d-none"?>'>Bi-Monthly</option>
              <option value="3th month" class='<?=(in_array("13th month",$pat))?"":"d-none"?>'>13ᵗʰ Month</option>
            </select>
          </div>
          <fieldset class="col-12 pt-3" id="contribution_options" disabled>
            <legend class="form-label fs-6 mb-2">Contributions to include</legend>
            <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input contribution-option" id="include_sss" value="sss">
                <label class="form-check-label" for="include_sss">SSS</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input contribution-option" id="include_pagibig" value="pagibig">
                <label class="form-check-label" for="include_pagibig">Pag-IBIG</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input contribution-option" id="include_philhealth" value="philhealth">
                <label class="form-check-label" for="include_philhealth">PhilHealth</label>
            </div>
            <div class="form-text">Selections are saved with this payroll period and applied independently.</div>
          </fieldset>

        </div>
        <div class="row pt-3" id="payroll-date-range">
          <div class="col col-6">
            <label for="from" class="form-label">From</label>
            <input class="form-control" type="date" name="from" id="from" style="width:100%" />
          </div>
          <div class="col col-6">
            <label for="to" class="form-label">To</label>
            <input class="form-control" type="date" name="to" id="to" style="width:100%" />
          </div>
        </div>
        <div class="row pt-3 d-none" id="payroll-thirteenth-range">
          <div class="col col-6">
            <label for="thirteenth_from" class="form-label">Coverage From</label>
            <input class="form-control" type="date" id="thirteenth_from" />
          </div>
          <div class="col col-6">
            <label for="thirteenth_to" class="form-label">Coverage To</label>
            <input class="form-control" type="date" id="thirteenth_to" />
          </div>
        </div>
      </div>

      <div class="row pt-5 emp-select d-none">
          <div class="col col-12">
            <div class="emp-list" style="max-height: 50vh; overflow-y: auto;">
              <div class="d-flex justify-content-center align-items-center" style="height: 10vh;">
                <div class="spinner-border text-secondary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
              </div>
            </div>
          </div>
          
        
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary cancel" data-dismiss="modal">Cancel</button>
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
    let allowClose = false;
    let payrollId = $('#payroll_id').val(); 
    let selectedCell = null;
    let payrollCsrfHash = <?= json_encode(csrf_hash()) ?>;
    const refreshPayrollCsrfHash = function(response) {
      if (response && response.csrf_hash) {
        payrollCsrfHash = response.csrf_hash;
      }
    };

    $.ajaxSetup({
      beforeSend: function(xhr, settings) {
        if (String(settings.type).toUpperCase() === 'POST') {
          xhr.setRequestHeader('<?= esc(config('Security')->headerName) ?>', payrollCsrfHash);
        }
      },
      complete: function(xhr) {
        refreshPayrollCsrfHash(xhr.responseJSON);
      }
    });

    $('#page-loader').hide(); 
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

    $('.cancel').on('click', function () 
    {   
        allowClose = true;
        $('#myModal').modal('hide');
    });

    function updatePayrollPeriodFields() {
      const is13thMonth = $('#payroll_type').val() === '3th month';
      $('#payroll-date-range').toggleClass('d-none', is13thMonth);
      $('#payroll-thirteenth-range').toggleClass('d-none', !is13thMonth);
    }

    let employeeRequest = null;
    let payrollDtrHasUnsavedChanges = false;
    function setNextSummaryEnabled() {
      const $next = $('.next-summary');
      $next.removeClass('disabled')
        .attr('aria-disabled', 'false')
        .attr('tabindex', '0');
    }
    $(document).on('click', '.next-summary[aria-disabled="true"]', function(event) {
      event.preventDefault();
    });
    $(document).on('click', '#fetch-new-dtr-logs', function() {
      if (payrollDtrHasUnsavedChanges) {
        alert('Save your DTR changes before fetching new logs.');
        return;
      }
      const $button = $(this);
      if ($button.prop('disabled')) return;
      $button.prop('disabled', true).addClass('disabled');
      $button.data('original-label', $button.html()).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Fetching...');

      $.ajax({
        url: "<?= base_url('payroll/fetch-new-dtr') ?>",
        method: 'POST',
        data: { payroll_id: $('#payroll_id').val() },
        success: function(response) {
          refreshPayrollCsrfHash(response);
          if (response.status !== 'success') {
            alert(response.msg || 'New DTR logs could not be fetched.');
            return;
          }
          retreive_dtr();
          const messages = [];
          if (response.inserted_rows > 0) messages.push(response.inserted_rows + ' new DTR row(s) added.');
          if (response.updated_rows > 0) messages.push(response.updated_rows + ' blank DTR row(s) filled from source logs.');
          alert(messages.length ? messages.join('\n') : 'No new DTR logs were found.');
        },
        error: function(xhr) {
          refreshPayrollCsrfHash(xhr.responseJSON);
          alert(xhr.responseJSON?.msg || 'New DTR logs could not be fetched. Please try again.');
        },
        complete: function() {
          $button.prop('disabled', false).removeClass('disabled').html($button.data('original-label'));
        }
      });
    });
    $(document).on('input', '#timesheetTable .time-cell', function() {
      payrollDtrHasUnsavedChanges = true;
      setNextSummaryEnabled(false);
    });

    $('#payroll_type').on('change', function() {
        updatePayrollPeriodFields();
        const payrollType = $(this).val();
        if (employeeRequest) employeeRequest.abort();
        $('.emp-list').empty();

        if (payrollType === '3th month' || !payrollType) {
          $('.emp-select').addClass('d-none');
          $('#contribution_options').prop('disabled', true).find('.contribution-option').prop('checked', false);
          return;
        }

        $('.emp-select').removeClass('d-none').find('.emp-list').html(
          '<div class="d-flex justify-content-center align-items-center" style="height:10vh"><div class="spinner-border text-secondary" role="status"><span class="visually-hidden">Loading...</span></div></div>'
        );
        if (payrollType === 'weekly' || payrollType === 'bi-monthly') {
          $('#contribution_options').prop('disabled', false).find('.contribution-option').prop('checked', true);
        } else {
          $('#contribution_options').prop('disabled', true).find('.contribution-option').prop('checked', false);
        }

        employeeRequest = $.ajax({
          url: "<?= site_url('employee/get-employees-by-payfrequency') ?>",
          type: 'GET',
          dataType: 'json',
          data: { pay_frequency: payrollType === 'bi-monthly' ? 'semi-monthly' : 'weekly' },
          success: function (employees) {
            const $list = $('<div>', { class: 'table-responsive', css: { 'max-height': '400px', width: '95%', 'overflow-y': 'auto', margin: '0 10px' } });
            $('<p>').append($('<small>').text('You may specifically limit this Payroll to the selected employees.')).appendTo($list);
            const $table = $('<table>', { class: 'table table-bordered table-striped' });
            const $head = $('<thead>').appendTo($table);
            const $header = $('<tr>').appendTo($head);
            $('<th>', { class: 'd-none' }).text('ID').appendTo($header);
            $('<th>', { width: 40 }).append($('<input>', { type: 'checkbox', id: 'checkAll', 'aria-label': 'Select all employees' })).appendTo($header);
            $('<th>').text('Employee Name').appendTo($header);
            const $body = $('<tbody>').appendTo($table);
            employees.forEach(function(employee) {
              const $row = $('<tr>').appendTo($body);
              $('<td>', { class: 'd-none' }).text(employee.id).appendTo($row);
              $('<td>').append($('<input>', {
                type: 'checkbox', class: 'employee-check', value: employee.id,
                'aria-label': 'Select ' + employee.fullname
              })).appendTo($row);
              $('<td>').text(employee.fullname).appendTo($row);
            });
            $list.append($table);
            $('.emp-list').empty().append($list);
          },
          error: function (xhr, status) {
            if (status !== 'abort') $('.emp-list').text('Unable to load employees for this payroll type.');
          }
        });
    });

    $(document).on('change', '#checkAll', function() {
        $('.employee-check').prop('checked', $(this).is(':checked'));
    });
    
    
    <?php if(!session()->get('payroll')){?>
      $('#myModal').modal('show');
    <?php }else{?>
      <?php if(session()->get('dont-save')){ ?>
        console.log('Retreive only');
        retreive_dtr();
      <?php }else{?>
        console.log('Generate', '<?=session()->get("company_id")?>');
        generate_dtr(<?=session()->get('payroll')['id']?>);
      <?php }?>
    <?php }?>
    

    $('#myModal').on('hide.bs.modal', function (e) {
      if (allowClose) {
            allowClose = false; // reset
            window.location.href = "<?= base_url('payroll/'); ?>";
        }

      const is13thMonth = $('#payroll_type').val() === '3th month';
      const coverageFrom = is13thMonth ? $('#thirteenth_from').val() : $('#from').val();
      const coverageTo = is13thMonth ? $('#thirteenth_to').val() : $('#to').val();
      if (!$('#payroll_type').val() || !coverageFrom || !coverageTo || coverageFrom > coverageTo) {
        e.preventDefault();
        // alert('Please select a company first.');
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

          $('.logged-in-user').text($('.logged-in-user').text() + ' [' + res.company_code + '] ');
           
            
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
    $('#closeBtn').on('click', function () 
    {
      if ($('#company_id').val()) {
        $('#myModal').modal('hide');
      } else {
        // alert('Please select a company first.');
      }
    });

    $('#proceed').on('click', function() 
    {
      console.log('Proceed button pressed!');

      $('.payroll').html('<div id="page-loader" class="d-flex flex-column justify-content-center align-items-center d-none">'+
        '<div class="spinner-border text-dark mb-2" role="status"></div>'+
        '<span>Loading...</span>'+
        '</div>');
      // console.log('here');
      
      const payrollType = $('#payroll_type').val();
      const is13thMonth = payrollType === '3th month';
      const payrollFrom = is13thMonth ? $('#thirteenth_from').val() : $('#from').val();
      const payrollTo = is13thMonth ? $('#thirteenth_to').val() : $('#to').val();
      if (!payrollType || !payrollFrom || !payrollTo || payrollFrom > payrollTo) {
        $('.payroll').html('');
        return;
      }
      // console.log('123');



      const selectedContributions = $('.contribution-option:checked').map(function(){ return this.value; }).get();
      const payroll = {
        payroll_type: payrollType,
        from: payrollFrom,
        to: payrollTo,
        include_contributions: selectedContributions.length > 0 ? 1 : 0,
        selected_contributions: selectedContributions,
        selected_employee_ids: ['weekly', 'bi-monthly'].includes(payrollType)
          ? $('.employee-check:checked').map(function(){ return Number(this.value); }).get()
          : [],
        <?= json_encode(csrf_token()) ?>: <?= json_encode(csrf_hash()) ?>
      };
      
      $("#proceed").prop("disabled", true);
      console.log("Payroll Period",payroll);

      $.ajax({
          url: "<?= base_url('payroll/store'); ?>",
          method: "POST",
          contentType: "application/json",
          data: JSON.stringify(payroll),
          success: function(res) {
              refreshPayrollCsrfHash(res);

              // console.log("res",res);
              if (res.status === 'success') {
                  
                console.log("Proceed:success",res);
                $('#myModal').modal('hide');


                $('#payroll_id').val(res.payroll_id);
                if (payrollType === '3th month') {
                  window.location.href = "<?= base_url('payroll/summary/'); ?>" + res.payroll_id;
                } else {
                  generate_dtr(res.payroll_id);
                }
              
              } else {
                $('.payroll').html('');
                alert('Save failed. '+ res.msg);
              }
              $("#proceed").prop("disabled", false);
          },
          error: function(xhr) {
              refreshPayrollCsrfHash(xhr.responseJSON);
              const message = xhr.responseJSON?.msg || 'Payroll could not be created. Please try again.';
              alert(message);
              $('.payroll').empty();
              $("#proceed").prop("disabled", false);
          }
      });

      //save project details
      // $('#projForm').submit();
    });


    $(document).on('input', '.am-in, .am-out, .pm-in, .pm-out', function () {
      updateDtrRowAttention($(this).closest('tr'));
      re_compute($(this).closest('tr'));
    });

    function updateDtrRowAttention($row) {
      const hasPunch = function(value) {
        const time = String(value || '').trim();
        return time !== '' && time !== '00:00' && time !== '00:00:00';
      };
      const toMinutes = function(value) {
        const parts = String(value || '').trim().split(':');
        return Number(parts[0]) * 60 + Number(parts[1] || 0);
      };
      let hasMissingPunch = false;
      let hasInvalidOrder = false;
      [['.am-in', '.am-out'], ['.pm-in', '.pm-out']].forEach(function(pair) {
        const clockIn = $row.find(pair[0]).text();
        const clockOut = $row.find(pair[1]).text();
        const hasIn = hasPunch(clockIn);
        const hasOut = hasPunch(clockOut);
        if (!hasIn || !hasOut) hasMissingPunch = true;
        if (hasIn && hasOut && toMinutes(clockOut) <= toMinutes(clockIn)) hasInvalidOrder = true;
      });
      const $table = $('#timesheetTable');
      const gracePeriod = Number($table.data('grace-period')) || 0;
      const amLate = hasPunch($row.find('.am-in').text())
        && toMinutes($row.find('.am-in').text()) > toMinutes($table.data('am-start')) + gracePeriod;
      const pmLate = hasPunch($row.find('.pm-in').text())
        && toMinutes($row.find('.pm-in').text()) > toMinutes($table.data('pm-start')) + gracePeriod;
      $row.find('.am-in').toggleClass('dtr-late-cell', amLate)
        .attr('title', amLate ? 'AM arrival is beyond the grace period.' : '');
      $row.find('.pm-in').toggleClass('dtr-late-cell', pmLate)
        .attr('title', pmLate ? 'PM arrival is beyond the grace period.' : '');
      $row.toggleClass('table-warning', hasMissingPunch && !hasInvalidOrder)
        .toggleClass('table-danger', hasInvalidOrder)
        .toggleClass('dtr-missing-punch', hasMissingPunch && !hasInvalidOrder)
        .toggleClass('dtr-invalid-time', hasInvalidOrder)
        .attr('title', hasInvalidOrder
          ? 'Clock-out time is not after its clock-in time.'
          : (hasMissingPunch ? 'One or more clock-in or clock-out times are missing.' : ''));
    }
    

    $(document).on('focus', '.editable', function () {
        $('.editable').not(this).attr('contenteditable', false);
        $(this).closest('tr').find('.editable').attr('contenteditable', true);
    });

    $(document).on('blur', '.editable', function () {
        $('.editable').attr('contenteditable', true);
    });

    document.addEventListener("mousedown", function (e) {

      const cell = e.target.closest(".editable");
      if (!cell) return;

      // Allow ONLY left click
      if (e.button !== 0) {
        e.preventDefault();
        return;
      }

      // Make editable
      cell.setAttribute("contenteditable", "true");
      cell.focus();

    });

    function updateEmployeeTotals($row) {
      const $employeeHeader = $row.prevAll('tr.employee-group-header').first();
      const $totalRow = $employeeHeader.nextAll('tr.employee-totals').first();
      if (!$employeeHeader.length || !$totalRow.length) return;

      const totals = { worked: 0, late: 0, undertime: 0 };
      $employeeHeader.nextUntil('tr.employee-totals', 'tr.new-row').each(function() {
        const $employeeRow = $(this);
        totals.worked += Number.parseFloat($employeeRow.find('.hours-worked').text()) || 0;
        totals.late += Number.parseFloat($employeeRow.find('.hours-late').text()) || 0;
        totals.undertime += Number.parseFloat($employeeRow.find('.hours-undertime').text()) || 0;
      });
      const formatTotal = (value) => Number(value.toFixed(10)).toString();
      $totalRow.find('.hours-worked-total').text(formatTotal(totals.worked));
      $totalRow.find('.hours-late-total').text(formatTotal(totals.late));
      $totalRow.find('.hours-undertime-total').text(formatTotal(totals.undertime));
    }

    function re_compute($row){
      // let $row = $(this).closest('tr');

      console.log('Re-compute');
      let logs=[];
       $(".btnSave").prop("disabled", true);
      const computeVersion = (Number($row.data('compute-version')) || 0) + 1;
      $row.data('compute-version', computeVersion);

      logs.push({
        employee_no: $row.find('.employee-no').text(),
        date: $row.find('.wday').text().trim(),
        am_in: $row.find('.am-in').text(),
        am_out: $row.find('.am-out').text(),
        pm_in: $row.find('.pm-in').text(),
        pm_out: $row.find('.pm-out').text(),
      })
      console.log("Logs",logs);
      
      $.ajax({
          url: "<?= base_url('payroll/compute2'); ?>",
          method: "POST",
          contentType: "application/json",
          data: JSON.stringify(logs),
          success: function(res) {

              
              console.log("Compute2",res);
              if (res.status === 'success') {
                if ($row.data('compute-version') !== computeVersion) return;
                  
                // console.log("Payroll",res);
                // $row.find('.hours-worked').text(res.hours_worked);
                $row.find('.hours-worked').text((res.hours_worked<0)?0:res.hours_worked);
                $row.find('.hours-late').text(res.late_hours);
                $row.find('.hours-undertime').text(res.undertime_hours);
                updateEmployeeTotals($row);
              
              } else {
                
              }
              
              setTimeout(function () {
                    $(".btnSave").prop("disabled", false);
                }, 3000); //delay 4sec to finish row computation
                
             
          }
      });
    }


    function generate_dtr(payroll_id){

      // $('#page-loader').removeClass('d-none'); // show
      console.log('generate_dtr',payroll_id);
      $.ajax({
            url: "<?= base_url('payroll/generate'); ?>",
            type: "POST",
            // contentType: "application/json",
            data: {
                payroll_id: payroll_id
                
            },
            success: function(res) {
                refreshPayrollCsrfHash(res);

                // $('#page-loader').addClass('d-none');    // hide 
                console.log("generate_dtr successful",res);
                if (res.status === 'success') {
                    
                  // console.log("Payroll",res);
                  retreive_dtr();
                  // $(".payroll").html(res.period);                
                
                } else {
                  alert('Save failed. '+ res.msg);
                }
                
                
              
            }
      });
    }

    function retreive_dtr(){

      $('.payroll').html('<div id="page-loader" class="d-flex flex-column justify-content-center align-items-center d-none">'+
          '<div class="spinner-border text-dark mb-2" role="status"></div>'+
          '<span>Loading...</span>'+
          '</div>');
      
      $.ajax({
            url: "<?= base_url('payroll/retreive'); ?>",
            method: "POST",
            // contentType: "application/json",
            // data: JSON.stringify(payroll),
            success: function(res) {

                // $('#page-loader').addClass('d-none');    // hide 
                // console.log("res",res);
                if (res.status === 'success') {
                    
                  console.log("retreive_dtr",res);
                  
                  $(".payroll").html(res.period);
                  setNextSummaryEnabled();
                
                } else {
                  alert('Save failed. '+ res.msg); 
                  $(".payroll").html('');
                }
                
                
              
            }
      });
    }

  

    // $(window).on('load', function () {
    //   $('#page-loader').fadeOut();
    // });

    document.addEventListener('paste', function (e) {
      if (!e.target || !e.target.classList) return;
      if (!e.target.classList.contains('time-cell')) return;

      

      e.preventDefault();
    });

    document.addEventListener('input', function (e) {
      if (!e.target || !e.target.classList) return;
      if (!e.target.classList.contains('time-cell')) return;

      let value = e.target.innerText.trim();

      // Allow only digits and colon
      value = value.replace(/[^\d:]/g, '');

      // Auto insert colon
      if (value.length === 2 && !value.includes(':')) {
          value += ':';
      }

      // Limit length to HH:MM
      if (value.length > 5) {
          value = value.substring(0, 5);
      }

      e.target.innerText = value;
      placeCaretAtEnd(e.target);
    });

    // Validate on blur
    document.addEventListener('blur', function (e) {
        if (!e.target || !e.target.classList) return;
        if (!e.target.classList.contains('time-cell')) return;

        const timeRegex = /^([01]\d|2[0-3]):([0-5]\d)$/;

        if (!timeRegex.test(e.target.innerText.trim())) {
            // alert('Invalid time format. Use HH:MM');
            e.target.innerText = ''; // fallback value
        }
        updateDtrRowAttention($(e.target).closest('tr'));
    }, true);

    // Keep cursor at end
    function placeCaretAtEnd(el) {
        el.focus();
        const range = document.createRange();
        range.selectNodeContents(el);
        range.collapse(false);
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(range);
    }

    document.addEventListener('click', function (e) {
        
        // Safety check
        if (!e.target || !e.target.closest) return;

        // Match the dynamic button
        if (e.target.closest('.btnSave')) {
          let wday=null;
          let data=[];
          payrollId = $('#payroll_id').val(); 
          // let rows = [];

          console.log("btnSave clicked");
          
          $(".btnSave").prop("disabled", true);
            
          $('#timesheetTable tbody tr').each(function() 
          {
              const row = $(this);
              // console.log(row.find('.employee-name').text().trim());

              if (row.find('.wday').text().trim()) wday=row.find('.wday').text().trim();
              
              if (row.find('.employee-no').text().trim() !=''){
                data.push({
                  id: row.data('id'),   
                  payroll_id: payrollId,
                  date: wday,
                  emp_no: row.find('.employee-no').text().trim(),
                  am_in: row.find('.am-in').text().trim(),
                  am_out: row.find('.am-out').text().trim(),
                  pm_in: row.find('.pm-in').text().trim(),
                  pm_out: row.find('.pm-out').text().trim(),
                  hrs_worked: row.find('.hours-worked').text().trim(),
                  late: row.find('.hours-late').text().trim(),
                  undertime: row.find('.hours-undertime').text().trim(),
                });
              }           
              
          });

          console.log('Data', data);

          $.ajax({
              url: "<?= base_url('payroll/store/dtr') ?>",
              method: "POST",
              contentType: "application/json",
              data: JSON.stringify(data),
              success: function(res) {


                  // console.log("res",res);
                  if (res.status === 'success') {
                      
                      console.log('Result',res.data);
                      // window.location.href = "<?= base_url('rs/'); ?>";
                  

                    alert('Changes saved successfully.');
                    payrollDtrHasUnsavedChanges = false;
                    setNextSummaryEnabled(true);
                    retreive_dtr();
                  } else {
                      alert('Save failed. '+ res.msg);
                      setNextSummaryEnabled(false);
                  }

                  $(".btnSave").prop("disabled", false);
              },
              error: function(xhr) {
                  refreshPayrollCsrfHash(xhr.responseJSON);
                  alert('Save failed. ' + (xhr.responseJSON?.msg || 'DTR changes could not be saved. Please try again.'));
                  setNextSummaryEnabled(false);
                  $(".btnSave").prop("disabled", false);
              }
          });
          console.log('Data', data);
        }

    });

    

    $(document).on("click scroll", function () {
        $("#cellMenu").hide();
    });

    // $(document).on("contextmenu", "#timesheetTable td.editable", function(e) {
    //     e.preventDefault();

    //     selectedCell = $(this); // store clicked cell

    //     const menu = $("#cellMenu");

    //     let left = e.pageX + 4;  // beside cursor
    //     let top  = e.pageY + 4;

    //     const menuWidth  = menu.outerWidth();
    //     const menuHeight = menu.outerHeight();

    //     // Prevent overflow right
    //     if (left + menuWidth > $(window).width()) {
    //         left = e.pageX - menuWidth - 4;
    //     }

    //     // Prevent overflow bottom
    //     if (top + menuHeight > $(window).height() + $(window).scrollTop()) {
    //         top = e.pageY - menuHeight - 4;
    //     }

    //     menu.css({
    //         left: left + "px",
    //         top: top + "px"
    //     }).show();
    // });
    $(document).on("contextmenu", "#timesheetTable td.editable", function(e) {
        e.preventDefault();

        selectedCell = $(this); // store clicked cell

        const $row = selectedCell.closest("tr");
        let vtext = selectedCell.text();
        console.log(vtext);

        $("#cellMenu").hide();
        $("#autoFill").hide();

        const menu =(vtext == "" || vtext == "00:00:00")? $("#autoFill"):$("#cellMenu");
        
        let left = e.pageX + 4;  // beside cursor
        let top  = e.pageY + 4;

        const menuWidth  = menu.outerWidth();
        const menuHeight = menu.outerHeight();

        // Prevent overflow right
        if (left + menuWidth > $(window).width()) {
            left = e.pageX - menuWidth - 4;
        }

        // Prevent overflow bottom
        if (top + menuHeight > $(window).height() + $(window).scrollTop()) {
            top = e.pageY - menuHeight - 4;
        }

        menu.css({
            left: left + "px",
            top: top + "px"
        }).show();
    });

    // $(document).on("click", ".dropdown-item", function () {
    //   const action = $(this).data("action");

    //   const $row = selectedCell.closest("tr");
    //   let vtext = selectedCell.text();
    //   console.log(vtext);

    //   if (!selectedCell) return;

    //   if (action === "am-in") {            
    //     $row.find(".am-in").text(vtext);
    //   }

    //   if (action === "am-out") {
    //     $row.find(".am-out").text(vtext);
    //   }

    //   if (action === "pm-in") {
    //     $row.find(".pm-in").text(vtext);
    //   }

    //   if (action === "pm-out") {
    //     $row.find(".pm-out").text(vtext);
    //   }
    //   selectedCell.text('');

    //   $("#cellMenu").hide();
    // });
    $(document).on("click", ".dropdown-item", function () {
      const action = $(this).data("action");

      const $row = selectedCell.closest("tr");
      let vtext = selectedCell.text();
      console.log(vtext);

      if (vtext == ""){

      }

      if (!selectedCell) return;

      if (action === "am-in") {            
        $row.find(".am-in").text(vtext);
      }

      if (action === "am-out") {
        $row.find(".am-out").text(vtext);
      }

      if (action === "pm-in") {
        $row.find(".pm-in").text(vtext);
      }
 
      if (action === "pm-out") {
        $row.find(".pm-out").text(vtext);
      }
      selectedCell.text('');


      if (action === "auto-fill") {
        
        const classArray = selectedCell.attr("class").split(/\s+/);
        let punch = classArray.at(-1);
        console.log(punch); 


        //get the company's working hours
        if (punch==='am-in') $row.find('.'+punch).text('<?=session()->get('company')['in_am']?>');
        if (punch==='am-out') $row.find('.'+punch).text('<?=session()->get('company')['out_am']?>');
        if (punch==='pm-in') $row.find('.'+punch).text('<?=session()->get('company')['in_pm']?>');
        if (punch==='pm-out') $row.find('.'+punch).text('<?=session()->get('company')['out_pm']?>');


        updateDtrRowAttention($row);
        re_compute($row);
      }

      $("#cellMenu").hide(); $("#autoFill").hide();
    });


    document.getElementById('fab-bottom').addEventListener('click', function() {
      window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    });

});








// Hide menu on normal click
$(document).on("click", function () {
    $("#cellMenu").hide();
});











</script>
<?= $this->endSection() ?>

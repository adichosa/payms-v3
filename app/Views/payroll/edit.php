<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
.time-cell:empty::before {
    content: "HH:MM";
    color: #aaa;
}

.dtr-card {
    border-radius: .75rem;
    overflow: hidden;
}

#timesheetTable thead th {
    background: #f4f6f8;
    white-space: nowrap;
}

#timesheetTable .time-cell {
    min-width: 5.5rem;
    text-align: center;
    background-color: #fffdf3;
    cursor: text;
}

#timesheetTable .time-cell:focus {
    outline: 2px solid #86b7fe;
    outline-offset: -2px;
    background-color: #fff;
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
<input type="hidden" id="payroll_id" value="<?= $payroll_id?>">

<?=view('payroll/tab', [
    'result' => $result,
    'is_edit' => true,
    'grace_period' => $grace_period ?? 0,
    'working_hours' => $working_hours ?? [],
]);?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>

  <?= $this->section('scripts') ?>
<script>

  
$(document).ready(function() 
{ 
    let allowClose = false;
    let payrollId = $('#payroll_id').val(); 
    let selectedCell = null;
    let dtrHasUnsavedChanges = false;
    let payrollCsrfHash = <?= json_encode(csrf_hash()) ?>;
    const refreshPayrollCsrfHash = function(response) {
      if (response && response.csrf_hash) payrollCsrfHash = response.csrf_hash;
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

    function setDtrDirtyState(isDirty) {
      dtrHasUnsavedChanges = isDirty;
      $('.btnSave').prop('disabled', !isDirty);
      const $next = $('.next-summary');
      $next.toggleClass('disabled', isDirty)
        .attr('aria-disabled', isDirty ? 'true' : 'false')
        .attr('tabindex', isDirty ? '-1' : '0');
    }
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
      const formatMinutes = function(value) {
        return Number(value.toFixed(10)).toString();
      };
      $totalRow.find('.hours-worked-total').text(formatMinutes(totals.worked));
      $totalRow.find('.hours-late-total').text(formatMinutes(totals.late));
      $totalRow.find('.hours-undertime-total').text(formatMinutes(totals.undertime));
    }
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
    $(document).on('click', '.next-summary[aria-disabled="true"]', function(event) {
      event.preventDefault();
    });
    $(document).on('click', '#fetch-new-dtr-logs', function() {
      if (dtrHasUnsavedChanges) {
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
        data: { payroll_id: payrollId },
        success: function(response) {
          refreshPayrollCsrfHash(response);
          if (response.status !== 'success') {
            alert(response.msg || 'New DTR logs could not be fetched.');
            return;
          }
          const messages = [];
          if (response.inserted_rows > 0) messages.push(response.inserted_rows + ' new DTR row(s) added.');
          if (response.updated_rows > 0) messages.push(response.updated_rows + ' blank DTR row(s) filled from source logs.');
          alert(messages.length ? messages.join('\n') : 'No new DTR logs were found.');
          window.location.reload();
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
    $(document).on('click', '.delete-dtr-row', function() {
      if (dtrHasUnsavedChanges) {
        alert('Save your DTR changes before marking a row absent.');
        return;
      }
      const $button = $(this);
      const rowId = Number($button.data('row-id'));
      if (!rowId || $button.prop('disabled')) return;
      const $row = $button.closest('tr');
      const date = $row.find('.wday').text().trim();
      if (!window.confirm('Delete the DTR row for ' + date + ' and mark this employee absent for the day?')) return;

      $button.prop('disabled', true);
      $.ajax({
        url: "<?= base_url('payroll/dtr/mark-absent') ?>",
        method: 'POST',
        data: { payroll_id: payrollId, row_id: rowId },
        success: function(response) {
          refreshPayrollCsrfHash(response);
          if (response.status !== 'success') {
            alert(response.msg || 'The DTR row could not be marked absent.');
            return;
          }
          window.location.reload();
        },
        error: function(xhr) {
          refreshPayrollCsrfHash(xhr.responseJSON);
          alert(xhr.responseJSON?.msg || 'The DTR row could not be marked absent. Please try again.');
        },
        complete: function() {
          $button.prop('disabled', false);
        }
      });
    });
    $(document).on('input', '#timesheetTable .time-cell', function() {
      setDtrDirtyState(true);
      updateDtrRowAttention($(this).closest('tr'));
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
 
    
    $('#myModal').on('hide.bs.modal', function (e) {
      if (allowClose) {
            allowClose = false; // reset
            window.location.href = "<?= base_url('payroll/'); ?>";
        }

      if (!$("#payroll_type").val() || !$("#from").val() || !$("#to").val()) {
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
      
      if ($("#payroll_type").val()=='' || $("#from").val()=='' || $("#to").val()==''){
        $('.payroll').html('');
        return;
      }
      // console.log('123');



      var payroll = [];      
      payroll.push({ name: "payroll_type", value: $("#payroll_type").val()});
      payroll.push({ name: "date_created", value: "<?=date('Y-m-d m:i:s')?>"});
      payroll.push({ name: "from", value: $("#from").val()});
      payroll.push({ name: "to", value: $("#to").val()});            
      
      $("#proceed").prop("disabled", true);
      console.log("Payroll Period",payroll);

      $.ajax({
          url: "<?= base_url('payroll/store'); ?>",
          method: "POST",
          contentType: "application/json",
          data: JSON.stringify(payroll),
          success: function(res) {


              // console.log("res",res);
              if (res.status === 'success') {
                  
                console.log("Proceed:success",res);
                $('#myModal').modal('hide');


                $('#payroll_id').val(res.payroll_id);
                generate_dtr(res.payroll_id);
              
              } else {
                $('.payroll').html('');
                alert('Save failed. '+ res.msg);
              }
              $("#proceed").prop("disabled", false);
          }
      });

      //save project details
      // $('#projForm').submit();
    });


    $(document).on('input', '.am-in, .am-out, .pm-in, .pm-out', function () {
      re_compute($(this).closest('tr'));
    });
    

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

    function re_compute($row){
      // let $row = $(this).closest('tr');

      console.log('Re-compute');
      let logs=[];
       setDtrDirtyState(true);
      updateDtrRowAttention($row);

      logs.push({
        employee_no: $row.find('.employee-no').text(),
        date: $row.find('.wday').text().trim(),
        am_in: $row.find('.am-in').text(),
        am_out: $row.find('.am-out').text(),
        pm_in: $row.find('.pm-in').text(),
        pm_out: $row.find('.pm-out').text(),
      })
      console.log("Logs",logs);
      const computeVersion = (Number($row.data('compute-version')) || 0) + 1;
      $row.data('compute-version', computeVersion);
      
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
                }, 4000); //delay 4sec to finish row computation
                
             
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

        const timeRegex = /^([01]\d|2[0-3]):([0-5]\d)(?::[0-5]\d)?$/;

        if (!timeRegex.test(e.target.innerText.trim())) {
            // alert('Invalid time format. Use HH:MM');
            e.target.innerText = ''; // fallback value
            setDtrDirtyState(true);
            updateDtrRowAttention($(e.target).closest('tr'));
        }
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
                  refreshPayrollCsrfHash(res);


                  // console.log("res",res);
                  if (res.status === 'success') {
                      
                      console.log('Result',res.data);
                      // window.location.href = "<?= base_url('rs/'); ?>";
                  

                    alert('Changes saved successfully.');
                    setDtrDirtyState(false);
                    window.location.reload();
                  } else {
                      alert('Save failed. '+ res.msg);
                      setDtrDirtyState(true);
                  }

              },
              error: function(xhr) {
                  refreshPayrollCsrfHash(xhr.responseJSON);
                  alert('Save failed. ' + (xhr.responseJSON?.msg || 'DTR changes could not be saved. Please try again.'));
                  setDtrDirtyState(true);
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

      if (!selectedCell) return;
      setDtrDirtyState(true);

      const $row = selectedCell.closest("tr");
      let vtext = selectedCell.text();
      console.log(vtext);

      if (vtext == ""){

      }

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
      updateDtrRowAttention($row);


      if (action === "auto-fill") {
        
        const classArray = selectedCell.attr("class").split(/\s+/);
        let punch = classArray.at(-1);
        console.log(punch); 


        //get the company's working hours
        if (punch==='am-in') $row.find('.'+punch).text('<?=session()->get('company')['in_am']?>');
        if (punch==='am-out') $row.find('.'+punch).text('<?=session()->get('company')['out_am']?>');
        if (punch==='pm-in') $row.find('.'+punch).text('<?=session()->get('company')['in_pm']?>');
        if (punch==='pm-out') $row.find('.'+punch).text('<?=session()->get('company')['out_pm']?>');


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
</script>
<?= $this->endSection() ?>

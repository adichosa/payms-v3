<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
  .dashboard-heading, .dashboard-chart-card, .dashboard-kpi {
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: .75rem;
    box-shadow: 0 .12rem .5rem rgba(31, 45, 61, .045);
  }
  .dashboard-heading { padding: 1.25rem 1.5rem; margin-bottom: 1rem; }
  .dashboard-heading h1 { margin: 0; font-size: 1.3rem; font-weight: 650; }
  .dashboard-heading p { margin: .25rem 0 0; color: #6c757d; }
  .dashboard-kpi { height: 100%; padding: 1rem 1.15rem; }
  .dashboard-kpi-label { color: #687584; font-size: .85rem; font-weight: 600; }
  .dashboard-kpi-value { margin-top: .25rem; color: #263544; font-size: 1.65rem; font-weight: 700; }
  .dashboard-chart-card { height: 100%; overflow: hidden; }
  .dashboard-chart-header { padding: 1rem 1.15rem 0; }
  .dashboard-chart-header h2 { margin: 0; font-size: 1rem; font-weight: 650; }
  .dashboard-chart-header p { margin: .25rem 0 0; color: #758190; font-size: .83rem; }
  .dashboard-chart { min-height: 285px; padding: .25rem .5rem .5rem; }
  .dashboard-section-title { margin: 1.5rem 0 .85rem; font-size: 1rem; font-weight: 650; color: #344252; }
  .dashboard-notifications { margin-top: 1.5rem; }
  .dashboard-notifications .small-box { height: calc(100% - .75rem); border-radius: .65rem; overflow: hidden; }
  @media (max-width: 575.98px) {
    .dashboard-heading { padding: 1rem; }
    .dashboard-chart { min-height: 250px; }
  }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
  $analytics = $analytics ?? [];
  $latestPayrollIndex = count($analytics['payroll_labels'] ?? []) - 1;
  $latestPayrollLabel = $latestPayrollIndex >= 0 ? $analytics['payroll_labels'][$latestPayrollIndex] : 'No payroll periods';
  $latestPayrollNet = $latestPayrollIndex >= 0 ? (float) ($analytics['payroll_net'][$latestPayrollIndex] ?? 0) : 0;
?>
<div class="dashboard-heading">
  <h1>Dashboard</h1>
  <p>Payroll, attendance, and workforce analytics.</p>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-xl-3"><div class="dashboard-kpi"><div class="dashboard-kpi-label">Employees</div><div class="dashboard-kpi-value"><?= number_format((int) ($analytics['employee_count'] ?? 0)) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dashboard-kpi"><div class="dashboard-kpi-label">Payrolls to review</div><div class="dashboard-kpi-value"><?= number_format((int) ($analytics['open_payrolls'] ?? 0)) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dashboard-kpi"><div class="dashboard-kpi-label">Pending leave requests</div><div class="dashboard-kpi-value"><?= number_format((int) ($analytics['pending_leaves'] ?? 0)) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dashboard-kpi"><div class="dashboard-kpi-label">Latest payroll net <span class="fw-normal">(<?= esc($latestPayrollLabel) ?>)</span></div><div class="dashboard-kpi-value">₱<?= number_format($latestPayrollNet, 2) ?></div></div></div>
</div>

<h2 class="dashboard-section-title">Payroll and attendance trends</h2>
<div class="row g-3">
  <div class="col-12 col-xl-6">
    <section class="dashboard-chart-card">
      <div class="dashboard-chart-header"><h2>Net payroll by period</h2><p>Six most recent payroll periods</p></div>
      <div id="payrollNetChart" class="dashboard-chart" role="img" aria-label="Net payroll by pay period chart"></div>
    </section>
  </div>
  <div class="col-12 col-xl-6">
    <section class="dashboard-chart-card">
      <div class="dashboard-chart-header"><h2>Attendance hours and lateness</h2><p>Hours worked and recorded late minutes by payroll period</p></div>
      <div id="attendanceChart" class="dashboard-chart" role="img" aria-label="Attendance hours and lateness chart"></div>
    </section>
  </div>
</div>

<h2 class="dashboard-section-title">Workforce and payroll status</h2>
<div class="row g-3">
  <div class="col-12 col-lg-4">
    <section class="dashboard-chart-card">
      <div class="dashboard-chart-header"><h2>Employees by status</h2><p>Current employment status</p></div>
      <div id="employmentStatusChart" class="dashboard-chart" role="img" aria-label="Employees by employment status chart"></div>
    </section>
  </div>
  <div class="col-12 col-lg-4">
    <section class="dashboard-chart-card">
      <div class="dashboard-chart-header"><h2>Payroll status</h2><p>All payroll periods</p></div>
      <div id="payrollStatusChart" class="dashboard-chart" role="img" aria-label="Payroll status chart"></div>
    </section>
  </div>
  <div class="col-12 col-lg-4">
    <section class="dashboard-chart-card">
      <div class="dashboard-chart-header"><h2>Leave requests</h2><p>Requests by current status</p></div>
      <div id="leaveStatusChart" class="dashboard-chart" role="img" aria-label="Leave request status chart"></div>
    </section>
  </div>
</div>

<h2 class="dashboard-section-title">Statutory contributions</h2>
<div class="row g-3 mb-3">
  <div class="col-12">
    <section class="dashboard-chart-card">
      <div class="dashboard-chart-header"><h2>Employer and employee contributions</h2><p>Combined SSS, PhilHealth, and Pag-IBIG amounts by payroll period</p></div>
      <div id="contributionsChart" class="dashboard-chart" role="img" aria-label="Statutory contribution totals by payroll period chart"></div>
    </section>
  </div>
</div>

<h2 class="dashboard-section-title dashboard-notifications">Quick access</h2>
<div class="row g-3">
  <div class="col-6 col-xl-3">
    <div class="small-box text-bg-primary">
      <div class="inner"><h3><?= session()->get('n_employees') ?></h3><p>Employees</p></div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4z"/><path d="M4 20a6 6 0 0 1 12 0v1H4z"/><path d="M17.5 11a3 3 0 1 0-2.5-5 3.5 3.5 0 0 1 0 5z"/><path d="M18 20v-1a5 5 0 0 0-2-4 4.5 4.5 0 0 1 6 4v1z"/></svg>
      <a href="employees/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="small-box text-bg-success"><div class="inner"><h3 class="n_fs"><?= session()->get('n_fs') ?></h3><p>Field Assignments</p></div>
      <svg class="small-box-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M7 8h10M7 12h10M7 16h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M5.5 8l1 1 2-2" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>
      <a href="<?= base_url('fs/') ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="small-box text-bg-warning"><div class="inner"><h3 class="n_ot"><?= session()->get('n_ot') ?></h3><p>Overtime</p></div>
      <svg class="small-box-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><line x1="12" y1="12" x2="12" y2="7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="12" y1="12" x2="16" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      <a href="<?= base_url('ot/') ?>" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="small-box text-bg-danger"><div class="inner"><h3 class="n_leaves"><?= session()->get('n_leaves') ?></h3><p>Leaves</p></div>
      <svg class="small-box-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 9h18M7 2v4M17 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <a href="<?= base_url('leaves/') ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  if (window.paymsDashboardChartsLoaded) return;
  window.paymsDashboardChartsLoaded = true;
  const data = <?= json_encode($analytics, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  const money = value => new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 0 }).format(value || 0);
  const chartBase = { chart: { toolbar: { show: false }, fontFamily: 'inherit', animations: { enabled: false } }, noData: { text: 'No data available yet' }, dataLabels: { enabled: false }, legend: { position: 'bottom' }, colors: ['#2878c7', '#2e9c72', '#f0a52b', '#8c69c6', '#e05d6f', '#48a9b5'] };

  function renderDonut(selector, rows) {
    const target = document.querySelector(selector);
    if (!target) return;
    const labels = (rows || []).map(row => row.label || 'Not set');
    const values = (rows || []).map(row => Number(row.total) || 0);
    new ApexCharts(target, { ...chartBase, chart: { ...chartBase.chart, type: 'donut', height: 285 }, labels, series: values, plotOptions: { pie: { donut: { size: '58%' } } }, tooltip: { y: { formatter: value => Number(value).toLocaleString() } } }).render();
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;
    const labels = data.payroll_labels || [];
    new ApexCharts(document.querySelector('#payrollNetChart'), {
      ...chartBase,
      chart: { ...chartBase.chart, type: 'area', height: 285 },
      series: [{ name: 'Net payroll', data: data.payroll_net || [] }],
      xaxis: { categories: labels, labels: { rotate: -20, trim: true } },
      yaxis: { labels: { formatter: money } },
      stroke: { curve: 'smooth', width: 3 },
      fill: { type: 'gradient', gradient: { opacityFrom: .28, opacityTo: .03 } },
      tooltip: { y: { formatter: money } }
    }).render();

    new ApexCharts(document.querySelector('#attendanceChart'), {
      ...chartBase,
      chart: { ...chartBase.chart, type: 'line', height: 285 },
      series: [
        { name: 'Hours worked', type: 'column', data: data.attendance_hours || [] },
        { name: 'Late minutes', type: 'line', data: data.attendance_late || [] }
      ],
      xaxis: { categories: labels, labels: { rotate: -20, trim: true } },
      yaxis: [{ title: { text: 'Hours worked' } }, { opposite: true, title: { text: 'Late minutes' } }],
      stroke: { width: [0, 3], curve: 'smooth' },
      plotOptions: { bar: { columnWidth: '48%', borderRadius: 3 } },
      tooltip: { shared: true }
    }).render();

    renderDonut('#employmentStatusChart', data.employment_status);
    renderDonut('#payrollStatusChart', data.payroll_status);
    renderDonut('#leaveStatusChart', data.leave_status);

    new ApexCharts(document.querySelector('#contributionsChart'), {
      ...chartBase,
      chart: { ...chartBase.chart, type: 'bar', height: 320, stacked: true },
      series: [
        { name: 'SSS', data: data.sss || [] },
        { name: 'PhilHealth', data: data.philhealth || [] },
        { name: 'Pag-IBIG', data: data.pagibig || [] }
      ],
      xaxis: { categories: labels, labels: { rotate: -20, trim: true } },
      yaxis: { labels: { formatter: money } },
      plotOptions: { bar: { columnWidth: '50%', borderRadius: 3 } },
      tooltip: { y: { formatter: money } }
    }).render();
  });
})();
</script>
<?= $this->endSection() ?>

<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
    .staff-dashboard-heading {
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.25rem;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: .75rem;
        box-shadow: 0 .12rem .5rem rgba(31, 45, 61, .045);
    }
    .staff-dashboard-heading h1 { margin: 0; color: #263544; font-size: 1.3rem; font-weight: 650; }
    .staff-dashboard-heading p { margin: .35rem 0 0; color: #6c757d; }
    .staff-dashboard-card {
        position: relative;
        display: flex;
        min-height: 190px;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.25rem;
        color: inherit;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: .75rem;
        box-shadow: 0 .12rem .5rem rgba(31, 45, 61, .045);
        text-decoration: none;
        transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }
    .staff-dashboard-card:hover, .staff-dashboard-card:focus-visible {
        color: inherit;
        border-color: #bdd4ed;
        box-shadow: 0 .45rem 1.1rem rgba(31, 45, 61, .1);
        transform: translateY(-2px);
    }
    .staff-dashboard-card:focus-visible { outline: 3px solid rgba(13, 110, 253, .25); outline-offset: 2px; }
    .staff-dashboard-icon {
        display: inline-flex;
        width: 3rem;
        height: 3rem;
        align-items: center;
        justify-content: center;
        color: #1769aa;
        background: #eaf4fd;
        border-radius: .75rem;
        font-size: 1.35rem;
    }
    .staff-dashboard-card.overtime .staff-dashboard-icon { color: #9b6800; background: #fff5dc; }
    .staff-dashboard-card.leaves .staff-dashboard-icon { color: #a33c52; background: #fff0f2; }
    .staff-dashboard-card h2 { margin: 1.1rem 0 .3rem; color: #293746; font-size: 1.05rem; font-weight: 650; }
    .staff-dashboard-card p { margin: 0; color: #6c757d; font-size: .9rem; }
    .staff-dashboard-open { display: flex; align-items: center; justify-content: space-between; margin-top: 1rem; color: #1769aa; font-size: .88rem; font-weight: 600; }
    @media (max-width: 575.98px) { .staff-dashboard-heading { padding: 1rem; } .staff-dashboard-card { min-height: 170px; padding: 1rem; } }
    @media (prefers-reduced-motion: reduce) { .staff-dashboard-card { transition: none; } .staff-dashboard-card:hover { transform: none; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="staff-dashboard-heading">
    <h1>Welcome</h1>
    <p>Open a section below to view your work and requests.</p>
</div>

<div class="row g-3">
    <div class="col-12 col-md-6 col-xl-4">
        <a href="<?= base_url('fs/') ?>" class="staff-dashboard-card">
            <div>
                <span class="staff-dashboard-icon" aria-hidden="true"><i class="bi bi-clipboard-check"></i></span>
                <h2>Field Assignments</h2>
                <p>View field assignment records.</p>
            </div>
            <span class="staff-dashboard-open">Open section <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <a href="<?= base_url('ot/') ?>" class="staff-dashboard-card overtime">
            <div>
                <span class="staff-dashboard-icon" aria-hidden="true"><i class="bi bi-clock-history"></i></span>
                <h2>Overtime</h2>
                <p>View overtime records.</p>
            </div>
            <span class="staff-dashboard-open">Open section <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <a href="<?= base_url('leaves/') ?>" class="staff-dashboard-card leaves">
            <div>
                <span class="staff-dashboard-icon" aria-hidden="true"><i class="bi bi-calendar2-check"></i></span>
                <h2>Leaves</h2>
                <p>View leave requests and records.</p>
            </div>
            <span class="staff-dashboard-open">Open section <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->endSection() ?>

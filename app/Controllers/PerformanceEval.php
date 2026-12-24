<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\PerformanceReviewItemModel;
use App\Models\PerformanceReviewModel;
use App\Models\EmployeeRankingItemModel;
use App\Models\EmployeeRankingPeriodModel;
use App\Models\CompanyModel;
use Config\Database;
use DateTime;

class PerformanceEval extends BaseController
{
    private const CRITERIA = [
        ['code' => 'job_knowledge', 'label' => 'Job Knowledge'],
        ['code' => 'quality', 'label' => 'Quality of Work'],
        ['code' => 'productivity', 'label' => 'Productivity'],
        ['code' => 'attendance', 'label' => 'Attendance and Punctuality'],
        ['code' => 'teamwork', 'label' => 'Teamwork'],
        ['code' => 'communication', 'label' => 'Communication'],
        ['code' => 'safety', 'label' => 'Safety and Compliance'],
        ['code' => 'lates', 'label' => 'Lates', 'automatic' => true],
        ['code' => 'absences', 'label' => 'Absences', 'automatic' => true],
        ['code' => 'trainings', 'label' => 'Trainings', 'automatic' => true],
    ];

    private const DEFAULT_THRESHOLDS = [
        'lates' => [2 => 10, 3 => 5, 4 => 2, 5 => 0],
        'absences' => [2 => 10, 3 => 5, 4 => 2, 5 => 0],
        'trainings' => [2 => 0.5, 3 => 1, 4 => 2, 5 => 3],
    ];

    protected $helpers = ['form', 'url'];
    private PerformanceReviewModel $reviews;
    private PerformanceReviewItemModel $items;
    private EmployeeModel $employees;

    public function __construct()
    {
        $this->reviews = new PerformanceReviewModel();
        $this->items = new PerformanceReviewItemModel();
        $this->employees = new EmployeeModel();
    }

    public function index()
    {
        $companyId = (int) session()->get('company_id');
        $isAdmin = $this->isAdmin();
        $model = new PerformanceReviewModel();
        $builder = $model
            ->select('performance_reviews.*, employees.employee_no, employees.first_name, employees.last_name, users.fullname AS reviewer_name')
            ->join('employees', 'employees.id = performance_reviews.employee_id')
            ->join('users', 'users.id = performance_reviews.reviewer_user_id', 'LEFT')
            ->orderBy('performance_reviews.created_at', 'DESC');

        if (! isSuperAdmin()) {
            $builder->where('performance_reviews.company_id', $companyId);
        }
        if (! $isAdmin) {
            $builder->groupStart()
                ->where('performance_reviews.reviewer_user_id', (int) session()->get('user_id'));
            if ((int) session()->get('employee_id') > 0) {
                $builder->orGroupStart()
                    ->where('performance_reviews.employee_id', (int) session()->get('employee_id'))
                    ->where('performance_reviews.status !=', 'Draft')
                    ->groupEnd();
            }
            $builder->groupEnd();
        }

        $data = [
            'title' => 'Performance Evaluations',
            'page_name' => 'Performance Eval',
            'reviews' => $builder->paginate(15),
            'pager' => $model->pager,
            'can_delete_reviews' => $this->isAdmin() && hasPageAccess('Performance Eval', 'write'),
        ];
        return view('performance_eval/index', $data);
    }

    public function thresholds()
    {
        if (! hasPageAccess('Performance Eval', 'write')) {
            return $this->forbidden();
        }
        $companyId = $this->thresholdCompanyId();
        if ($companyId < 1 && ! isSuperAdmin()) {
            return redirect()->to(base_url('performance_eval'))->with('error', 'Choose a company to edit its thresholds.');
        }
        return view('performance_eval/thresholds', [
            'title' => 'Performance Evaluation Thresholds',
            'page_name' => 'Performance Eval',
            'company_id' => $companyId,
            'companies' => isSuperAdmin() ? (new CompanyModel())->orderBy('company_name', 'ASC')->findAll() : [],
            'thresholds' => $this->getThresholds($companyId),
            'threshold_units' => [
                'lates' => 'Late workdays as a percentage of DTR workdays',
                'absences' => 'Absent DTR workdays as a percentage of DTR workdays',
                'trainings' => 'Completed trainings, annualized to a 12-month period',
            ],
        ]);
    }

    public function saveThresholds()
    {
        if (! hasPageAccess('Performance Eval', 'write')) {
            return $this->forbidden();
        }
        $companyId = $this->thresholdCompanyId((int) $this->request->getPost('company_id'));
        if ($companyId < 1) {
            return $this->forbidden();
        }
        $input = $this->request->getPost('thresholds');
        $validated = [];
        foreach (['lates', 'absences', 'trainings'] as $criterion) {
            foreach ([2, 3, 4, 5] as $rating) {
                $raw = is_array($input) ? ($input[$criterion][$rating] ?? null) : null;
                $maximum = $criterion === 'trainings' ? 100000 : 100;
                if (! is_numeric($raw) || ! is_finite((float) $raw) || (float) $raw < 0 || (float) $raw > $maximum) {
                    return redirect()->back()->withInput()->with('error', 'Enter a valid non-negative threshold for every rating band.');
                }
                $validated[$criterion][$rating] = round((float) $raw, 2);
            }
            $values = $validated[$criterion];
            $ordered = $criterion === 'trainings'
                ? ($values[2] <= $values[3] && $values[3] <= $values[4] && $values[4] <= $values[5])
                : ($values[5] <= $values[4] && $values[4] <= $values[3] && $values[3] <= $values[2]);
            if (! $ordered) {
                return redirect()->back()->withInput()->with('error', 'Thresholds must increase in the direction shown for each criterion.');
            }
        }

        $db = Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        $db->table('performance_eval_thresholds')->where('company_id', $companyId)
            ->whereIn('criterion_code', ['lates', 'absences', 'trainings'])->delete();
        $rows = [];
        foreach ($validated as $criterion => $ratings) {
            foreach ($ratings as $rating => $threshold) {
                $rows[] = [
                    'company_id' => $companyId,
                    'criterion_code' => $criterion,
                    'rating' => $rating,
                    'threshold_value' => $threshold,
                    'updated_by' => (int) session()->get('user_id'),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if ($db->table('performance_eval_thresholds')->insertBatch($rows) === false || $db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Could not save the performance evaluation thresholds.');
        }
        $db->transCommit();
        return redirect()->to(base_url('performance_eval/thresholds' . (isSuperAdmin() ? '?company_id=' . $companyId : '')))
            ->with('success', 'Company performance evaluation thresholds saved.');
    }

    public function metricsPreview()
    {
        if (! hasPageAccess('Performance Eval', 'write')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not authorized.']);
        }
        try {
            $employeeId = (int) $this->request->getGet('employee_id');
            $employee = $this->eligibleEmployee($employeeId);
            $periodStart = $this->validDate($this->request->getGet('period_start'), 'Review period start');
            $periodEnd = $this->validDate($this->request->getGet('period_end'), 'Review period end');
            if (! $employee || $periodEnd < $periodStart) {
                return $this->response->setStatusCode(400)->setJSON(['error' => 'Choose an eligible employee and valid review period.']);
            }
            $metrics = $this->automaticCriterionData($employee, $periodStart, $periodEnd);
            $thresholds = $this->getThresholds((int) $employee['company_id']);
            foreach ($metrics as $code => &$metric) {
                $metric['rating'] = $metric['value'] === null
                    ? 3
                    : $this->ratingForMetric($code, (float) $metric['value'], $thresholds[$code]);
            }
            unset($metric);
            return $this->response->setJSON(['metrics' => $metrics]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function rankings()
    {
        if (! hasPageAccess('Performance Eval', 'read')) {
            return $this->forbidden();
        }
        $builder = (new EmployeeRankingPeriodModel())
            ->select('employee_ranking_periods.*, companies.company_name')
            ->join('companies', 'companies.id = employee_ranking_periods.company_id', 'LEFT')
            ->orderBy('employee_ranking_periods.period_start', 'DESC')
            ->orderBy('employee_ranking_periods.id', 'DESC');
        if (! isSuperAdmin()) {
            $builder->where('employee_ranking_periods.company_id', (int) session()->get('company_id'));
        }
        $companies = isSuperAdmin() ? (new CompanyModel())->orderBy('company_name')->findAll() : [];
        return view('performance_eval/rankings', [
            'title' => 'Employee Rankings',
            'page_name' => 'Performance Eval',
            'periods' => $builder->findAll(),
            'companies' => $companies,
            'can_create' => $this->canCreateRanking(),
        ]);
    }

    public function ranking($id)
    {
        if (! hasPageAccess('Performance Eval', 'read')) {
            return $this->forbidden();
        }
        $period = (new EmployeeRankingPeriodModel())->find((int) $id);
        if (! $period || (! isSuperAdmin() && (int) $period['company_id'] !== (int) session()->get('company_id'))) {
            return $this->notFound();
        }
        $items = (new EmployeeRankingItemModel())
            ->select('employee_ranking_items.*, employees.employee_no, employees.first_name, employees.last_name')
            ->join('employees', 'employees.id = employee_ranking_items.employee_id')
            ->where('employee_ranking_items.ranking_period_id', (int) $id)
            ->orderBy('employee_ranking_items.rank_position IS NULL', 'ASC', false)
            ->orderBy('employee_ranking_items.rank_position', 'ASC')
            ->orderBy('employees.last_name', 'ASC')
            ->orderBy('employees.first_name', 'ASC')
            ->findAll();
        return view('performance_eval/ranking', [
            'title' => 'Employee Ranking',
            'page_name' => 'Performance Eval',
            'period' => $period,
            'items' => $items,
        ]);
    }

    public function deleteRanking($id)
    {
        if (! $this->canCreateRanking()) {
            return $this->forbidden();
        }
        $periodModel = new EmployeeRankingPeriodModel();
        $period = $periodModel->find((int) $id);
        if (! $period || (! isSuperAdmin() && (int) $period['company_id'] !== (int) session()->get('company_id'))) {
            return $this->notFound();
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            (new EmployeeRankingItemModel())->where('ranking_period_id', (int) $id)->delete();
            if ($db->tableExists('employee_ranking_review_links')) {
                $db->table('employee_ranking_review_links')->where('ranking_period_id', (int) $id)->delete();
            }
            if ($periodModel->delete((int) $id) === false || $db->transStatus() === false) {
                throw new \RuntimeException('The ranking snapshot could not be deleted.');
            }
            $db->transCommit();
            return redirect()->to(base_url('performance_eval/rankings'))->with('success', 'Ranking snapshot deleted. Performance evaluations were kept.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Ranking snapshot deletion failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'The ranking snapshot could not be deleted.');
        }
    }

    public function createRanking()
    {
        if (! $this->canCreateRanking()) {
            return $this->forbidden();
        }
        $companyId = isSuperAdmin()
            ? (int) $this->request->getPost('company_id')
            : (int) session()->get('company_id');
        $company = (new CompanyModel())->find($companyId);
        $title = trim((string) $this->request->getPost('title'));
        try {
            $start = $this->validDate($this->request->getPost('period_start'), 'Ranking period start');
            $end = $this->validDate($this->request->getPost('period_end'), 'Ranking period end');
            if (! $company || $title === '' || mb_strlen($title) > 120 || $end < $start) {
                throw new \InvalidArgumentException('Enter a valid title, company, and date range for the ranking period.');
            }

            $employees = $this->employees->select('id')
                ->where('company_id', $companyId)
                ->orderBy('id', 'ASC')
                ->findAll();
            if ($employees === []) {
                throw new \InvalidArgumentException('There are no employees to rank for this company.');
            }
            $reviewRows = (new PerformanceReviewModel())
                ->select('id, employee_id, overall_score')
                ->where('company_id', $companyId)
                ->where('status', 'Closed')
                ->where('overall_score !=', null)
                ->where('period_start >=', $start)
                ->where('period_end <=', $end)
                ->findAll();
            $scores = [];
            foreach ($reviewRows as $reviewRow) {
                $employeeId = (int) $reviewRow['employee_id'];
                $scores[$employeeId]['score_total'] = ($scores[$employeeId]['score_total'] ?? 0) + (float) $reviewRow['overall_score'];
                $scores[$employeeId]['review_count'] = ($scores[$employeeId]['review_count'] ?? 0) + 1;
                $scores[$employeeId]['review_ids'][] = (int) $reviewRow['id'];
            }
            foreach ($scores as &$scoreData) {
                $scoreData['score'] = round($scoreData['score_total'] / $scoreData['review_count'] * 20, 2);
                unset($scoreData['score_total']);
            }
            unset($scoreData);
            $rankedScores = [];
            foreach ($scores as $employeeId => $scoreData) {
                $rankedScores[] = ['employee_id' => $employeeId, ...$scoreData];
            }
            usort($rankedScores, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);
            $rankByEmployee = [];
            $previousScore = null;
            $rank = 0;
            foreach ($rankedScores as $position => $rankedScore) {
                if ($previousScore === null || $rankedScore['score'] < $previousScore) {
                    $rank = $position + 1;
                    $previousScore = $rankedScore['score'];
                }
                $rankByEmployee[$rankedScore['employee_id']] = $rank;
            }

            $db = Database::connect();
            $db->transBegin();
            $periodModel = new EmployeeRankingPeriodModel();
            if ($periodModel->insert([
                'company_id' => $companyId,
                'title' => $title,
                'period_start' => $start,
                'period_end' => $end,
                'created_by' => (int) session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s'),
            ]) === false) {
                throw new \RuntimeException('The ranking period could not be saved.');
            }
            $periodId = (int) $periodModel->getInsertID();
            $rankingItems = [];
            foreach ($employees as $employee) {
                $employeeId = (int) $employee['id'];
                $rankingItems[] = [
                    'ranking_period_id' => $periodId,
                    'employee_id' => $employeeId,
                    'score' => $scores[$employeeId]['score'] ?? null,
                    'rank_position' => $rankByEmployee[$employeeId] ?? null,
                    'review_count' => $scores[$employeeId]['review_count'] ?? 0,
                ];
            }
            if ((new EmployeeRankingItemModel())->insertBatch($rankingItems) === false || $db->transStatus() === false) {
                throw new \RuntimeException('Ranking results could not be saved.');
            }
            $reviewLinks = [];
            foreach ($scores as $scoreData) {
                foreach ($scoreData['review_ids'] as $reviewId) {
                    $reviewLinks[] = [
                        'ranking_period_id' => $periodId,
                        'review_id' => $reviewId,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                }
            }
            if ($reviewLinks !== [] && $db->table('employee_ranking_review_links')->insertBatch($reviewLinks) === false) {
                throw new \RuntimeException('Ranking source evaluations could not be recorded.');
            }
            $db->transCommit();
            return redirect()->to(base_url('performance_eval/rankings/' . $periodId))->with('success', 'Ranking period created from closed performance evaluations.');
        } catch (\Throwable $e) {
            if (isset($db) && $db->transDepth() > 0) {
                $db->transRollback();
            }
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    private function canCreateRanking(): bool
    {
        return $this->isAdmin() && hasPageAccess('Performance Eval', 'write');
    }

    public function create()
    {
        if (! hasPageAccess('Performance Eval', 'write')) {
            return $this->forbidden();
        }
        $employees = $this->eligibleEmployees();
        if ($employees === []) {
            return redirect()->to(base_url('performance_eval'))->with('error', 'No employees are available for review.');
        }
        return view('performance_eval/form', [
            'title' => 'Create Performance Evaluation',
            'page_name' => 'Performance Eval',
            'review' => null,
            'items' => [],
            'employees' => $employees,
            'criteria' => self::CRITERIA,
        ]);
    }

    public function store()
    {
        if (! hasPageAccess('Performance Eval', 'write')) {
            return $this->forbidden();
        }
        $employeeId = (int) $this->request->getPost('employee_id');
        $employee = $this->eligibleEmployee($employeeId);
        if (! $employee) {
            return redirect()->back()->withInput()->with('error', 'You are not assigned to review this employee.');
        }
        $correctionOfId = (int) $this->request->getPost('correction_of_id');
        if ($correctionOfId > 0) {
            $sourceReview = $this->findReview($correctionOfId);
            if (! $this->isAdmin() || ! $sourceReview || $sourceReview['status'] !== 'Closed'
                || (int) $sourceReview['employee_id'] !== $employeeId) {
                return $this->forbidden();
            }
        }

        try {
            [$header, $items, $score, $rating] = $this->validatedReviewInput($employee);
            $now = date('Y-m-d H:i:s');
            $db = Database::connect();
            $db->transBegin();
            $saved = $this->reviews->insert([
                'company_id' => (int) $employee['company_id'],
                'employee_id' => $employeeId,
                'reviewer_user_id' => (int) session()->get('user_id'),
                'corrects_review_id' => $correctionOfId > 0 ? $correctionOfId : null,
                ...$header,
                'status' => 'Draft',
                'overall_score' => $score,
                'overall_rating' => $rating,
                'created_by' => (int) session()->get('user_id'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $reviewId = (int) $this->reviews->getInsertID();
            if ($saved === false || $reviewId < 1) {
                throw new \RuntimeException('The performance evaluation could not be saved.');
            }
            foreach ($items as &$item) {
                $item['review_id'] = $reviewId;
            }
            unset($item);
            if ($this->items->insertBatch($items) === false || $db->transStatus() === false) {
                throw new \RuntimeException('The performance ratings could not be saved.');
            }
            $db->transCommit();
            return redirect()->to(base_url('performance_eval/view/' . $reviewId))->with('success', 'Evaluation saved as Draft.');
        } catch (\Throwable $e) {
            if (isset($db) && $db->transDepth() > 0) {
                $db->transRollback();
            }
            log_message('error', 'Performance evaluation creation failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $review = $this->findReview((int) $id);
        if (! $review) {
            return $this->notFound();
        }
        if (! $this->canManage($review) || $review['status'] !== 'Draft') {
            return redirect()->to(base_url('performance_eval/view/' . (int) $id));
        }
        $items = $this->items->where('review_id', (int) $id)->findAll();
        $itemMap = [];
        foreach ($items as $item) {
            $itemMap[$item['criterion_code']] = $item;
        }
        return view('performance_eval/form', [
            'title' => 'Edit Performance Evaluation',
            'page_name' => 'Performance Eval',
            'review' => $review,
            'items' => $itemMap,
            'employees' => [$review],
            'criteria' => self::CRITERIA,
        ]);
    }

    public function correct($id)
    {
        $review = $this->findReview((int) $id);
        if (! $review) {
            return $this->notFound();
        }
        if (! $this->isAdmin() || ! hasPageAccess('Performance Eval', 'write') || $review['status'] !== 'Closed') {
            return $this->forbidden();
        }

        $itemMap = [];
        foreach ($this->items->where('review_id', (int) $id)->findAll() as $item) {
            $itemMap[$item['criterion_code']] = $item;
        }
        return view('performance_eval/form', [
            'title' => 'Correct Closed Evaluation',
            'page_name' => 'Performance Eval',
            'review' => $review,
            'items' => $itemMap,
            'employees' => [$review],
            'criteria' => self::CRITERIA,
            'correction_of_id' => (int) $id,
        ]);
    }

    public function update($id)
    {
        $review = $this->findReview((int) $id);
        if (! $review) {
            return $this->notFound();
        }
        if (! $this->canManage($review) || $review['status'] !== 'Draft') {
            return $this->forbidden();
        }

        try {
            [$header, $itemRows, $score, $rating] = $this->validatedReviewInput($review);
            $db = Database::connect();
            $db->transBegin();
            $updated = $this->reviews->update((int) $id, [
                ...$header,
                'overall_score' => $score,
                'overall_rating' => $rating,
                'updated_by' => (int) session()->get('user_id'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($updated === false) {
                throw new \RuntimeException('The performance evaluation could not be updated.');
            }
            $this->items->where('review_id', (int) $id)->delete();
            foreach ($itemRows as &$item) {
                $item['review_id'] = (int) $id;
            }
            unset($item);
            if ($this->items->insertBatch($itemRows) === false || $db->transStatus() === false) {
                throw new \RuntimeException('The performance ratings could not be updated.');
            }
            $db->transCommit();
            return redirect()->to(base_url('performance_eval/view/' . (int) $id))->with('success', 'Draft evaluation updated.');
        } catch (\Throwable $e) {
            if (isset($db) && $db->transDepth() > 0) {
                $db->transRollback();
            }
            log_message('error', 'Performance evaluation update failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function view($id)
    {
        $review = $this->findReview((int) $id);
        if (! $review) {
            return $this->notFound();
        }
        $items = $this->items->where('review_id', (int) $id)->findAll();
        $isSubject = (int) $review['employee_id'] === (int) session()->get('employee_id');
        $canManage = $this->canManage($review);
        return view('performance_eval/view', [
            'title' => 'Performance Evaluation',
            'page_name' => 'Performance Eval',
            'review' => $review,
            'items' => $items,
            'is_subject' => $isSubject,
            'can_manage' => $canManage,
            'is_admin' => $this->isAdmin(),
        ]);
    }

    public function deleteReview($id)
    {
        if (! $this->isAdmin() || ! hasPageAccess('Performance Eval', 'write')) {
            return $this->forbidden();
        }
        $review = $this->findReview((int) $id);
        if (! $review) {
            return $this->notFound();
        }
        $rankingTitles = $this->rankingTitlesUsingReview($review);
        if ($rankingTitles !== []) {
            return redirect()->to(base_url('performance_eval'))->with(
                'error',
                'This evaluation is used in ranking snapshot(s): ' . implode(', ', $rankingTitles) . '. Delete those snapshots before deleting the evaluation.'
            );
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $itemsDeleted = $this->items->where('review_id', (int) $id)->delete();
            $reviewDeleted = $this->reviews->delete((int) $id);
            if ($itemsDeleted === false || $reviewDeleted === false || $db->transStatus() === false) {
                throw new \RuntimeException('The performance evaluation could not be deleted.');
            }
            $db->transCommit();
            return redirect()->to(base_url('performance_eval'))->with('success', 'Performance evaluation deleted. Existing ranking snapshots were not changed.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Performance evaluation deletion failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(base_url('performance_eval'))->with('error', 'The performance evaluation could not be deleted.');
        }
    }

    private function rankingTitlesUsingReview(array $review): array
    {
        $db = Database::connect();
        $titles = [];
        $linkedPeriodIds = [];
        $hasLinkTable = $db->tableExists('employee_ranking_review_links');
        if ($hasLinkTable) {
            $linkedRows = $db->table('employee_ranking_review_links AS links')
                ->select('periods.id, periods.title')
                ->join('employee_ranking_periods AS periods', 'periods.id = links.ranking_period_id')
                ->where('links.review_id', (int) $review['id'])
                ->get()->getResultArray();
            foreach ($linkedRows as $row) {
                $linkedPeriodIds[] = (int) $row['id'];
                $titles[] = (string) $row['title'];
            }
        }

        if (($review['status'] ?? '') !== 'Closed' || ($review['overall_score'] ?? null) === null) {
            return array_values(array_unique($titles));
        }
        $legacyQuery = $db->table('employee_ranking_periods AS periods')
            ->select('periods.id, periods.title, periods.created_at')
            ->join('employee_ranking_items AS ranking_items', 'ranking_items.ranking_period_id = periods.id')
            ->where('periods.company_id', (int) $review['company_id'])
            ->where('ranking_items.employee_id', (int) $review['employee_id'])
            ->where('ranking_items.review_count >', 0)
            ->where('periods.period_start <=', $review['period_start'])
            ->where('periods.period_end >=', $review['period_end']);
        if ($linkedPeriodIds !== []) {
            $legacyQuery->whereNotIn('periods.id', $linkedPeriodIds);
        }
        foreach ($legacyQuery->get()->getResultArray() as $row) {
            $closedAt = trim((string) ($review['closed_at'] ?? ''));
            $snapshotCreatedAt = trim((string) ($row['created_at'] ?? ''));
            if ($closedAt === '' || $snapshotCreatedAt === '' || strtotime($closedAt) <= strtotime($snapshotCreatedAt)) {
                $titles[] = (string) $row['title'];
            }
        }
        return array_values(array_unique($titles));
    }

    public function submit($id)
    {
        return $this->transition((int) $id, 'Draft', 'Submitted', [
            'submitted_at' => date('Y-m-d H:i:s'),
        ], 'Evaluation submitted to the employee.');
    }

    public function acknowledge($id)
    {
        $review = $this->findReview((int) $id);
        if (! $review) {
            return $this->notFound();
        }
        if ((int) $review['employee_id'] !== (int) session()->get('employee_id') || $review['status'] !== 'Submitted') {
            return $this->forbidden();
        }

        $comments = trim((string) $this->request->getPost('employee_comments'));
        if (mb_strlen($comments) > 10000) {
            return redirect()->back()->withInput()->with('error', 'Employee comments must be 10,000 characters or fewer.');
        }
        $updated = $this->reviews->update((int) $id, [
            'status' => 'Acknowledged',
            'employee_comments' => $comments === '' ? null : $comments,
            'acknowledged_at' => date('Y-m-d H:i:s'),
            'acknowledged_by' => (int) session()->get('user_id'),
            'updated_by' => (int) session()->get('user_id'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if ($updated === false) {
            return redirect()->back()->with('error', 'The acknowledgment could not be saved.');
        }
        return redirect()->to(base_url('performance_eval/view/' . (int) $id))->with('success', 'Evaluation acknowledged. Your acknowledgment records that you viewed it; it does not mean you agree with the evaluation.');
    }

    public function close($id)
    {
        return $this->transition((int) $id, 'Acknowledged', 'Closed', [
            'closed_at' => date('Y-m-d H:i:s'),
        ], 'Evaluation closed.');
    }

    private function transition(int $id, string $from, string $to, array $extra, string $message)
    {
        $review = $this->findReview($id);
        if (! $review) {
            return $this->notFound();
        }
        if (! $this->canManage($review) || $review['status'] !== $from) {
            return $this->forbidden();
        }
        $updated = $this->reviews->update($id, [
            'status' => $to,
            ...$extra,
            'updated_by' => (int) session()->get('user_id'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if ($updated === false) {
            return redirect()->back()->with('error', 'The evaluation status could not be updated.');
        }
        return redirect()->to(base_url('performance_eval/view/' . $id))->with('success', $message);
    }

    private function validatedReviewInput(array $employee): array
    {
        $periodStart = $this->validDate($this->request->getPost('period_start'), 'Review period start');
        $periodEnd = $this->validDate($this->request->getPost('period_end'), 'Review period end');
        if ($periodEnd < $periodStart) {
            throw new \InvalidArgumentException('Review period end must be on or after its start.');
        }
        $reviewDate = $this->validDate($this->request->getPost('review_date'), 'Review date', true);
        $nextReviewDate = $this->validDate($this->request->getPost('next_review_date'), 'Next review date', true);
        $summary = trim((string) $this->request->getPost('reviewer_summary'));
        $itemsInput = $this->request->getPost('criteria');
        if (! is_array($itemsInput)) {
            throw new \InvalidArgumentException('Enter a rating for every review criterion.');
        }

        $items = [];
        $scores = [];
        $automaticMetrics = $this->automaticCriterionData($employee, $periodStart, $periodEnd);
        $thresholds = $this->getThresholds((int) $employee['company_id']);
        foreach (self::CRITERIA as $criterion) {
            $input = $itemsInput[$criterion['code']] ?? null;
            if (! empty($criterion['automatic'])) {
                $metric = $automaticMetrics[$criterion['code']];
                $rating = $metric['value'] === null
                    ? 3
                    : $this->ratingForMetric($criterion['code'], (float) $metric['value'], $thresholds[$criterion['code']]);
            } else {
                $rating = is_array($input) ? filter_var($input['rating'] ?? null, FILTER_VALIDATE_INT) : false;
            }
            if ($rating === false || $rating < 1 || $rating > 5) {
                throw new \InvalidArgumentException('Choose a rating from 1 to 5 for every criterion.');
            }
            $evidence = trim((string) ($input['evidence'] ?? ''));
            if (! empty($criterion['automatic'])) {
                $evidence = $automaticMetrics[$criterion['code']]['evidence'] . ($evidence === '' ? '' : "\nReviewer notes: " . $evidence);
            }
            $items[] = [
                'criterion_code' => $criterion['code'],
                'criterion_label' => $criterion['label'],
                'rating' => $rating,
                'evidence' => $evidence === '' ? null : $evidence,
            ];
            $scores[] = $rating;
        }

        $score = round(array_sum($scores) / count($scores), 2);
        $rating = match (true) {
            $score >= 4.5 => 'Outstanding',
            $score >= 3.5 => 'Exceeds Expectations',
            $score >= 2.5 => 'Meets Expectations',
            $score >= 1.5 => 'Needs Improvement',
            default => 'Unsatisfactory',
        };

        return [[
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'review_date' => $reviewDate,
            'next_review_date' => $nextReviewDate,
            'reviewer_summary' => $summary === '' ? null : $summary,
        ], $items, $score, $rating];
    }

    private function validDate($value, string $label, bool $optional = false): ?string
    {
        $value = trim((string) $value);
        if ($optional && $value === '') {
            return null;
        }
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        if (! $date || $date->format('Y-m-d') !== $value) {
            throw new \InvalidArgumentException($label . ' must be a valid date.');
        }
        return $value;
    }

    private function thresholdCompanyId(?int $requestedCompanyId = null): int
    {
        if (isSuperAdmin()) {
            $companyId = $requestedCompanyId ?: (int) $this->request->getGet('company_id');
            return $companyId > 0 && (new CompanyModel())->find($companyId) ? $companyId : 0;
        }
        $companyId = (int) session()->get('company_id');
        return $requestedCompanyId === null || $requestedCompanyId === $companyId ? $companyId : 0;
    }

    private function getThresholds(int $companyId): array
    {
        $thresholds = self::DEFAULT_THRESHOLDS;
        $db = Database::connect();
        if ($companyId < 1 || ! $db->tableExists('performance_eval_thresholds')) {
            return $thresholds;
        }
        $rows = $db->table('performance_eval_thresholds')
            ->select('criterion_code, rating, threshold_value')
            ->where('company_id', $companyId)
            ->whereIn('criterion_code', ['lates', 'absences', 'trainings'])
            ->get()->getResultArray();
        foreach ($rows as $row) {
            $code = (string) $row['criterion_code'];
            $rating = (int) $row['rating'];
            if (isset($thresholds[$code]) && $rating >= 2 && $rating <= 5) {
                $thresholds[$code][$rating] = (float) $row['threshold_value'];
            }
        }
        return $thresholds;
    }

    private function automaticCriterionData(array $employee, string $periodStart, string $periodEnd): array
    {
        $db = Database::connect();
        $dtrRows = $db->query(
            'SELECT COUNT(*) AS dtr_days,
                    SUM(CASE WHEN day_rows.late_minutes > 0 THEN 1 ELSE 0 END) AS late_days,
                    SUM(CASE WHEN day_rows.worked_hours <= 0 THEN 1 ELSE 0 END) AS absence_days,
                    SUM(day_rows.late_minutes) AS late_minutes
             FROM (
                 SELECT pd.date,
                        MAX(COALESCE(pd.late, 0)) AS late_minutes,
                        MAX(COALESCE(pd.hrs_worked, 0)) AS worked_hours
                 FROM payroll_dtr AS pd
                 INNER JOIN payroll AS p ON p.id = pd.payroll_id
                 WHERE pd.emp_no = ? AND p.company_id = ? AND pd.date >= ? AND pd.date <= ?
                 GROUP BY pd.date
             ) AS day_rows',
            [(string) ($employee['bio_id'] ?? ''), (int) $employee['company_id'], $periodStart, $periodEnd]
        )->getRowArray() ?: [];
        $dtrDays = (int) ($dtrRows['dtr_days'] ?? 0);
        $lateDays = (int) ($dtrRows['late_days'] ?? 0);
        $absenceDays = (int) ($dtrRows['absence_days'] ?? 0);
        $lateMinutes = round((float) ($dtrRows['late_minutes'] ?? 0), 2);
        $periodDays = (new DateTime($periodStart))->diff(new DateTime($periodEnd))->days + 1;
        $trainingRow = $db->query(
            'SELECT COUNT(*) AS total
             FROM employee_trainings
             WHERE employee_id = ? AND status = ?
               AND COALESCE(start_date, end_date) <= ?
               AND COALESCE(end_date, start_date) >= ?',
            [(int) $employee['id'], 'Completed', $periodEnd, $periodStart]
        )->getRowArray() ?: [];
        $trainingCount = (int) ($trainingRow['total'] ?? 0);
        $trainingRate = round($trainingCount * 365.25 / max(1, $periodDays), 2);
        $latePercent = $dtrDays > 0 ? round($lateDays * 100 / $dtrDays, 2) : null;
        $absencePercent = $dtrDays > 0 ? round($absenceDays * 100 / $dtrDays, 2) : null;

        return [
            'lates' => [
                'value' => $latePercent,
                'display' => $dtrDays > 0 ? "$lateDays late days / $dtrDays DTR days ($latePercent%; $lateMinutes late minutes)" : 'No DTR records in this review period',
                'evidence' => $dtrDays > 0 ? "DTR: $lateDays late days out of $dtrDays distinct workdays ($latePercent%); $lateMinutes total late minutes." : 'DTR: no records in the review period; neutral rating applied.',
            ],
            'absences' => [
                'value' => $absencePercent,
                'display' => $dtrDays > 0 ? "$absenceDays absence days / $dtrDays DTR days ($absencePercent%)" : 'No DTR records in this review period',
                'evidence' => $dtrDays > 0 ? "DTR: $absenceDays absence days out of $dtrDays distinct workdays ($absencePercent%)." : 'DTR: no records in the review period; neutral rating applied.',
            ],
            'trainings' => [
                'value' => $trainingRate,
                'display' => "$trainingCount completed training(s); annualized rate $trainingRate per 12 months",
                'evidence' => "Training records: $trainingCount completed training(s) overlapping $periodDays review-period day(s); annualized rate $trainingRate per 12 months.",
            ],
        ];
    }

    private function ratingForMetric(string $criterion, float $value, array $thresholds): int
    {
        if ($criterion === 'trainings') {
            foreach ([5, 4, 3, 2] as $rating) {
                if ($value >= (float) $thresholds[$rating]) {
                    return $rating;
                }
            }
            return 1;
        }
        foreach ([5, 4, 3, 2] as $rating) {
            if ($value <= (float) $thresholds[$rating]) {
                return $rating;
            }
        }
        return 1;
    }

    private function eligibleEmployees(): array
    {
        $builder = $this->employees
            ->select('employees.id, employees.company_id, employees.bio_id, employees.employee_no, employees.first_name, employees.last_name')
            ->join('employee_employment_details', 'employee_employment_details.employee_id = employees.id')
            ->orderBy('employees.last_name', 'ASC')
            ->orderBy('employees.first_name', 'ASC');
        $companyId = (int) session()->get('company_id');
        if (! isSuperAdmin()) {
            $builder->where('employees.company_id', $companyId);
        }
        if (! $this->isAdmin()) {
            $employeeId = (int) session()->get('employee_id');
            if ($employeeId < 1) {
                return [];
            }
            $builder->where('employee_employment_details.immediate_supervisor', $employeeId);
        }
        return $builder->findAll();
    }

    private function eligibleEmployee(int $employeeId): ?array
    {
        foreach ($this->eligibleEmployees() as $employee) {
            if ((int) $employee['id'] === $employeeId) {
                return $employee;
            }
        }
        return null;
    }

    private function findReview(int $id): ?array
    {
        $model = new PerformanceReviewModel();
        $review = $model
            ->select('performance_reviews.*, employees.bio_id, employees.employee_no, employees.first_name, employees.last_name, users.fullname AS reviewer_name')
            ->join('employees', 'employees.id = performance_reviews.employee_id')
            ->join('users', 'users.id = performance_reviews.reviewer_user_id', 'LEFT')
            ->where('performance_reviews.id', $id)
            ->first();
        if (! $review) {
            return null;
        }
        $companyId = (int) session()->get('company_id');
        if (! isSuperAdmin() && ($companyId <= 0 || (int) $review['company_id'] !== $companyId)) {
            return null;
        }
        if (! $this->isAdmin()
            && (int) $review['reviewer_user_id'] !== (int) session()->get('user_id')
            && (int) $review['employee_id'] !== (int) session()->get('employee_id')) {
            return null;
        }
        if (! $this->isAdmin()
            && (int) $review['reviewer_user_id'] !== (int) session()->get('user_id')
            && (int) $review['employee_id'] === (int) session()->get('employee_id')
            && $review['status'] === 'Draft') {
            return null;
        }
        return $review;
    }

    private function canManage(array $review): bool
    {
        return hasPageAccess('Performance Eval', 'write')
            && ($this->isAdmin() || (int) $review['reviewer_user_id'] === (int) session()->get('user_id'));
    }

    private function isAdmin(): bool
    {
        return isAdminUser();
    }

    private function forbidden()
    {
        return service('response')->setStatusCode(403)->setBody('You do not have access to this performance evaluation action.');
    }

    private function notFound()
    {
        return service('response')->setStatusCode(404)->setBody('Performance evaluation not found.');
    }
}

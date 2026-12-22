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
        ];
        return view('performance_eval/index', $data);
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
                ->select('employee_id, AVG(overall_score) AS average_score, COUNT(*) AS review_count')
                ->where('company_id', $companyId)
                ->where('status', 'Closed')
                ->where('overall_score !=', null)
                ->where('period_start >=', $start)
                ->where('period_end <=', $end)
                ->groupBy('employee_id')
                ->findAll();
            $scores = [];
            foreach ($reviewRows as $reviewRow) {
                $scores[(int) $reviewRow['employee_id']] = [
                    'score' => round((float) $reviewRow['average_score'] * 20, 2),
                    'review_count' => (int) $reviewRow['review_count'],
                ];
            }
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
            [$header, $items, $score, $rating] = $this->validatedReviewInput();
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
            [$header, $itemRows, $score, $rating] = $this->validatedReviewInput();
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

    private function validatedReviewInput(): array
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
        foreach (self::CRITERIA as $criterion) {
            $input = $itemsInput[$criterion['code']] ?? null;
            $rating = is_array($input) ? filter_var($input['rating'] ?? null, FILTER_VALIDATE_INT) : false;
            if ($rating === false || $rating < 1 || $rating > 5) {
                throw new \InvalidArgumentException('Choose a rating from 1 to 5 for every criterion.');
            }
            $evidence = trim((string) ($input['evidence'] ?? ''));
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

    private function eligibleEmployees(): array
    {
        $builder = $this->employees
            ->select('employees.id, employees.company_id, employees.employee_no, employees.first_name, employees.last_name')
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
            ->select('performance_reviews.*, employees.employee_no, employees.first_name, employees.last_name, users.fullname AS reviewer_name')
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

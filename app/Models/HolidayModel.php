<?php

namespace App\Models;

use CodeIgniter\Model;
use DateTimeImmutable;

class HolidayModel extends Model
{
    protected $table = 'holidays';
    protected $allowedFields = ['name', 'date', 'type', 'is_recurring', 'no_office'];

    public function search($searchTerm = '')
    {
        $builder = $this->select('*');
        if (! empty($searchTerm)) {
            $builder->groupStart()
                ->like('name', $searchTerm)
                ->orLike('type', $searchTerm)
                ->orLike('date', $searchTerm)
                ->groupEnd();
        }

        return $builder->orderBy('date', 'ASC')->orderBy('name', 'ASC');
    }

    public function getHolidaysInRange(string $start, string $end): array
    {
        $startDate = new DateTimeImmutable($start);
        $endDate = new DateTimeImmutable($end);
        if ($startDate > $endDate) {
            return [];
        }

        $holidays = (new self())->where('is_recurring', 0)
            ->where('date >=', $startDate->format('Y-m-d'))
            ->where('date <=', $endDate->format('Y-m-d'))
            ->findAll();

        $recurringHolidays = (new self())->where('is_recurring', 1)->findAll();
        foreach ($recurringHolidays as $holiday) {
            $anchor = DateTimeImmutable::createFromFormat('!Y-m-d', (string) ($holiday['date'] ?? ''));
            if (! $anchor || $anchor->format('Y-m-d') !== $holiday['date']) {
                continue;
            }
            $firstYear = max((int) $startDate->format('Y'), (int) $anchor->format('Y'));
            for ($year = $firstYear; $year <= (int) $endDate->format('Y'); $year++) {
                $monthDay = $anchor->format('m-d');
                $recurringDate = sprintf('%04d-%s', $year, $monthDay);
                $candidate = DateTimeImmutable::createFromFormat('!Y-m-d', $recurringDate);
                if (! $candidate || $candidate->format('Y-m-d') !== $recurringDate
                    || $candidate < $startDate || $candidate > $endDate) {
                    continue;
                }

                $holiday['date'] = $recurringDate;
                $holidays[] = $holiday;
            }
        }

        usort($holidays, static fn (array $a, array $b): int => [$a['date'], $a['name']] <=> [$b['date'], $b['name']]);
        return $holidays;
    }

    public function isHoliday(string $date): ?array
    {
        return $this->getHolidaysInRange($date, $date)[0] ?? null;
    }

    public function isDuplicate(string $date, bool $recurring = false, ?int $ignoreId = null): bool
    {
        $monthDay = date('m-d', strtotime($date));
        foreach ((new self())->findAll() as $holiday) {
            if ($ignoreId !== null && (int) $holiday['id'] === $ignoreId) {
                continue;
            }
            $existingDate = DateTimeImmutable::createFromFormat('!Y-m-d', (string) ($holiday['date'] ?? ''));
            if (! $existingDate || $existingDate->format('Y-m-d') !== $holiday['date']) {
                continue;
            }
            if ($holiday['date'] === $date) {
                return true;
            }
            if (($recurring || ! empty($holiday['is_recurring']))
                && $existingDate->format('m-d') === $monthDay) {
                return true;
            }
        }
        return false;
    }
}

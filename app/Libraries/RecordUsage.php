<?php

namespace App\Libraries;

class RecordUsage
{
    /**
     * Return tables containing a reference to the given record.
     * Column and table names come only from database metadata and caller supplied allowlists.
     *
     * @param list<string> $referenceColumns
     * @param list<string> $ignoreTables
     * @return list<string>
     */
    public static function find(string $sourceTable, int $recordId, array $referenceColumns, array $ignoreTables = []): array
    {
        $db = db_connect();
        $references = [];

        foreach ($db->listTables() as $table) {
            if ($table === $sourceTable || in_array($table, $ignoreTables, true)) {
                continue;
            }

            $matchingColumns = array_values(array_intersect($referenceColumns, $db->getFieldNames($table)));
            if ($matchingColumns === []) {
                continue;
            }

            $query = $db->table($table)->groupStart();
            foreach ($matchingColumns as $index => $column) {
                if ($index === 0) {
                    $query->where($column, $recordId);
                } else {
                    $query->orWhere($column, $recordId);
                }
            }

            if ($query->groupEnd()->countAllResults() > 0) {
                $references[] = $table;
            }
        }

        return $references;
    }
}

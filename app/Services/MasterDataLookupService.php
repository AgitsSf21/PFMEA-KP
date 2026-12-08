<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Shared lightweight Query Builder helpers for Add Data pages and batch writes.
 * Avoids heavy Eloquent ORM hydration on dropdown lookups and large batch inserts.
 */
class MasterDataLookupService
{
    /**
     * Fetch active customer names sorted by category and name via Query Builder.
     */
    public static function getActiveCustomers(): Collection
    {
        return DB::table('master_customers')
            ->join('master_categories', 'master_customers.category_id', '=', 'master_categories.id')
            ->where('master_customers.is_active', true)
            ->select(['master_customers.id', 'master_customers.name'])
            ->orderBy('master_categories.name')
            ->orderBy('master_customers.name')
            ->get();
    }

    /**
     * Fetch active parts joined with customer name for create-form dropdowns via single Query Builder call.
     */
    public static function getActivePartsForDropdown(): Collection
    {
        return DB::table('master_parts')
            ->leftJoin('master_customers', 'master_parts.customer_id', '=', 'master_customers.id')
            ->where('master_parts.is_active', true)
            ->select([
                'master_parts.id',
                'master_parts.model',
                'master_parts.part_name',
                'master_parts.part_number',
                'master_customers.name as customer_name',
            ])
            ->orderBy('master_parts.part_name')
            ->orderBy('master_parts.part_number')
            ->get()
            ->map(static function ($p): array {
                return [
                    'id'            => (string) $p->id,
                    'customer_name' => (string) ($p->customer_name ?? ''),
                    'model'         => (string) ($p->model ?? ''),
                    'part_name'     => (string) $p->part_name,
                    'part_number'   => (string) $p->part_number,
                ];
            })
            ->values();
    }

    /**
     * Insert rows in bounded chunks via Query Builder to prevent PDO placeholder/packet limits.
     */
    public static function insertChunked(string $table, array $rows, int $chunkSize = 250): void
    {
        if (empty($rows)) {
            return;
        }

        foreach (array_chunk($rows, $chunkSize) as $chunk) {
            DB::table($table)->insert($chunk);
        }
    }

    /**
     * Bulk update rows by primary ID using chunked Raw SQL CASE WHEN updates.
     * Avoids N+1 Eloquent find/update loops while staying safely below PDO placeholder limits.
     *
     * @param array<int|string, array<string, mixed>> $rowsById Keyed by primary key ID
     * @param string[] $allowedColumns Whitelisted column names to update
     */
    public static function bulkUpdateById(
        string $table,
        array $allowedColumns,
        array $rowsById,
        string $scopeColumn,
        int|string $scopeValue,
        string $idColumn = 'id',
        int $chunkSize = 25
    ): int {
        if (empty($rowsById) || empty($allowedColumns)) {
            return 0;
        }

        $now = now()->format('Y-m-d H:i:s');
        $affected = 0;

        foreach (array_chunk($rowsById, $chunkSize, true) as $chunk) {
            $ids = [];
            foreach (array_keys($chunk) as $rawId) {
                if (is_numeric($rawId)) {
                    $ids[] = (int) $rawId;
                }
            }
            if (empty($ids)) {
                continue;
            }

            $activeColumns = [];
            foreach ($allowedColumns as $col) {
                foreach ($chunk as $row) {
                    if (is_array($row) && array_key_exists($col, $row)) {
                        $activeColumns[] = $col;
                        break;
                    }
                }
            }

            if (empty($activeColumns)) {
                continue;
            }

            $setClauses = [];
            $bindings = [];

            foreach ($activeColumns as $col) {
                $cases = [];
                foreach ($chunk as $rawId => $row) {
                    if (!is_numeric($rawId) || !is_array($row) || !array_key_exists($col, $row)) {
                        continue;
                    }
                    $cases[] = 'WHEN ? THEN ?';
                    $bindings[] = (int) $rawId;
                    $val = $row[$col];
                    $bindings[] = ($val === '') ? null : $val;
                }

                if (!empty($cases)) {
                    $setClauses[] = sprintf(
                        '`%s` = CASE `%s` %s ELSE `%s` END',
                        $col,
                        $idColumn,
                        implode(' ', $cases),
                        $col
                    );
                }
            }

            if (empty($setClauses)) {
                continue;
            }

            $setClauses[] = '`updated_at` = ?';
            $bindings[] = $now;

            $bindings[] = $scopeValue;
            foreach ($ids as $id) {
                $bindings[] = $id;
            }

            $idPlaceholders = implode(', ', array_fill(0, count($ids), '?'));
            $sql = sprintf(
                'UPDATE `%s` SET %s WHERE `%s` = ? AND `%s` IN (%s)',
                $table,
                implode(', ', $setClauses),
                $scopeColumn,
                $idColumn,
                $idPlaceholders
            );

            $affected += DB::affectingStatement($sql, $bindings);
        }

        return $affected;
    }

    /**
     * Normalize blank strings to null and cast specified integer columns safely for strict SQL modes.
     */
    public static function normalizeRowValues(array $row, array $allowedColumns, array $intColumns = []): array
    {
        $intMap = array_flip($intColumns);
        $normalized = [];

        foreach ($allowedColumns as $col) {
            if (!array_key_exists($col, $row)) {
                continue;
            }
            $val = $row[$col];
            if ($val === '' || $val === null) {
                $normalized[$col] = null;
            } elseif (isset($intMap[$col])) {
                $normalized[$col] = is_numeric($val) ? (int) $val : null;
            } else {
                $normalized[$col] = $val;
            }
        }

        return $normalized;
    }

    /**
     * Compare incoming row columns against an existing DB stdClass row to skip redundant writes.
     */
    public static function rowHasChanges(object $existingRow, array $candidateColumns): bool
    {
        foreach ($candidateColumns as $col => $newVal) {
            $oldVal = $existingRow->{$col} ?? null;
            $normOld = ($oldVal === '') ? null : $oldVal;
            $normNew = ($newVal === '') ? null : $newVal;

            if ($normOld === null && $normNew === null) {
                continue;
            }
            if ((string) $normOld !== (string) $normNew) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compute next sequential document number in a single Query Builder lookup.
     *
     * @return array{document_number: string, publish_date: string}
     */
    public static function nextDocumentNumber(
        string $table,
        string $numberColumn,
        string $dateColumn,
        string $prefix,
        ?string $publishDate = null
    ): array {
        $publishDate = $publishDate ?: date('Y-m-d');
        $year = date('Y', strtotime($publishDate));
        $startDate = "{$year}-01-01 00:00:00";
        $endDate = "{$year}-12-31 23:59:59";
        $yearPrefix = "{$prefix}/{$year}/";

        $existingNumbers = DB::table($table)
            ->where(function ($q) use ($startDate, $endDate, $dateColumn, $numberColumn, $yearPrefix) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                    ->orWhereBetween($dateColumn, [substr($startDate, 0, 10), substr($endDate, 0, 10)])
                    ->orWhere($numberColumn, 'like', $yearPrefix . '%');
            })
            ->pluck($numberColumn)
            ->all();

        $existingSet = array_flip(array_filter(array_map('strval', $existingNumbers)));
        $yearDocCount = 0;
        foreach ($existingNumbers as $num) {
            if ($num === null || str_starts_with((string) $num, $yearPrefix)) {
                $yearDocCount++;
            }
        }

        $seq = $yearDocCount + 1;
        do {
            $nextSeq = str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $documentNumber = "{$yearPrefix}{$nextSeq}";
            if (!isset($existingSet[$documentNumber])) {
                break;
            }
            $seq++;
        } while (true);

        return [
            'document_number' => $documentNumber,
            'publish_date'    => $publishDate,
        ];
    }

    /**
     * Fetch user rows keyed by username in a single Query Builder query.
     */
    public static function findUsersByUsernames(array $usernames): Collection
    {
        if (empty($usernames)) {
            return collect();
        }

        return DB::table('users')
            ->whereNull('deleted_at')
            ->whereIn('username', array_values(array_unique($usernames)))
            ->select(['id', 'username', 'name', 'email'])
            ->get()
            ->keyBy('username');
    }

    /**
     * Resolve workflow user preserving exact priority order using pre-fetched username map first.
     */
    public static function resolveWorkflowUser(
        Collection $byUsername,
        array $primaryUsernames,
        int $deptId,
        int $positionId,
        array $secondaryUsernames,
        string $fallbackRole,
        array $legacyUsernames,
        ?int $detailDeptId = null,
        int $skipGeneric = 0
    ): ?object {
        foreach ($primaryUsernames as $uname) {
            if ($byUsername->has($uname)) {
                return $byUsername->get($uname);
            }
        }

        $deptQuery = DB::table('users')
            ->whereNull('deleted_at')
            ->where('dept_id', $deptId)
            ->where('position_id', $positionId);
        if ($detailDeptId !== null) {
            $deptQuery->where('detail_dept_id', $detailDeptId);
        }
        $found = $deptQuery->select(['id', 'username', 'name', 'email'])->first();
        if ($found) {
            return $found;
        }

        if ($detailDeptId !== null) {
            $found = DB::table('users')
                ->whereNull('deleted_at')
                ->where('dept_id', $deptId)
                ->where('position_id', $positionId)
                ->select(['id', 'username', 'name', 'email'])
                ->first();
            if ($found) {
                return $found;
            }
        }

        foreach ($secondaryUsernames as $uname) {
            if ($byUsername->has($uname)) {
                return $byUsername->get($uname);
            }
        }

        $found = DB::table('users')
            ->whereNull('deleted_at')
            ->where('position_id', $positionId)
            ->select(['id', 'username', 'name', 'email'])
            ->first();
        if ($found) {
            return $found;
        }

        $roleUser = \App\Models\User::role($fallbackRole)->select(['id', 'username', 'name', 'email'])->first();
        if ($roleUser) {
            return $roleUser;
        }

        foreach ($legacyUsernames as $uname) {
            if ($byUsername->has($uname)) {
                return $byUsername->get($uname);
            }
        }

        $generic = DB::table('users')
            ->whereNull('deleted_at')
            ->select(['id', 'username', 'name', 'email'])
            ->skip($skipGeneric)
            ->first();

        return $generic ?: DB::table('users')->whereNull('deleted_at')->select(['id', 'username', 'name', 'email'])->first();
    }
}

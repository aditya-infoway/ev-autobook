<?php

namespace App\Traits;

use App\Models\Branch;
use App\Models\UserCompany;
use App\Models\Useraccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Sales Executive branch type logic
 *   branchId = 0  -> branch type nahi (purana flow)
 *   branchId != 0 -> Main Branch / Branch select, account type wise
 */
trait SalesExecutiveBranchType
{
    protected function seBranchId(): int
    {
        return (int) Session::get('branchId');
    }

    /** Blade views ke liye */
    protected function branchViewData(): array
    {
        $branchId = $this->seBranchId();

        return [
            'hasBranch'   => $branchId > 0,
            'branchData'  => $branchId > 0 ? Branch::where('id', $branchId)->first() : null,
            'usercompany' => UserCompany::where('companyId', Session::get('company_id'))->first(),
        ];
    }

    /** @return array [branchType|null, error|null] */
    protected function resolveBranchType(Request $request, string $key): array
    {
        if ($this->seBranchId() === 0) {
            return [null, null];
        }

        $type = $request->input($key);
        if (!in_array($type, ['Main Branch', 'Branch'], true)) {
            return [null, 'Please select branch type.'];
        }

        return [$type, null];
    }

    /** Account selected branch type ka hi hona chahiye (Bank = group 1, Cash = group 4) */
    protected function isValidAccount($accountId, int $groupId, ?string $branchType, $branchId): bool
    {
        $query = Useraccount::where('id', $accountId)
            ->where('companyId', Session::get('company_id'))
            ->where('groupId', $groupId)
            ->where('delete', 0);

        if ($branchType === 'Branch') {
            $query->where('createdType', 'Branch')->where('createdBy', $branchId);
        } elseif ($branchType === 'Main Branch') {
            $query->where('createdType', 'Super Admin');
        }

        return $query->exists();
    }
}

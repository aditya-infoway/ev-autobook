<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MergeAccessoriesIntoSparepart extends Command
{
    protected $signature = 'accessories:merge {--dry-run}';
    protected $description = 'Accessories module ka data Spare Part module me merge karta hai';

    public function handle()
    {
        DB::beginTransaction();
        try {
            $this->items();
            $this->orders();
            $this->purchases();
            $this->details();
            $this->relink();
            $this->report();

            if ($this->option('dry-run')) {
                DB::rollBack();
                $this->warn('DRY RUN - sab rollback kar diya.');
            } else {
                DB::commit();
                $this->info('Merge complete.');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error($e->getMessage() . ' @ ' . $e->getLine());
            return 1;
        }
        return 0;
    }

    /** row copy: same-name columns copy, baki overrides */
    private function copy(string $table, object $row, array $over = [], array $drop = []): int
    {
        static $cols = [];
        $cols[$table] ??= Schema::getColumnListing($table);

        $data = array_diff_key((array) $row, array_flip(array_merge(['id', 'mergedId'], $drop)));
        $data = array_intersect_key(array_merge($data, $over), array_flip($cols[$table]));

        return DB::table($table)->insertGetId($data);
    }

    private function map(string $table): array
    {
        return DB::table($table)->whereNotNull('mergedId')->pluck('mergedId', 'id')->all();
    }

    private function mark(string $table, int $oldId, int $newId): void
    {
        DB::table($table)->where('id', $oldId)->update(['mergedId' => $newId]);
    }

    // 1) Items
    private function items(): void
    {
        foreach (DB::table('accessoriesitem')->whereNull('mergedId')->orderBy('id')->get() as $r) {
            $new = $this->copy('sparepartitem', $r, [
                'itemCategory'     => 'Accessories',
                'parttypeId'       => 0,
                'sparepartbrandId' => 0,
                'serialNotype'     => 'No',
                'branchPrice'      => $r->salesPrice,
            ]);
            $this->mark('accessoriesitem', $r->id, $new);
        }
    }

    // 2) Purchase orders + details
    private function orders(): void
    {
        foreach (DB::table('accessoriespurchaseorder')->whereNull('mergedId')->orderBy('id')->get() as $r) {
            $new = $this->copy('sparepartpurchaseorder', $r);
            $this->mark('accessoriespurchaseorder', $r->id, $new);
        }

        $poMap   = $this->map('accessoriespurchaseorder');
        $itemMap = $this->map('accessoriesitem');
        $isAdd   = DB::table('accessoriespurchaseorder')->pluck('isAdd', 'id')->all();

        foreach (DB::table('accessoriespurchaseorderdetails')->whereNull('mergedId')->orderBy('id')->get() as $r) {
            if (!isset($poMap[$r->accessoriespurchaseorderId], $itemMap[$r->accessoriesitemId])) continue;

            $done = (int) ($isAdd[$r->accessoriespurchaseorderId] ?? 0) === 1;
            $new = $this->copy('sparepartpurchaseorderdetails', $r, [
                'sparepartpurchaseorderId' => $poMap[$r->accessoriespurchaseorderId],
                'sparepartitemId'          => $itemMap[$r->accessoriesitemId],
                'receivedQuantity'         => $done ? $r->quantity : 0,
                'status'                   => $done ? 2 : 0,
            ], ['accessoriespurchaseorderId', 'accessoriesitemId']);
            $this->mark('accessoriespurchaseorderdetails', $r->id, $new);
        }
    }

    // 3) Purchase bills
    private function purchases(): void
    {
        $poMap = $this->map('accessoriespurchaseorder');

        foreach (DB::table('accessoriesipurchase')->whereNull('mergedId')->orderBy('id')->get() as $r) {
            $new = $this->copy('sparepartpurchase', $r, [
                'sparepartpurchaseorderId' => $poMap[$r->accessoriespurchaseorderId] ?? 0,
            ], ['accessoriespurchaseorderId']);
            $this->mark('accessoriesipurchase', $r->id, $new);
        }
    }

    // 4) Purchase details (opening stock rows: accessoriesipurchaseId = 0 -> 0 hi rahega)
    private function details(): void
    {
        $purMap  = $this->map('accessoriesipurchase');
        $itemMap = $this->map('accessoriesitem');
        $purPo   = [];

        foreach (DB::table('accessoriesipurchasedetails')->whereNull('mergedId')->orderBy('id')->get() as $r) {
            if (!isset($itemMap[$r->accessoriesitemId])) { $this->warn("item missing: detail {$r->id}"); continue; }

            $newPur = (int) $r->accessoriesipurchaseId === 0 ? 0 : ($purMap[$r->accessoriesipurchaseId] ?? null);
            if ($newPur === null) { $this->warn("purchase missing: detail {$r->id}"); continue; }

            $newItem = $itemMap[$r->accessoriesitemId];
            $podId = 0;
            if ($newPur > 0) {
                $purPo[$newPur] ??= (int) DB::table('sparepartpurchase')->where('id', $newPur)->value('sparepartpurchaseorderId');
                if ($purPo[$newPur] > 0) {
                    $podId = (int) DB::table('sparepartpurchaseorderdetails')
                        ->where('sparepartpurchaseorderId', $purPo[$newPur])
                        ->where('sparepartitemId', $newItem)->value('id');
                }
            }

            $new = $this->copy('sparepartpurchasedetails', $r, [
                'sparepartpurchaseId'             => $newPur,
                'sparepartitemId'                 => $newItem,
                'sparepartpurchaseorderdetailsId' => $podId,
                'serialNo'                        => null,
            ], ['accessoriesipurchaseId', 'accessoriesitemId']);
            $this->mark('accessoriesipurchasedetails', $r->id, $new);
        }
    }

    // 5) Jaha-jaha old id use hui hai wahan new id
    private function relink(): void
    {
        // allot, variant link
        DB::statement("UPDATE accessoriesallot a JOIN accessoriesitem i ON i.id = a.accessoriesitemId
                       SET a.sparepartitemId = i.mergedId WHERE i.mergedId IS NOT NULL");
        DB::statement("UPDATE accessoriesallot a JOIN accessoriesipurchasedetails d ON d.id = a.accessoriesipurchasedetailsId
                       SET a.sparepartpurchasedetailsId = d.mergedId WHERE d.mergedId IS NOT NULL");
        DB::statement("UPDATE variantdetails v JOIN accessoriesitem i ON i.id = v.accessoriesitemId
                       SET v.sparepartitemId = i.mergedId WHERE i.mergedId IS NOT NULL");

        // payments
        DB::statement("UPDATE payment p JOIN accessoriesipurchase a ON a.id = p.accessoriesipurchaseId
            SET p.sparepartpurchaseId = a.mergedId,
                p.managePayment = 'SPARE PART PURCHASE',
                p.voucherType = IF(p.voucherType = 'ACCESSORIES PURCHASE', 'SPARE PART PURCHASE', p.voucherType),
                p.paymentCollectedByModules = IF(p.paymentCollectedByModules = 'A.PUR', 'SP.PUR', p.paymentCollectedByModules)
            WHERE a.mergedId IS NOT NULL AND p.accessoriesipurchaseId > 0");

        // ledger
        $lt = (new \App\Models\Ladger)->getTable();
        if (Schema::hasColumn($lt, 'accessoriesipurchaseId') && Schema::hasColumn($lt, 'sparepartpurchaseId')) {
            DB::statement("UPDATE `$lt` l JOIN accessoriesipurchase a ON a.id = l.accessoriesipurchaseId
                           SET l.sparepartpurchaseId = a.mergedId
                           WHERE a.mergedId IS NOT NULL AND l.accessoriesipurchaseId > 0");
        }

        // quotation JSON (lead + leadhistory)
        // accessoriesArray ke har item ki `id` (old accessoriesitem.id) -> new sparepartitem.id
        $itemMap = $this->map('accessoriesitem');

        foreach (['lead', 'leadhistory'] as $tbl) {
            DB::table($tbl)
                ->whereNotNull('accessoriesArray')
                ->where('accessoriesArray', '!=', '')
                ->where('accessoriesArray', '!=', '[]')
                ->orderBy('id')
                ->chunkById(500, function ($rows) use ($tbl, $itemMap) {
                    foreach ($rows as $r) {
                        $arr = json_decode($r->accessoriesArray, true);
                        if (!is_array($arr) || !$arr) continue;

                        $changed = false;
                        foreach ($arr as &$a) {
                            if (!is_array($a) || !isset($a['id'])) continue;

                            // already convert ho chuka hai to dobara mat karo
                            if (isset($a['oldAccessoriesId'])) continue;

                            $oldId = (int) $a['id'];
                            if (!isset($itemMap[$oldId])) continue;

                            $a['oldAccessoriesId'] = $oldId;               // backup + re-run guard
                            $a['id']               = (int) $itemMap[$oldId]; // new sparepartitem id
                            $a['sparepartitemId']  = (int) $itemMap[$oldId]; // optional, same value
                            $changed = true;
                        }
                        unset($a);

                        if ($changed) {
                            DB::table($tbl)->where('id', $r->id)->update([
                                'accessoriesArray' => json_encode($arr),
                            ]);
                        }
                    }
                });
        }
    }

    private function report(): void
    {
        foreach (['accessoriesitem', 'accessoriespurchaseorder', 'accessoriespurchaseorderdetails',
                  'accessoriesipurchase', 'accessoriesipurchasedetails'] as $t) {
            $this->line(sprintf('%-35s total=%d merged=%d', $t,
                DB::table($t)->count(), DB::table($t)->whereNotNull('mergedId')->count()));
        }
    }
}
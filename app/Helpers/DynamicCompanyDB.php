<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class DynamicCompanyDB
{
    public static function connect()
    {
        // Try both session keys
        $companyId = session('companyId') ?? session('company_id');

        if (! $companyId) {
            return;
        }

        // MAIN DB (default mysql)
        $company = DB::connection('mysql')
            ->table('company')
            ->where('id', $companyId)
            ->first();

        if (! $company) {
            abort(500, 'Company DB config not found');
        }

        if (
            empty($company->databaseName) ||
            empty($company->databaseUserName)
        ) {
            abort(500, 'Company DB credentials missing');
        }

        // FULL connection overwrite (IMPORTANT)
        Config::set('database.connections.companyDB', [
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => '3306',
            'database' => $company->databaseName,
            'username' => $company->databaseUserName,
            'password' => $company->databasePassword ?? '',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ]);

        // Reset connection cache
        DB::purge('companyDB');
        DB::reconnect('companyDB');
    }
}

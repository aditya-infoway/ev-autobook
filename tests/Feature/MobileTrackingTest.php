<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MobileTrackingTest extends TestCase
{
    private const ROOT = '/employee/mobile-tracking/';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'tracking_test', 'database.connections.tracking_test' => [
            'driver' => 'sqlite', 'database' => ':memory:',
        ]]);
        DB::statement('CREATE TABLE employee (id INTEGER, companyId INTEGER, name TEXT, status INTEGER, "delete" INTEGER)');
        DB::statement("INSERT INTO employee VALUES (1,1,'Local',1,0),(2,2,'Outside',1,0)");
        DB::statement('CREATE TABLE employeeregister (id INTEGER, employeeCode TEXT, employeeId INTEGER, companyId INTEGER, employeeSource TEXT, "delete" INTEGER)');
        DB::statement('CREATE TABLE attendance (id INTEGER, employeeId INTEGER, companyId INTEGER, employeeSource TEXT, date TEXT, checkIn TEXT, checkOut TEXT, "delete" INTEGER)');
        DB::table('attendance')->insert(['id'=>10,'employeeId'=>1,'companyId'=>1,'employeeSource'=>'employee',
            'date'=>today()->toDateString(),'checkIn'=>'08:00','delete'=>0]);
        (require database_path('migrations/2027_01_01_000001_create_employee_locations.php'))->up();
        $this->withSession(['company_id'=>1,'companyyearId'=>1,'employeeId'=>1,'roleId'=>18]);
        $this->withHeader('User-Agent','EVAutoBookAndroid/1');
    }

    public function test_access_is_scoped(): void
    {
        $this->getJson(self::ROOT.'employees')->assertOk()->assertJsonCount(1)->assertJsonPath('0.name','Local');
        $this->getJson(self::ROOT.'history/2')->assertNotFound();
        $this->withSession(['roleId'=>4])->getJson(self::ROOT.'history/1')->assertForbidden();
        $this->withHeader('User-Agent','Browser')->getJson(self::ROOT.'status')->assertNotFound();
    }

    public function test_tracking_is_bound_to_open_shift_and_session_owner(): void
    {
        $this->getJson(self::ROOT.'status')->assertJsonPath('shift','10');
        $data = ['latitude'=>22,'longitude'=>71,'accuracy'=>8,'shift'=>10,'employeeId'=>2];
        $this->postJson(self::ROOT.'record',['latitude'=>91]+$data)->assertStatus(422);
        $this->postJson(self::ROOT.'record',['shift'=>11]+$data)->assertForbidden();
        $this->postJson(self::ROOT.'record',$data)->assertOk();
        $this->postJson(self::ROOT.'record',$data)->assertOk();
        $this->getJson(self::ROOT.'history/1')->assertJsonCount(1);
        $this->travel(30)->minutes();
        DB::table('attendance')->update(['date'=>today()->toDateString()]);
        $this->postJson(self::ROOT.'record',$data)->assertOk();
        $this->getJson(self::ROOT.'history/1')->assertJsonCount(2);
        DB::table('attendance')->update(['checkOut'=>'18:00']);
        $this->postJson(self::ROOT.'record',$data)->assertForbidden();
    }

    public function test_only_hr_can_request_a_reminder_for_another_company_member(): void
    {
        DB::statement("INSERT INTO employee VALUES (3,1,'Member',1,0)");
        $this->postJson(self::ROOT.'remind/2')->assertNotFound();
        $this->postJson(self::ROOT.'remind/1')->assertJsonPath('queued',false);
        $this->postJson(self::ROOT.'remind/3')->assertJsonPath('queued',true);
        $this->postJson(self::ROOT.'remind/3')->assertJsonPath('queued',false);
        $this->postJson(self::ROOT.'reminders')->assertJsonPath('requested',false);
        $this->withSession(['roleId'=>4,'employeeId'=>3]);
        $this->postJson(self::ROOT.'remind/1')->assertForbidden();
        $this->postJson(self::ROOT.'reminders')->assertJsonPath('requested',true);
        $this->postJson(self::ROOT.'reminders')->assertJsonPath('requested',false);
    }
}

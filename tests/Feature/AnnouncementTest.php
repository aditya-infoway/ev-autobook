<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    private const HR = '/employee/hr/announcements';

    private const INBOX = '/employee/announcements';

    private array $values;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'ann_test', 'database.connections.ann_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true,
        ]]);
        Storage::fake('local');
        DB::statement('CREATE TABLE employee (id INTEGER, companyId INTEGER, name TEXT, "delete" INTEGER)');
        DB::statement("INSERT INTO employee VALUES (1,1,'HR',0),(2,1,'A',0),(3,1,'B',0),(4,2,'Other',0)");
        (require database_path('migrations/2027_01_01_000002_create_hr_announcements.php'))->up();
        $this->withSession(['employeeId' => 1, 'roleId' => 18, 'company_id' => 1, 'companyyearId' => 1]);
        $this->postJson(self::HR.'/category', ['name' => 'Events', 'active' => 1])->assertNoContent();
        $this->values = ['title' => 'Meeting', 'category_id' => 1, 'message' => 'Team meeting', 'publish_date' => today()->toDateString(), 'employees' => [2, 3]];
    }

    public function test_management_and_validation(): void
    {
        $this->postJson(self::HR.'/category', ['name' => 'Events', 'active' => 1])->assertUnprocessable();
        $this->postJson(self::HR.'/category/1', ['name' => 'Company', 'active' => 0])->assertNoContent();
        $this->postJson(self::HR, $this->values)->assertUnprocessable();
        $this->postJson(self::HR.'/category/1', ['name' => 'Company', 'active' => 1])->assertNoContent();
        $this->postJson(self::HR, ['employees' => [4]] + $this->values)->assertUnprocessable();
        $this->postJson(self::HR, $this->values)->assertNoContent();
        $this->getJson(self::HR.'/data')->assertJsonCount(2, 'data.0.employees');
        $this->deleteJson(self::HR.'/category/1')->assertUnprocessable();
        $this->postJson(self::HR.'/1', ['employees' => [2]] + $this->values)->assertNoContent();
        $this->getJson(self::HR.'/data')->assertJsonCount(1, 'data.0.employees');
        $this->withSession(['company_id' => 2, 'employeeId' => 4])->deleteJson(self::HR.'/1')->assertNotFound();
        $this->withSession(['company_id' => 1, 'employeeId' => 1])->deleteJson(self::HR.'/1')->assertNoContent();
        $this->deleteJson(self::HR.'/category/1')->assertNoContent();
    }

    public function test_scheduled_media_only_visible_to_recipients(): void
    {
        $pdf = fn () => UploadedFile::fake()->createWithContent('meeting.pdf', "%PDF-1.4\n%%EOF");
        $this->post(self::HR, ['publish_date' => today()->addDay()->toDateString(), 'media' => [$pdf(), $pdf()]] + $this->values,
            ['Accept' => 'application/json'])->assertNoContent();
        $this->getJson(self::HR.'/data')->assertJsonCount(2, 'data.0.media');
        $this->withSession(['employeeId' => 2, 'roleId' => 4])->getJson(self::INBOX.'/data')->assertJsonCount(0, 'data');
        $this->get(self::INBOX.'/media/1')->assertNotFound();
        $this->getJson(self::HR.'/data')->assertForbidden();
        $this->travel(1)->days();
        $this->getJson(self::INBOX.'/data')->assertJsonCount(1, 'data')->assertJsonMissingPath('data.0.employees');
        $this->get(self::INBOX.'/media/1')->assertOk();
        $this->get(self::INBOX.'/media/2?download=1')->assertDownload('meeting.pdf');
        $this->withSession(['employeeId' => 1])->get(self::INBOX.'/media/1')->assertNotFound();
    }
}

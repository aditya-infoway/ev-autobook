<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HrDocumentTest extends TestCase
{
    private const ROOT = '/employee/hr/document-center';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'docs', 'database.connections.docs' => ['driver' => 'sqlite', 'database' => ':memory:']]);
        DB::statement('CREATE TABLE employee (id INTEGER, companyId INTEGER, name TEXT, "delete" INTEGER, roleId INTEGER, joiningDate TEXT, departmentType TEXT)');
        DB::statement("INSERT INTO employee VALUES (1,1,'Person A',0,4,null,'Sales'),(2,2,'Person B',0,4,null,'Sales')");
        DB::statement('CREATE TABLE role (id INTEGER, roleName TEXT)');
        DB::statement('CREATE TABLE employeeregister (id INTEGER, companyId INTEGER, employeeId INTEGER, employeeSource TEXT, "delete" INTEGER, designation TEXT, employeeCode TEXT, bankName TEXT, accountNumber TEXT, branchLocation TEXT, joiningDate TEXT)');
        DB::statement("INSERT INTO employeeregister VALUES (1,1,1,'employee',0,'Manager','E01','Bank','12345678','HQ',null)");
        DB::statement('CREATE TABLE employeesalaryrecords (companyId INTEGER,employeeId INTEGER,employeeSource TEXT,"delete" INTEGER,date TEXT,calculationStatus TEXT,payableDays NUMERIC,earnedSalary NUMERIC,overtimePay NUMERIC,latePenalty NUMERIC)');
        DB::statement("INSERT INTO employeesalaryrecords VALUES
            (1,1,'employee',0,'2026-11-01','Finalized',1,500,40,5),
            (1,1,'employee',0,'2026-11-02','Pending',1,900,0,0),
            (1,1,'employee',0,'2026-12-01','Finalized',1,900,0,0),
            (2,1,'employee',0,'2026-11-01','Finalized',1,900,0,0)");
        (require database_path('migrations/2027_01_02_000001_create_hr_documents.php'))->up();
        (require database_path('migrations/2027_01_02_000002_create_hr_document_categories.php'))->up();
        $this->withSession(['company_id' => 1, 'employeeId' => 1, 'companyyearId' => 1, 'roleId' => 18]);
    }

    private function payload(): array
    {
        return ['kind' => 'salary', 'is_template' => false, 'employee_id' => 1, 'period' => '2026-11', 'title' => 'Salary Slip',
            'body' => json_encode([['insert' => 'Dear '], ['insert' => '{{employee}}', 'attributes' => ['bold' => true]], ['insert' => "\n"]]),
            'content' => ['fields' => ['company' => 'Example', 'employee' => 'Person A', 'account' => '1234'],
                'style' => ['font' => 'Arial'], 'extra' => [['label' => 'Private', 'value' => 'Note']],
                'earnings' => [['label' => 'Basic', 'value' => '500.25']], 'deductions' => []]];
    }

    public function test_profile_mask_and_period(): void
    {
        $this->getJson(self::ROOT.'/profile/1?period=2026-11')->assertOk()->assertJsonPath('pay.records', 1)
            ->assertJsonPath('pay.earned', 500)->assertJsonPath('fields.account', '**** 5678');
        $this->getJson(self::ROOT.'/profile/2?period=2026-11')->assertNotFound();
        $this->withSession(['roleId' => 4])->getJson(self::ROOT.'/data')->assertForbidden();
    }

    public function test_save_edit_and_delete(): void
    {
        $payload = $this->payload();
        $this->postJson(self::ROOT, $payload)->assertOk()->assertJsonPath('revision', 1);
        $this->getJson(self::ROOT.'/1')->assertOk()->assertJsonPath('content.ops.0.insert', 'Dear ')
            ->assertJsonPath('content.ops.2.insert', "\n")->assertJsonPath('content.earnings.0.value', '500.25');
        $this->postJson(self::ROOT.'/1', ['revision' => 1] + $payload)->assertJsonPath('revision', 2);
        $this->postJson(self::ROOT.'/1', ['revision' => 1] + $payload)->assertStatus(409);
        $this->withSession(['company_id' => 2])->getJson(self::ROOT.'/1')->assertNotFound();
        $this->deleteJson(self::ROOT.'/1', ['revision' => 2])->assertStatus(409);
        $this->withSession(['company_id' => 1])->deleteJson(self::ROOT.'/1', ['revision' => 2])->assertNoContent();
    }

    public function test_reusable_templates_and_invalid_data(): void
    {
        $payload = $this->payload();
        $this->postJson(self::ROOT, ['employee_id' => 2] + $payload)->assertUnprocessable();
        $this->postJson(self::ROOT, ['is_template' => true] + $payload)->assertOk();
        $this->getJson(self::ROOT.'/1')->assertJsonPath('employee_id', null)
            ->assertJsonMissingPath('content.fields.account')->assertJsonPath('content.extra.0.value', '')
            ->assertJsonPath('content.earnings.0.value', '0');
        $payload['content']['earnings'][0]['value'] = '-1';
        $this->postJson(self::ROOT, $payload)->assertUnprocessable();
    }

    public function test_block_layout_round_trip_and_validation(): void
    {
        $payload = $this->payload();
        $payload['is_template'] = true;
        $layout = [
            ['type' => 'h1', 'text' => 'Salary for {{employee}}', 'font' => 'Playfair Display', 'tracking' => '1.5', 'leading' => '1.75', 'transform' => 'uppercase', 'width' => 50, 'size' => 24, 'bold' => true, 'color' => '#003399'],
            ['type' => 'table', 'width' => 50, 'cells' => [['Label', 'Amount'], ['Net', '{{net}}']]],
            ['type' => 'image', 'width' => 100, 'src' => 'data:image/webp;base64,UklGRg==', 'aspect' => '16:9', 'opacity' => 80, 'corners' => 12, 'fit' => 'contain', 'position' => 'center'],
            ['type' => 'pay', 'width' => 100],
        ];
        $payload['content']['layout'] = $layout;
        $this->postJson(self::ROOT, $payload)->assertOk();
        $this->getJson(self::ROOT.'/1')->assertJsonPath('content.layout', $layout);
        $payload['content']['layout'][0]['type'] = 'script';
        $payload['content']['layout'][2]['src'] = 'https://example.com/image';
        $this->postJson(self::ROOT, $payload)->assertUnprocessable()->assertJsonValidationErrors(['content.layout.0.type', 'content.layout.2.src']);
    }

    public function test_removed_fields_stay_out_of_saved_content(): void
    {
        $payload = $this->payload();
        $payload['content']['removed'] = ['account', 'date'];
        $this->postJson(self::ROOT, $payload)->assertOk();
        $this->getJson(self::ROOT.'/1')->assertJsonPath('content.removed', ['account', 'date'])->assertJsonMissingPath('content.fields.account');
        $payload['content']['removed'] = ['unknown'];
        $this->postJson(self::ROOT, $payload)->assertUnprocessable();
    }

    public function test_document_categories_are_scoped_and_required_for_letters(): void
    {
        $url = self::ROOT.'/categories';
        $category = ['name' => 'Recruitment', 'status' => 1];
        $this->postJson($url, $category)->assertNoContent();
        $this->postJson($url, $category)->assertUnprocessable();
        $this->getJson($url.'/data')->assertJsonPath('data.0.name', 'Recruitment');
        $letter = array_replace($this->payload(), ['kind' => 'letter', 'period' => null]);
        $this->postJson(self::ROOT, $letter)->assertJsonValidationErrors('category_id');
        $letter['category_id'] = 1;
        $letter['content']['format'] = 5;
        $this->postJson(self::ROOT, $letter)->assertOk();
        $this->postJson(self::ROOT, $this->payload())->assertOk();
        $this->getJson(self::ROOT.'/data?kind=letter')->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'Recruitment');
        $this->getJson(self::ROOT.'/data?kind=salary')->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.kind', 'salary');
        $this->getJson(self::ROOT.'/1')->assertJsonPath('content.format', 5);
        $this->withSession(['company_id' => 2])->postJson($url, ['id' => 1] + $category)->assertNotFound();
        $this->postJson(self::ROOT, $letter)->assertJsonValidationErrors('category_id');
        $this->withSession(['company_id' => 1])->postJson($url, ['id' => 1, 'status' => 0] + $category)->assertNoContent();
        $this->postJson(self::ROOT, $letter)->assertJsonValidationErrors('category_id');
    }
}

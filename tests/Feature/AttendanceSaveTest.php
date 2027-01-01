<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AttendanceSaveTest extends TestCase
{
    public function test_employee_photo_attendance_and_duplicate_guard(): void
    {
        config(['database.default'=>'attendance_test','database.connections.attendance_test'=>[
            'driver'=>'sqlite','database'=>':memory:',
        ]]);
        DB::statement('CREATE TABLE employee (id INTEGER, companyId INTEGER, status INTEGER, "delete" INTEGER)');
        DB::statement('INSERT INTO employee VALUES (1,1,1,0)');
        DB::statement('CREATE TABLE attendance (id INTEGER PRIMARY KEY, companyId, employeeId, employeeSource, date,
            branchId, createdBy, createdType, "delete", checkIn, checkInPhoto, checkInLocation, checkInLat, checkInLng,
            checkOut, checkOutPhoto, checkOutLocation, checkOutLat, checkOutLng, status, created, updated)');
        $this->withSession(['company_id'=>1,'companyyearId'=>1,'employeeId'=>1,'branch_id'=>1]);
        $paths = [];
        try {
            foreach (['checkIn','checkIn','checkOut'] as $i=>$type) {
                $photo = UploadedFile::fake()->createWithContent('photo.png', base64_decode(
                    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
                $paths[] = public_path('upload/attendance/'.$photo->hashName());
                $response = $this->post('/employee/attendance/store', [
                    '_type'=>$type, $type.'Photo'=>$photo, $type.'Lat'=>'22.123456',
                    $type.'Lng'=>'72.123456', $type.'Location'=>'Test',
                ], ['Accept'=>'application/json']);
                $response->assertStatus($i===1 ? 422 : 204);
                $this->assertDatabaseCount('attendance',1);
                $this->assertNotNull(DB::table('attendance')->value($type));
            }
            $this->assertSame('Checked Out', DB::table('attendance')->value('status'));
        } finally {
            foreach ($paths as $path) {
                if (is_file($path)) unlink($path);
            }
        }
    }
}
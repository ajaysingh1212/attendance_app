<?php

namespace Tests\Feature;

use App\Http\Middleware\AuthGates;
use App\Models\AttendanceDetail;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InactiveEmployeeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $this->withoutMiddleware(AuthGates::class);
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email'); $t->string('password');
            $t->rememberToken(); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('employees', function (Blueprint $t) {
            $t->id(); $t->integer('user_id')->nullable(); $t->string('status')->nullable(); $t->timestamps();
        });
        Schema::create('attendance_details', function (Blueprint $t) {
            $t->id(); $t->integer('user_id')->nullable(); $t->integer('employee_id')->nullable();
            $t->string('status')->nullable(); $t->timestamps(); $t->softDeletes();
        });
        Route::middleware(['web', 'auth'])->get('/_test/employment', fn () => response('Allowed'));
        Route::middleware(['api', 'auth:sanctum'])->get('/_test/employment-api', fn () => response('Allowed'));
    }

    protected function tearDown(): void
    {
        DB::disconnect('sqlite');
        parent::tearDown();
    }

    private function employee(string $status): User
    {
        $id = DB::table('users')->insertGetId([
            'name' => 'Employee', 'email' => strtolower($status).'@example.com',
            'password' => Hash::make('password123'),
        ]);
        DB::table('employees')->insert(['user_id' => $id, 'status' => $status]);
        return User::findOrFail($id);
    }

    public function test_inactive_employees_cannot_log_in_on_web_or_api(): void
    {
        foreach (['Resigned', 'Terminated', 'Suspended'] as $status) {
            $user = $this->employee($status);
            $credentials = ['email' => $user->email, 'password' => 'password123'];
            $this->post('/login', $credentials)->assertSessionHasErrors('email');
            $this->assertGuest();
            $this->postJson('/api/v1/login', $credentials)->assertForbidden();
            $this->assertGuest();
        }
    }

    public function test_active_employee_can_log_in_and_only_active_employees_are_selectable(): void
    {
        $active = $this->employee('Active');
        $this->employee('Resigned');
        $this->employee('Terminated');
        $this->assertSame([$active->id], User::activeEmployees()->pluck('id')->all());
        $this->post('/login', ['email' => $active->email, 'password' => 'password123'])->assertRedirect();
        $this->assertAuthenticatedAs($active);
    }

    public function test_existing_session_loses_access_after_status_changes(): void
    {
        $user = $this->employee('Active');
        $this->actingAs($user)->get('/_test/employment')->assertOk();
        DB::table('employees')->where('user_id', $user->id)->update(['status' => 'Terminated']);
        $this->get('/_test/employment')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_existing_api_authentication_is_blocked_for_inactive_employees(): void
    {
        $user = $this->employee('Resigned');
        \Laravel\Sanctum\Sanctum::actingAs($user);
        $this->getJson('/_test/employment-api')->assertForbidden();
    }

    public function test_attendance_writes_are_blocked_for_both_employee_and_legacy_user_links(): void
    {
        foreach (['Resigned', 'Terminated', 'Suspended'] as $status) {
            $user = $this->employee($status);
            foreach ([['user_id' => $user->id], ['employee_id' => $user->employee->id]] as $link) {
                try {
                    AttendanceDetail::create($link + ['status' => 'present']);
                    $this->fail('Inactive employee attendance was allowed.');
                } catch (ValidationException $e) {
                    $this->assertArrayHasKey('user_id', $e->errors());
                }
            }
        }
        $this->assertSame(0, AttendanceDetail::count());
    }
}

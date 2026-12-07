<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;

class LocatorController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $employeeDirectory = Employee::query()
            ->with('user.media')
            ->get(['id', 'user_id', 'employee_code', 'full_name'])
            ->mapWithKeys(function (Employee $employee) {
                $code = trim((string) $employee->employee_code);
                if ($code === '' && $employee->user_id) {
                    return [];
                }

                return [
                    ($code !== '' ? strtoupper($code) : 'EMPLOYEE_' . $employee->getKey()) => [
                        'name' => $employee->full_name ?: $employee->user?->name,
                        'code' => $code !== '' ? $employee->employee_code : null,
                        'image' => $employee->user?->getFirstMediaUrl('image') ?: null,
                    ],
                ];
            })
            ->all();

        User::query()
            ->with(['employee', 'media'])
            ->get(['id', 'name'])
            ->each(function (User $user) use (&$employeeDirectory) {
                $code = trim((string) $user->employee?->employee_code);
                $employeeDirectory[$code !== '' ? strtoupper($code) : 'USER_' . $user->getKey()] = [
                    'name' => $user->employee?->full_name ?: $user->name,
                    'code' => $code !== '' ? $user->employee->employee_code : null,
                    'image' => $user->getFirstMediaUrl('image') ?: null,
                ];
            });

        return view('admin.locator.index', [
            'firebaseConfig' => [
                'apiKey' => config('services.firebase.api_key'),
                'authDomain' => config('services.firebase.auth_domain'),
                'databaseURL' => config('services.firebase.database_url'),
                'projectId' => config('services.firebase.project_id'),
                'storageBucket' => config('services.firebase.storage_bucket'),
                'messagingSenderId' => config('services.firebase.messaging_sender_id'),
                'measurementId' => config('services.firebase.measurement_id'),
                'appId' => config('services.firebase.app_id'),
            ],
            'employeeDirectory' => $employeeDirectory,
            'mapsKey' => config('services.google_maps.key'),
            'timezone' => config('app.timezone'),
        ]);
    }
}

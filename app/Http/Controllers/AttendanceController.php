<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AttendanceService;
use App\Models\User;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function scan(Request $request)
    {
        $userId = $request->query('user_id');

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'Invalid QR or user not found'], 404);
        }

        $data = [
            'user_id' => $userId,
            'status' => 'present',
            'created_at' => now(),
        ];

        $this->attendanceService->markAttendance($data);

    return response("Attendance marked present successfully", 200)
             ->header('Content-Type', 'text/plain');
            
    }
}

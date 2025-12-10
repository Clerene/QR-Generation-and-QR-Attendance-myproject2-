<?php

namespace App\Services;

use App\Repositories\AttendanceRepository;

class AttendanceService {
    
    protected $attendanceRepo;

    public function __construct(AttendanceRepository $attendanceRepo) {
        $this->attendanceRepo = $attendanceRepo;
    }

    public function markAttendance(Array $data) {
        return $this->attendanceRepo->create($data);
    }
}
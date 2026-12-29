<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course.department'])->latest()->get();
        return view('reports.index', compact('enrollments'));
    }

    public function exportCsv(): StreamedResponse
    {
        $enrollments = Enrollment::with(['student', 'course.department'])->latest()->get();

        return response()->streamDownload(function () use ($enrollments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student Code', 'Student Name', 'Course Code', 'Course Title', 'Department', 'Credits', 'Status', 'Grade', 'Enrolled At']);
            foreach ($enrollments as $e) {
                fputcsv($handle, [
                    $e->student->student_code,
                    $e->student->name,
                    $e->course->code,
                    $e->course->title,
                    $e->course->department->name,
                    $e->course->credits,
                    $e->status,
                    $e->grade ?? '-',
                    $e->enrolled_at,
                ]);
            }
            fclose($handle);
        }, 'enrollment-report-' . now()->format('Y-m-d') . '.csv');
    }
}

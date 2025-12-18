<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Program;
use App\Models\Minute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AjaxController extends Controller
{
    /**
     * جلب الكليات حسب الجامعة مع Caching لمدة 10 دقائق.
     */
    public function getFaculties(int $university_id)
    {
        try {
            $faculties = Cache::remember("faculties_{$university_id}", 600, function() use ($university_id) {
                return Faculty::where('university_id', $university_id)
                    ->orderBy('name_ar', 'asc')
                    ->get(['id', 'name_ar']);
            });

            return response()->json([
                'status' => 'success',
                'data' => $faculties
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء جلب الكليات.'
            ], 500);
        }
    }

    /**
     * جلب البرامج حسب الكلية مع Caching لمدة 10 دقائق.
     */
    public function getPrograms(int $faculty_id)
    {
        try {
            $programs = Cache::remember("programs_{$faculty_id}", 600, function() use ($faculty_id) {
                return Program::where('faculty_id', $faculty_id)
                    ->orderBy('name_ar', 'asc')
                    ->get(['id', 'name_ar']);
            });

            return response()->json([
                'status' => 'success',
                'data' => $programs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء جلب البرامج.'
            ], 500);
        }
    }

    /**
     * جلب المذكرات حسب البرنامج مع Caching لمدة 10 دقائق.
     */
    public function getMinutes(int $program_id)
    {
        try {
            $minutes = Cache::remember("minutes_{$program_id}", 600, function() use ($program_id) {
                return Minute::where('program_id', $program_id)
                    ->orderBy('meeting_date', 'desc')
                    ->get(['id', 'title', 'meeting_date', 'minute_id', 'incoming_id', 'entity', 'file_path']);
            });

            return response()->json([
                'status' => 'success',
                'data' => $minutes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء جلب المذكرات.'
            ], 500);
        }
    }
}

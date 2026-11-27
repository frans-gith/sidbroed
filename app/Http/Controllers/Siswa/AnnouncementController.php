<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AnnouncementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PENGUMUMAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = DB::table('announcements')
            ->leftJoin('users', 'users.id', '=', 'announcements.created_by')
            ->select(
                'announcements.*',
                'users.name as creator_name'
            )
            ->where('announcements.is_published', true)
            ->where(function ($q) {
                $q->whereNull('announcements.published_at')
                    ->orWhere(
                        'announcements.published_at',
                        '<=',
                        now()
                    );
            })
            ->where(function ($q) {
                $q->whereNull('announcements.audience')
                    ->orWhereIn('announcements.audience', [
                        'all',
                        'siswa'
                    ]);
            });

        // Pencarian pengumuman
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('announcements.title', 'like', "%{$search}%")
                    ->orWhere('announcements.content', 'like', "%{$search}%");
            });
        }

        $announcements = $query
            ->orderByDesc('announcements.published_at')
            ->orderByDesc('announcements.created_at')
            ->paginate(8)
            ->withQueryString();

        return view(
            'siswa.announcements.index',
            compact('announcements')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGUMUMAN
    |--------------------------------------------------------------------------
    */

    public function show($slug)
    {
        $announcement = DB::table('announcements')
            ->leftJoin('users', 'users.id', '=', 'announcements.created_by')
            ->select(
                'announcements.*',
                'users.name as creator_name'
            )
            ->where('announcements.slug', $slug)
            ->where('announcements.is_published', true)
            ->where(function ($q) {
                $q->whereNull('announcements.published_at')
                    ->orWhere(
                        'announcements.published_at',
                        '<=',
                        now()
                    );
            })
            ->where(function ($q) {
                $q->whereNull('announcements.audience')
                    ->orWhereIn('announcements.audience', [
                        'all',
                        'siswa'
                    ]);
            })
            ->first();

        abort_if(!$announcement, 404);

        return view(
            'siswa.announcements.show',
            compact('announcement')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | KALENDER AKADEMIK
    |--------------------------------------------------------------------------
    */

    public function calendar(Request $request)
    {
        // Tahun ajaran aktif
        $academicYear = DB::table('academic_years')
            ->where('is_active', true)
            ->first();

        // Semester
        $semesters = collect();

        if (Schema::hasTable('semesters')) {
            $semesterQuery = DB::table('semesters');

            if ($academicYear) {
                $semesterQuery->where(
                    'academic_year_id',
                    $academicYear->id
                );
            }

            $semesters = $semesterQuery
                ->orderBy('semester_number')
                ->get();
        }

        // Bulan dan tahun kalender
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        // Validasi bulan dan tahun
        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $firstDay = Carbon::create($year, $month, 1)->startOfDay();
        $lastDay = $firstDay->copy()->endOfMonth()->endOfDay();

        // Ambil kegiatan kalender
        $calendarEvents = collect();

        if (Schema::hasTable('school_events')) {
            $calendarEvents = DB::table('school_events')
                ->where('is_published', true)
                ->where(function ($q) {
                    $q->whereNull('audience')
                        ->orWhereIn('audience', [
                            'all',
                            'siswa'
                        ]);
                })
                ->whereNotNull('start_at')
                ->whereDate('start_at', '<=', $lastDay)
                ->where(function ($q) use ($firstDay) {
                    $q->whereNull('end_at')
                        ->orWhereDate('end_at', '>=', $firstDay);
                })
                ->orderBy('start_at')
                ->get()
                ->groupBy(function ($event) {
                    return Carbon::parse($event->start_at)
                        ->format('Y-m-d');
                });
        }

        // Daftar seluruh event dalam bulan tersebut
        $events = collect();

        if (Schema::hasTable('school_events')) {
            $events = DB::table('school_events')
                ->where('is_published', true)
                ->where(function ($q) {
                    $q->whereNull('audience')
                        ->orWhereIn('audience', [
                            'all',
                            'siswa'
                        ]);
                })
                ->whereNotNull('start_at')
                ->whereDate('start_at', '<=', $lastDay)
                ->where(function ($q) use ($firstDay) {
                    $q->whereNull('end_at')
                        ->orWhereDate('end_at', '>=', $firstDay);
                })
                ->orderBy('start_at')
                ->get();
        }

        return view('siswa.calendar.index', compact(
            'academicYear',
            'semesters',
            'month',
            'year',
            'calendarEvents',
            'events'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | AGENDA SEKOLAH
    |--------------------------------------------------------------------------
    */

    public function agenda(Request $request)
    {
        $events = collect();

        if (Schema::hasTable('school_events')) {

            $query = DB::table('school_events')
                ->where('is_published', true)
                ->where(function ($q) {
                    $q->whereNull('audience')
                        ->orWhereIn('audience', [
                            'all',
                            'siswa'
                        ]);
                });

            $status = $request->get('status', 'all');

            $today = now();

            // Agenda akan datang
            if ($status === 'upcoming') {
                $query->whereNotNull('start_at')
                    ->where('start_at', '>', $today);
            }

            // Agenda sedang berlangsung
            elseif ($status === 'ongoing') {
                $query->whereNotNull('start_at')
                    ->where('start_at', '<=', $today)
                    ->where(function ($q) use ($today) {
                        $q->whereNull('end_at')
                            ->orWhere('end_at', '>=', $today);
                    });
            }

            // Agenda selesai
            elseif ($status === 'finished') {
                $query->whereNotNull('end_at')
                    ->where('end_at', '<', $today);
            }

            // Semua agenda
            $events = $query
                ->orderByRaw('start_at IS NULL')
                ->orderBy('start_at')
                ->paginate(9)
                ->withQueryString();
        }

        return view(
            'siswa.agenda.index',
            compact('events')
        );
    }
}
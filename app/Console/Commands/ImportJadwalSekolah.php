<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportJadwalSekolah extends Command
{
    protected $signature = 'sidbroed:import-jadwal
                            {--dry-run : Validasi tanpa menyimpan data}';

    protected $description = 'Impor jadwal mengajar SIDBROED dari CSV';

    public function handle()
    {
        $path = storage_path('app/imports/jadwal-guru.csv');

        if (!is_file($path)) {
            $this->error("File tidak ditemukan: {$path}");
            return self::FAILURE;
        }

        $year = DB::table('academic_years')
            ->where('is_active', 1)
            ->first();

        if (!$year) {
            $this->error('Tahun ajaran aktif tidak ditemukan.');
            return self::FAILURE;
        }

        $normalize = fn ($value) => preg_replace(
            '/[^A-Z0-9]/',
            '',
            Str::ascii(Str::upper(trim((string) $value)))
        );

        $classes = DB::table('class_rooms')->get()
            ->keyBy(fn ($item) => $normalize($item->name));

        $subjects = DB::table('subjects')->get()
            ->keyBy(fn ($item) => $normalize($item->name));

        $teachers = DB::table('teachers')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->select('teachers.id', 'users.name')
            ->get();

        $teacherMap = [];

        foreach ($teachers as $teacher) {
            $key = $normalize($teacher->name);

            if (isset($teacherMap[$key])) {
                $this->error("Nama guru duplikat di database: {$teacher->name}");
                return self::FAILURE;
            }

            $teacherMap[$key] = $teacher->id;
        }

        $days = [
            'SENIN' => 1,
            'SELASA' => 2,
            'RABU' => 3,
            'KAMIS' => 4,
            'JUMAT' => 5,
        ];

        $handle = fopen($path, 'r');

        if (!$handle) {
            $this->error('File CSV tidak dapat dibuka.');
            return self::FAILURE;
        }

        $header = fgetcsv($handle, 0, ',', '"', '');

        if (!$header || count($header) < 7) {
            fclose($handle);
            $this->error('Header CSV tidak sesuai format.');
            return self::FAILURE;
        }

        $rows = [];
        $errors = [];
        $line = 1;

        while (($data = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $line++;

            if (count($data) < 7) {
                $errors[] = "Baris {$line}: kolom tidak lengkap.";
                continue;
            }

            [
                $day,
                $period,
                $start,
                $end,
                $className,
                $teacherName,
                $subjectName
            ] = array_map(
                fn ($value) => trim((string) $value),
                array_slice($data, 0, 7)
            );

            if (
                $day === '' &&
                $period === '' &&
                $start === '' &&
                $end === '' &&
                $className === '' &&
                $teacherName === '' &&
                $subjectName === ''
            ) {
                continue;
            }

            $dayKey = $normalize($day);
            $teacherKey = $normalize($teacherName);
            $classKey = $normalize($className);
            $subjectKey = $normalize($subjectName);

            $teacherId = $teacherMap[$teacherKey] ?? null;
            $class = $classes[$classKey] ?? null;
            $subject = $subjects[$subjectKey] ?? null;
            $dayNumber = $days[$dayKey] ?? null;

            if (!$teacherId || !$class || !$subject || !$dayNumber) {
                $errors[] = "Baris {$line}: "
                    . "guru={$teacherName}, "
                    . "kelas={$className}, "
                    . "mapel={$subjectName}, "
                    . "hari={$day}";
                continue;
            }

            if (
                !preg_match('/^\d{2}:\d{2}$/', $start) ||
                !preg_match('/^\d{2}:\d{2}$/', $end) ||
                $start >= $end
            ) {
                $errors[] = "Baris {$line}: waktu tidak valid ({$start}-{$end}).";
                continue;
            }

            $rows[] = [
                'teacher_id' => $teacherId,
                'teacher_name' => $teacherName,
                'subject_id' => $subject->id,
                'subject_name' => $subjectName,
                'class_room_id' => $class->id,
                'class_name' => $className,
                'academic_year_id' => $year->id,
                'day_of_week' => $dayNumber,
                'period' => $period,
                'start_time' => $start,
                'end_time' => $end,
            ];
        }

        fclose($handle);

        // Periksa bentrok waktu guru dan kelas.
        $occupancy = [];

        foreach ($rows as $index => $row) {
            $checks = [
                'guru:' . $row['teacher_id'] . ':' . $row['day_of_week'],
                'kelas:' . $row['class_room_id'] . ':' . $row['day_of_week'],
            ];

            foreach ($checks as $key) {
                foreach ($occupancy[$key] ?? [] as $previous) {
                    if (
                        $row['start_time'] < $previous['end_time'] &&
                        $row['end_time'] > $previous['start_time']
                    ) {
                        $errors[] = "Bentrok jadwal: {$key}, "
                            . "{$row['start_time']}-{$row['end_time']} "
                            . "dengan baris CSV {$previous['line']}.";
                    }
                }

                $occupancy[$key][] = [
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'line' => $index + 2,
                ];
            }
        }

        $this->newLine();
        $this->info("Tahun ajaran: {$year->name}");
        $this->info('Total jadwal valid: ' . count($rows));
        $this->info('Jumlah guru: ' . collect($rows)->pluck('teacher_id')->unique()->count());
        $this->info('Jumlah kelas: ' . collect($rows)->pluck('class_room_id')->unique()->count());
        $this->info('Jumlah mata pelajaran: ' . collect($rows)->pluck('subject_id')->unique()->count());
        $this->info('Jumlah error: ' . count($errors));

        if ($errors) {
            $this->newLine();
            foreach (array_slice($errors, 0, 40) as $error) {
                $this->error($error);
            }

            $this->error('IMPOR DIBATALKAN. Database tidak diubah.');
            return self::FAILURE;
        }

        if (!$rows) {
            $this->error('Tidak ada jadwal untuk diimpor.');
            return self::FAILURE;
        }

        if ($this->option('dry-run')) {
            $this->newLine();
            $this->info('DRY RUN BERHASIL.');
            $this->info('Semua jadwal lolos validasi. Belum ada data yang disimpan.');
            $this->info('Jalankan tanpa --dry-run untuk melakukan impor.');
            return self::SUCCESS;
        }

        $result = DB::transaction(function () use ($rows, $year) {
            $assignments = [];
            $newAssignments = 0;
            $newSchedules = 0;
            $skippedSchedules = 0;
            $now = now();

            foreach ($rows as $row) {
                $key = implode('-', [
                    $row['teacher_id'],
                    $row['subject_id'],
                    $row['class_room_id'],
                    $year->id,
                ]);

                if (!isset($assignments[$key])) {
                    $assignment = DB::table('teacher_subjects')
                        ->where('teacher_id', $row['teacher_id'])
                        ->where('subject_id', $row['subject_id'])
                        ->where('class_room_id', $row['class_room_id'])
                        ->where('academic_year_id', $year->id)
                        ->whereNull('semester_id')
                        ->first();

                    if ($assignment) {
                        $assignmentId = $assignment->id;
                    } else {
                        $assignmentId = DB::table('teacher_subjects')
                            ->insertGetId([
                                'teacher_id' => $row['teacher_id'],
                                'subject_id' => $row['subject_id'],
                                'class_room_id' => $row['class_room_id'],
                                'academic_year_id' => $year->id,
                                'semester_id' => null,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);

                        $newAssignments++;
                    }

                    $assignments[$key] = $assignmentId;
                }

                $assignmentId = $assignments[$key];

                $exists = DB::table('schedules')
                    ->where('teacher_subject_id', $assignmentId)
                    ->where('day_of_week', $row['day_of_week'])
                    ->where('start_time', $row['start_time'])
                    ->where('end_time', $row['end_time'])
                    ->where('effective_from', '2026-07-20')
                    ->exists();

                if ($exists) {
                    $skippedSchedules++;
                    continue;
                }

                DB::table('schedules')->insert([
                    'teacher_subject_id' => $assignmentId,
                    'day_of_week' => $row['day_of_week'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'room' => null,
                    'notes' => 'Diimpor dari jadwal mengajar tahun ajaran 2026/2027.',
                    'effective_from' => '2026-07-20',
                    'effective_until' => null,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $newSchedules++;
            }

            return [
                'assignments' => $newAssignments,
                'schedules' => $newSchedules,
                'skipped' => $skippedSchedules,
            ];
        });

        $this->newLine();
        $this->info('IMPOR BERHASIL.');
        $this->info('Penugasan guru-mapel-kelas baru: ' . $result['assignments']);
        $this->info('Jadwal baru: ' . $result['schedules']);
        $this->info('Jadwal dilewati karena sudah ada: ' . $result['skipped']);
        $this->info('Total penugasan di database: ' . DB::table('teacher_subjects')->count());
        $this->info('Total jadwal di database: ' . DB::table('schedules')->count());

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Throwable;

class ImportSidbroedAccounts extends Command
{
    protected $signature = 'sidbroed:import-accounts {file}';

    protected $description = 'Import akun siswa, guru, dan admin dari Excel SIDBROED';

    private array $errors = [];

    public function handle(): int
    {
        $file = $this->argument('file');

        if (!is_file($file)) {
            $file = storage_path('app/' . ltrim($file, '/\\'));
        }

        if (!is_file($file)) {
            $this->error('File Excel tidak ditemukan: ' . $file);
            return self::FAILURE;
        }

        try {
            $spreadsheet = IOFactory::load($file);

            $this->info('Memulai impor akun SIDBROED...');
            $this->newLine();

            $results = [];

            $results['siswa'] = $this->importSheet(
                $spreadsheet->getSheetByName('Siswa'),
                'siswa',
                'NIPD'
            );

            $results['guru'] = $this->importSheet(
                $spreadsheet->getSheetByName('Guru'),
                'guru',
                'NUPTK'
            );

            $results['admin'] = $this->importAdmin(
                $spreadsheet->getSheetByName('Sheet1')
            );

            $this->newLine();

            $this->table(
                ['Role', 'Total', 'Berhasil', 'Gagal'],
                [
                    [
                        'Siswa',
                        $results['siswa']['total'],
                        $results['siswa']['success'],
                        $results['siswa']['failed'],
                    ],
                    [
                        'Guru',
                        $results['guru']['total'],
                        $results['guru']['success'],
                        $results['guru']['failed'],
                    ],
                    [
                        'Admin',
                        $results['admin']['total'],
                        $results['admin']['success'],
                        $results['admin']['failed'],
                    ],
                ]
            );

            if (count($this->errors)) {
                $this->newLine();
                $this->warn('Beberapa akun gagal diimpor:');

                foreach (array_slice($this->errors, 0, 30) as $error) {
                    $this->line('- ' . $error);
                }

                if (count($this->errors) > 30) {
                    $this->line('Dan ' . (count($this->errors) - 30) . ' error lainnya.');
                }
            }

            $totalFailed = array_sum(array_column($results, 'failed'));

            $this->newLine();

            if ($totalFailed === 0) {
                $this->info('Semua akun berhasil diproses.');
            } else {
                $this->warn('Impor selesai, tetapi terdapat akun yang gagal.');
            }

            return $totalFailed === 0
                ? self::SUCCESS
                : self::FAILURE;

        } catch (Throwable $e) {
            $this->error('Impor gagal: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function importSheet(
        $sheet,
        string $role,
        string $usernameHeader
    ): array {
        if (!$sheet) {
            $this->errors[] = "Sheet untuk {$role} tidak ditemukan.";

            return [
                'total' => 0,
                'success' => 0,
                'failed' => 0,
            ];
        }

        $headerRow = 4;
        $headers = [];

        for ($column = 1; $column <= 6; $column++) {
            $value = $this->cellText($sheet, $headerRow, $column);

            if ($value !== '') {
                $headers[strtoupper($value)] = $column;
            }
        }

        $required = [
            'NAMA',
            'EMAIL',
            'PASSWORD',
            'ROLE',
            strtoupper($usernameHeader),
        ];

        foreach ($required as $header) {
            if (!isset($headers[$header])) {
                throw new \RuntimeException(
                    "Kolom {$header} tidak ditemukan pada sheet {$sheet->getTitle()}."
                );
            }
        }

        $total = 0;
        $success = 0;
        $failed = 0;

        for ($row = 5; $row <= $sheet->getHighestDataRow(); $row++) {
            $name = $this->cellText($sheet, $row, $headers['NAMA']);
            $email = strtolower($this->cellText($sheet, $row, $headers['EMAIL']));
            $password = $this->cellText($sheet, $row, $headers['PASSWORD']);
            $excelRole = strtolower($this->cellText($sheet, $row, $headers['ROLE']));
            $username = $this->cellText(
                $sheet,
                $row,
                $headers[strtoupper($usernameHeader)]
            );

            if ($name === '' && $email === '' && $username === '') {
                continue;
            }

            $total++;

            try {
                if ($name === '' || $email === '' || $password === '' || $username === '') {
                    throw new \RuntimeException('Nama, email, username, atau password kosong.');
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new \RuntimeException('Format email tidak valid.');
                }

                if ($role === 'siswa' && $excelRole !== 'siswa') {
                    throw new \RuntimeException('Role pada Excel bukan Siswa.');
                }

                if ($role === 'guru' && $excelRole !== 'guru') {
                    throw new \RuntimeException('Role pada Excel bukan Guru.');
                }

                $this->saveAccount(
                    $username,
                    $name,
                    $email,
                    $password,
                    $role
                );

                $success++;

            } catch (Throwable $e) {
                $failed++;

                $this->errors[] = strtoupper($role)
                    . " baris {$row} ({$username}): "
                    . $e->getMessage();
            }
        }

        $this->saveImportLog(
            $role,
            $sheet->getTitle(),
            $total,
            $success,
            $failed
        );

        return compact('total', 'success', 'failed');
    }

    private function importAdmin($sheet): array
    {
        if (!$sheet) {
            $this->errors[] = 'Sheet admin tidak ditemukan.';

            return [
                'total' => 0,
                'success' => 0,
                'failed' => 0,
            ];
        }

        $text = $this->cellText($sheet, 1, 1);

        $pattern = '/Email\s*:\s*(\S+)\s+Password\s*:\s*(\S+)\s+Role\s*:\s*(\S+)/i';

        if (!preg_match($pattern, $text, $matches)) {
            $this->errors[] = 'Format data admin tidak sesuai.';
            return [
                'total' => 1,
                'success' => 0,
                'failed' => 1,
            ];
        }

        $email = strtolower(trim($matches[1]));
        $password = trim($matches[2]);
        $role = strtolower(trim($matches[3]));

        try {
            if ($role !== 'admin') {
                throw new \RuntimeException('Role admin tidak valid.');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Email admin tidak valid.');
            }

            $this->saveAccount(
                'admin',
                'Administrator SIDBROED',
                $email,
                $password,
                'admin'
            );

            $this->saveImportLog('admin', 'Sheet1', 1, 1, 0);

            return [
                'total' => 1,
                'success' => 1,
                'failed' => 0,
            ];

        } catch (Throwable $e) {
            $this->errors[] = 'ADMIN: ' . $e->getMessage();

            $this->saveImportLog('admin', 'Sheet1', 1, 0, 1);

            return [
                'total' => 1,
                'success' => 0,
                'failed' => 1,
            ];
        }
    }

    private function saveAccount(
        string $username,
        string $name,
        string $email,
        string $password,
        string $role
    ): void {
        DB::transaction(function () use (
            $username,
            $name,
            $email,
            $password,
            $role
        ) {
            $existingUser = DB::table('users')
                ->where('username', $username)
                ->lockForUpdate()
                ->first();

            if ($existingUser && $existingUser->role !== $role) {
                throw new \RuntimeException(
                    'Username sudah digunakan oleh role lain.'
                );
            }

            $emailOwner = DB::table('users')
                ->where('email', $email)
                ->when(
                    $existingUser,
                    fn ($query) => $query->where('id', '!=', $existingUser->id)
                )
                ->first();

            if ($emailOwner) {
                throw new \RuntimeException(
                    'Email sudah digunakan akun lain.'
                );
            }

            $now = now();

            $userData = [
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'is_active' => true,
                'updated_at' => $now,
            ];

            if ($existingUser) {
                DB::table('users')
                    ->where('id', $existingUser->id)
                    ->update($userData);

                $userId = $existingUser->id;
            } else {
                $userData['username'] = $username;
                $userData['created_at'] = $now;

                $userId = DB::table('users')->insertGetId($userData);
            }

            if ($role === 'siswa') {
                $profile = DB::table('students')
                    ->where('user_id', $userId)
                    ->first();

                $nipdOwner = DB::table('students')
                    ->where('nipd', $username)
                    ->where('user_id', '!=', $userId)
                    ->exists();

                if ($nipdOwner) {
                    throw new \RuntimeException('NIPD sudah digunakan siswa lain.');
                }

                if ($profile) {
                    DB::table('students')
                        ->where('user_id', $userId)
                        ->update([
                            'nipd' => $username,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('students')->insert([
                        'user_id' => $userId,
                        'nipd' => $username,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            if ($role === 'guru') {
                $profile = DB::table('teachers')
                    ->where('user_id', $userId)
                    ->first();

                $nuptkOwner = DB::table('teachers')
                    ->where('nuptk', $username)
                    ->where('user_id', '!=', $userId)
                    ->exists();

                if ($nuptkOwner) {
                    throw new \RuntimeException('NUPTK sudah digunakan guru lain.');
                }

                if ($profile) {
                    DB::table('teachers')
                        ->where('user_id', $userId)
                        ->update([
                            'nuptk' => $username,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('teachers')->insert([
                        'user_id' => $userId,
                        'nuptk' => $username,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });
    }

    private function saveImportLog(
        string $role,
        string $filename,
        int $total,
        int $success,
        int $failed
    ): void {
        DB::table('account_imports')->insert([
            'imported_by' => null,
            'role' => $role,
            'original_filename' => $filename,
            'total_rows' => $total,
            'success_rows' => $success,
            'failed_rows' => $failed,
            'status' => $failed === 0 ? 'completed' : 'completed_with_errors',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function cellText($sheet, int $row, int $column): string
    {
        $coordinate = Coordinate::stringFromColumnIndex($column) . $row;

        return trim((string) $sheet->getCell($coordinate)->getFormattedValue());
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('notifications', 'read')) {
                $table->json('read')->nullable()->after('color');
            }
        });

        // Migrate any existing read flags into the new role-separated JSON structure.
        if (Schema::hasColumn('notifications', 'is_read')) {
            $usersById = DB::table('users')
                ->select('id', 'role')
                ->get()
                ->keyBy('id');

            DB::table('notifications')
                ->where('is_read', true)
                ->orderBy('id')
                ->chunkById(200, function ($rows) use ($usersById) {
                    foreach ($rows as $row) {
                        $bucket = 'user';
                        $userId = $row->user_id;
                        $role = 'user';

                        if ($userId && isset($usersById[$userId])) {
                            $userRole = strtolower((string) ($usersById[$userId]->role ?? 'user'));
                            $bucket = match ($userRole) {
                                'superadmin' => 'superadmin',
                                'admin' => 'admin',
                                default => 'user',
                            };
                            $role = $bucket;
                        } else {
                            // Legacy system/broadcast read record without a specific user
                            $bucket = 'superadmin';
                            $role = 'superadmin';
                        }

                        $readTime = $row->read_at
                            ? date('c', strtotime((string) $row->read_at))
                            : now()->toIso8601String();

                        $entryKey = $userId ? (string) $userId : 'legacy';
                        $payload = [
                            $bucket => [
                                $entryKey => [
                                    'user_id' => $userId ? (int) $userId : null,
                                    'role' => $role,
                                    'read_at' => $readTime,
                                    'mac_address' => null,
                                ],
                            ],
                        ];

                        DB::table('notifications')
                            ->where('id', $row->id)
                            ->update(['read' => json_encode($payload)]);
                    }
                });
        }

        // Drop old indexes if present (works on both MySQL and SQLite).
        $driver = DB::getDriverName();
        $oldIndexes = ['notifications_user_id_is_read_index', 'notifications_is_read_index'];
        if ($driver === 'sqlite') {
            foreach ($oldIndexes as $indexName) {
                DB::statement("DROP INDEX IF EXISTS {$indexName}");
            }
        } elseif ($driver === 'mysql') {
            foreach ($oldIndexes as $indexName) {
                $indexes = DB::select("SHOW INDEX FROM `notifications` WHERE Key_name = '{$indexName}'");
                if (! empty($indexes)) {
                    Schema::table('notifications', function (Blueprint $table) use ($indexName) {
                        $table->dropIndex($indexName);
                    });
                }
            }
        }

        Schema::table('notifications', function (Blueprint $table) {
            $drop = [];
            if (Schema::hasColumn('notifications', 'is_read')) {
                $drop[] = 'is_read';
            }
            if (Schema::hasColumn('notifications', 'read_at')) {
                $drop[] = 'read_at';
            }
            if (! empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('notifications', 'is_read')) {
                $table->boolean('is_read')->default(false)->after('color')->index();
            }
            if (! Schema::hasColumn('notifications', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('is_read');
            }
        });

        if (Schema::hasColumn('notifications', 'read')) {
            DB::table('notifications')
                ->whereNotNull('read')
                ->orderBy('id')
                ->chunkById(200, function ($rows) {
                    foreach ($rows as $row) {
                        $decoded = json_decode((string) $row->read, true);
                        $firstReadAt = null;
                        $hasEntry = false;

                        if (is_array($decoded)) {
                            foreach (['superadmin', 'admin', 'user'] as $bucket) {
                                if (! empty($decoded[$bucket]) && is_array($decoded[$bucket])) {
                                    $first = reset($decoded[$bucket]);
                                    if (is_array($first)) {
                                        $hasEntry = true;
                                        $firstReadAt = $first['read_at'] ?? null;
                                        break;
                                    }
                                }
                            }
                        }

                        if ($hasEntry) {
                            DB::table('notifications')
                                ->where('id', $row->id)
                                ->update([
                                    'is_read' => true,
                                    'read_at' => $firstReadAt ? date('Y-m-d H:i:s', strtotime($firstReadAt)) : now(),
                                ]);
                        }
                    }
                });

            Schema::table('notifications', function (Blueprint $table) {
                $table->dropColumn('read');
            });
        }
    }
};

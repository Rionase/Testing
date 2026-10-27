<?php

namespace App\Console\Commands;

use App\Enums\RoleEnum;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin {--username= : New Admin Username} {--password= : Admin Password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make a new admin account';

    /**
     * Execute the console command.
     * @throws Throwable
     */
    public function handle()
    {
        $connection = DB::connection('mysql');
        $connection->beginTransaction();

        try {
            $username = $this->option('username');
            $password = $this->option('password');

            if (!$username || !$password) {
                $this->error('--username dan --password is required.');
                return self::FAILURE;
            }

            $exist_admin = Admin::query()->where('username', $username)->exists();
            if ($exist_admin) {
                $this->error('Admin Email has been registered.');
                return self::FAILURE;
            }

            $user = User::query()->create([
                'id_role' => RoleEnum::Admin->id()
            ]);
            Admin::query()->create([
                'id_user' => $user->id,
                'username' => $username,
                'password' => Hash::make($password),
            ]);

            $connection->commit();
            $this->info("Successfully create new admin account.");
            return self::SUCCESS;

        } catch (Throwable $throwable) {
            $connection->rollBack();
            Log::error($throwable->getMessage());
            $this->error('failed to create new admin account. Check error logs for more details.');
            return self::FAILURE;
        }
    }
}

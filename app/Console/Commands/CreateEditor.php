<?php

namespace App\Console\Commands;

use App\Models\User;
use Closure;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateEditor extends Command
{
    protected $signature = 'gallery:editor {email} {--name=Gallery Editor} {--from-env : Read GALLERY_EDITOR_PASSWORD instead of prompting}';

    protected $description = 'Create an authenticated gallery editor';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $password = $this->option('from-env') ? getenv('GALLERY_EDITOR_PASSWORD') : $this->secret('Editor password');
        $input = Validator::make([
            'email' => $email,
            'name' => $this->option('name'),
            'password' => $password,
        ], [
            'email' => ['required', 'email', 'max:254', Rule::unique('users')],
            'name' => ['required', 'string', 'max:100'],
            'password' => ['bail', 'required', 'string', 'min:12', 'max:64', function (string $attribute, string $value, Closure $fail): void {
                if (strlen($value) > 72) {
                    $fail('The password must be at most 72 bytes.');
                }
            }],
        ]);
        if ($input->fails()) {
            foreach ($input->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        User::create($input->validated());
        $this->info('Gallery editor created.');

        return self::SUCCESS;
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EditorCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_editor_command_normalizes_email_hashes_passwords_and_refuses_duplicates(): void
    {
        $password = 'disposable-test-passphrase';
        $previous = getenv('GALLERY_EDITOR_PASSWORD');
        putenv('GALLERY_EDITOR_PASSWORD='.$password);

        try {
            $this->artisan('gallery:editor', ['email' => 'Editor@Example.test', '--from-env' => true])
                ->expectsOutput('Gallery editor created.')
                ->assertSuccessful();
            $editor = User::sole();
            $this->assertSame('editor@example.test', $editor->email);
            $this->assertTrue(Hash::check($password, $editor->password));
            $this->artisan('gallery:editor', ['email' => $editor->email, '--from-env' => true])->assertFailed();
            $this->assertDatabaseCount('users', 1);
        } finally {
            putenv($previous === false ? 'GALLERY_EDITOR_PASSWORD' : 'GALLERY_EDITOR_PASSWORD='.$previous);
        }
    }
}

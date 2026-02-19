<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

class TicketFileUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_with_file_upload(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('test.pdf', 100);

        $response = $this->postJson('/api/tickets', [
            'customer_name' => 'Test',
            'customer_email' => 'test@test.com',
            'customer_phone' => '+380991234567',
            'subject' => 'Test subject',
            'message' => 'Test message',
            'files' => [$file],
        ]);

        $response->assertStatus(201);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_multiple_documents_are_saved_without_assigning_a_user(): void
    {
        Storage::fake('public');

        $this->get('/shipments/create')->assertOk()->assertDontSee('user_id');

        $this->post('/shipments', [
            'title' => 'Books',
            'from_city' => 'Belgrade',
            'from_country' => 'Serbia',
            'to_city' => 'Vienna',
            'to_country' => 'Austria',
            'price' => '20.50',
            'status' => 'unassigned',
            'user_id' => 42,
            'documents' => [
                UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
                UploadedFile::fake()->create('invoice.pdf', 50, 'application/pdf'),
            ],
        ])->assertRedirect(route('shipments.index'));

        $shipment = Shipment::sole();
        $this->assertNull($shipment->user_id);
        $this->assertCount(2, $shipment->documents);

        foreach ($shipment->documents as $document) {
            Storage::disk('public')->assertExists("documents/{$shipment->id}/{$document->document_name}");
        }

        $this->get('/shipments')->assertOk()->assertSee('Books')->assertSee('NULL');
        $this->get(route('shipments.show', $shipment))->assertOk()->assertSee('<img', false)->assertSee('.pdf');
    }
}

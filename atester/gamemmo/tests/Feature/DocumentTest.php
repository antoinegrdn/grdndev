<?php

namespace Tests\Feature;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    public function test_user_can_upload_document(): void
    {
        Storage::fake('private');

        [$user, $household] = $this->actingAsWithHousehold();

        $file = UploadedFile::fake()->create('contrat.pdf', 200, 'application/pdf');

        $this->post('/documents', [
            'title'    => 'Mon contrat',
            'category' => 'administratif',
            'file'     => $file,
        ])->assertRedirect(route('documents.index'));

        $this->assertDatabaseHas('documents', [
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'title'        => 'Mon contrat',
            'category'     => 'administratif',
        ]);
    }

    public function test_document_upload_requires_file(): void
    {
        Storage::fake('private');

        $this->actingAsWithHousehold();

        $this->post('/documents', [
            'title'    => 'Sans fichier',
            'category' => 'autre',
        ])->assertSessionHasErrors('file');
    }

    public function test_document_upload_requires_title_and_category(): void
    {
        Storage::fake('private');

        $this->actingAsWithHousehold();

        $file = UploadedFile::fake()->create('test.pdf', 100);

        $this->post('/documents', ['file' => $file])->assertSessionHasErrors(['title', 'category']);
    }

    public function test_user_can_view_document(): void
    {
        Storage::fake('private');

        [$user, $household] = $this->actingAsWithHousehold();

        $document = Document::create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'title'        => 'Facture EDF',
            'category'     => 'logement',
            'file_path'    => 'documents/1/test.pdf',
            'file_name'    => 'test.pdf',
            'file_type'    => 'application/pdf',
            'file_size'    => 1024,
        ]);

        $this->get("/documents/{$document->id}")->assertOk();
    }

    public function test_user_can_update_document(): void
    {
        Storage::fake('private');

        [$user, $household] = $this->actingAsWithHousehold();

        $document = Document::create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'title'        => 'Facture',
            'category'     => 'logement',
            'file_path'    => 'documents/1/test.pdf',
            'file_name'    => 'test.pdf',
            'file_type'    => 'application/pdf',
            'file_size'    => 1024,
        ]);

        $this->put("/documents/{$document->id}", [
            'title'    => 'Facture EDF Janvier',
            'category' => 'logement',
        ])->assertRedirect(route('documents.show', $document));

        $this->assertDatabaseHas('documents', [
            'id'    => $document->id,
            'title' => 'Facture EDF Janvier',
        ]);
    }

    public function test_user_can_delete_document(): void
    {
        Storage::fake('private');

        [$user, $household] = $this->actingAsWithHousehold();

        Storage::disk('private')->put('documents/1/test.pdf', 'content');

        $document = Document::create([
            'household_id' => $household->id,
            'user_id'      => $user->id,
            'title'        => 'À supprimer',
            'category'     => 'autre',
            'file_path'    => 'documents/1/test.pdf',
            'file_name'    => 'test.pdf',
            'file_type'    => 'application/pdf',
            'file_size'    => 512,
        ]);

        $this->delete("/documents/{$document->id}")
            ->assertRedirect(route('documents.index'));

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
    }

    public function test_user_cannot_view_document_from_another_household(): void
    {
        Storage::fake('private');

        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $document = Document::create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
            'title'        => 'Document privé',
            'category'     => 'autre',
            'file_path'    => 'documents/2/secret.pdf',
            'file_name'    => 'secret.pdf',
            'file_type'    => 'application/pdf',
            'file_size'    => 512,
        ]);

        $this->get("/documents/{$document->id}")->assertStatus(403);
    }

    public function test_user_cannot_delete_document_from_another_household(): void
    {
        Storage::fake('private');

        [$user, $household] = $this->actingAsWithHousehold();
        [$otherUser, $otherHousehold] = $this->createUserWithHousehold();

        $document = Document::create([
            'household_id' => $otherHousehold->id,
            'user_id'      => $otherUser->id,
            'title'        => 'Document privé',
            'category'     => 'autre',
            'file_path'    => 'documents/2/secret.pdf',
            'file_name'    => 'secret.pdf',
            'file_type'    => 'application/pdf',
            'file_size'    => 512,
        ]);

        $this->delete("/documents/{$document->id}")->assertStatus(403);
    }
}

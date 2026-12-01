<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_barang_index(): void
    {
        $user = User::factory()->create();
        $barang = Barang::create([
            'nama_barang' => 'Seblak Original',
            'deskripsi' => 'Kerupuk basah dengan bumbu kencur.',
            'harga' => 12000,
            'stok' => 30,
        ]);

        $response = $this->actingAs($user)->get(route('barang.index'));

        $response->assertStatus(200);
        $response->assertSee($barang->nama_barang);
    }

    public function test_authenticated_user_can_create_barang(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('barang.create'))->assertStatus(200);

        $response = $this->actingAs($user)->post(route('barang.store'), [
            'nama_barang' => 'Seblak Ceker',
            'deskripsi' => 'Seblak pedas dengan ceker ayam empuk.',
            'harga' => 15000,
            'stok' => 20,
        ]);

        $response->assertRedirect(route('barang.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('barangs', [
            'nama_barang' => 'Seblak Ceker',
            'harga' => '15000.00',
            'stok' => 20,
        ]);
    }

    public function test_barang_validation_rejects_invalid_input(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('barang.store'), [
            'nama_barang' => '',
            'deskripsi' => 'Test',
            'harga' => -500,
            'stok' => 'bukan-angka',
        ]);

        $response->assertSessionHasErrors(['nama_barang', 'harga', 'stok']);
        $this->assertDatabaseCount('barangs', 0);
    }

    public function test_authenticated_user_can_view_barang_details_with_escaped_output(): void
    {
        $user = User::factory()->create();
        $barang = Barang::create([
            'nama_barang' => 'Seblak <script>alert(1)</script>',
            'deskripsi' => 'Deskripsi <b>tebal</b>',
            'harga' => 18000,
            'stok' => 15,
        ]);

        $response = $this->actingAs($user)->get(route('barang.show', $barang));

        $response->assertStatus(200);
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_authenticated_user_can_update_barang(): void
    {
        $user = User::factory()->create();
        $barang = Barang::create([
            'nama_barang' => 'Seblak Tulang',
            'deskripsi' => 'Level 2',
            'harga' => 14000,
            'stok' => 10,
        ]);

        $this->actingAs($user)->get(route('barang.edit', $barang))->assertStatus(200);

        $response = $this->actingAs($user)->put(route('barang.update', $barang), [
            'nama_barang' => 'Seblak Tulang Spesial',
            'deskripsi' => 'Level 5 ekstra pedas',
            'harga' => 17500,
            'stok' => 25,
        ]);

        $response->assertRedirect(route('barang.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'nama_barang' => 'Seblak Tulang Spesial',
            'harga' => '17500.00',
            'stok' => 25,
        ]);
    }

    public function test_authenticated_user_can_delete_barang(): void
    {
        $user = User::factory()->create();
        $barang = Barang::create([
            'nama_barang' => 'Seblak Bakso',
            'deskripsi' => 'Dengan bakso sapi',
            'harga' => 16000,
            'stok' => 12,
        ]);

        $response = $this->actingAs($user)->delete(route('barang.destroy', $barang));

        $response->assertRedirect(route('barang.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('barangs', [
            'id' => $barang->id,
        ]);
    }
}

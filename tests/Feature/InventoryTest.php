<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\Unit;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

/**
 * Catatan: hanya boleh ada 1 admin per test (aturan Single Admin Guard di model User).
 */
class InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Layout memakai @vite; di test tidak perlu build asset.
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function pegawai(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'pegawai', 'is_active' => true], $attributes));
    }

    private function product(int $stock = 0, array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'ATK']);
        $unit = Unit::firstOrCreate(['symbol' => 'pcs'], ['name' => 'Pcs']);

        $product = Product::create(array_merge([
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'name' => 'Pulpen',
            'purchase_price' => 1000,
            'selling_price' => 1500,
            'min_stock' => 5,
        ], $attributes));

        if ($stock > 0) {
            $product->forceFill(['stock' => $stock])->save();
        }

        return $product;
    }

    private function payload(Product $product, array $extra = []): array
    {
        return array_merge([
            'product_id' => $product->id,
            'quantity' => 1,
            'transaction_date' => today()->toDateString(),
        ], $extra);
    }

    // ---------------------------------------------------------------- akses & role

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/products')->assertRedirect('/login');
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $this->actingAs($this->pegawai())->get('/dashboard')->assertRedirect(route('pegawai.dashboard'));

        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_pegawai_cannot_open_admin_pages(): void
    {
        $pegawai = $this->pegawai();

        foreach (['/admin/dashboard', '/admin/users', '/admin/categories', '/admin/units', '/admin/products/create', '/admin/stock/adjust'] as $url) {
            $this->actingAs($pegawai)->get($url)->assertForbidden();
        }
    }

    public function test_pages_render_for_admin_and_pegawai(): void
    {
        $product = $this->product(10);

        $pegawai = $this->pegawai();
        foreach (['/pegawai/dashboard', '/products', "/products/{$product->id}", '/stock/in', '/stock/out', '/stock/history', '/profile'] as $url) {
            $this->actingAs($pegawai)->get($url)->assertOk();
        }

        $admin = $this->admin();
        foreach ([
            '/admin/dashboard', '/admin/categories', '/admin/categories/create', '/admin/units', '/admin/units/create',
            '/admin/products/create', "/admin/products/{$product->id}/edit", '/admin/users', '/admin/users/create',
            '/admin/stock/adjust', '/products', "/products/{$product->id}", '/stock/history',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_inactive_user_is_logged_out(): void
    {
        $pegawai = $this->pegawai(['is_active' => false]);

        $this->actingAs($pegawai)->get('/pegawai/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    // ---------------------------------------------------------------- transaksi stok

    public function test_stock_in_and_out_write_the_ledger(): void
    {
        $pegawai = $this->pegawai();
        $product = $this->product();

        $this->actingAs($pegawai)
            ->post('/stock/in', $this->payload($product, ['quantity' => 10, 'reason' => 'pembelian', 'supplier' => 'PT Maju']))
            ->assertRedirect(route('stock.history'));

        $this->actingAs($pegawai)
            ->post('/stock/out', $this->payload($product, ['quantity' => 4, 'reason' => 'penjualan']))
            ->assertRedirect(route('stock.history'));

        $this->assertSame(6, $product->fresh()->stock);

        $mutations = StockMutation::orderBy('id')->get();
        $this->assertCount(2, $mutations);

        $this->assertSame('in', $mutations[0]->type);
        $this->assertSame([0, 10], [$mutations[0]->stock_before, $mutations[0]->stock_after]);
        $this->assertSame('PT Maju', $mutations[0]->supplier);
        $this->assertStringStartsWith('IN-', $mutations[0]->transaction_code);

        $this->assertSame('out', $mutations[1]->type);
        $this->assertSame([10, 6], [$mutations[1]->stock_before, $mutations[1]->stock_after]);
        $this->assertStringStartsWith('OUT-', $mutations[1]->transaction_code);
        $this->assertSame($pegawai->id, $mutations[1]->user_id);
    }

    public function test_stock_out_cannot_exceed_current_stock(): void
    {
        $product = $this->product(5);

        $this->actingAs($this->pegawai())
            ->post('/stock/out', $this->payload($product, ['quantity' => 6, 'reason' => 'penjualan']))
            ->assertSessionHasErrors('quantity');

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertDatabaseCount('stock_mutations', 0);
    }

    public function test_stock_quantity_must_be_positive(): void
    {
        $product = $this->product(5);

        $this->actingAs($this->pegawai())
            ->post('/stock/in', $this->payload($product, ['quantity' => 0, 'reason' => 'pembelian']))
            ->assertSessionHasErrors('quantity');
    }

    public function test_stock_opname_records_the_difference(): void
    {
        $admin = $this->admin();
        $product = $this->product(10);

        $this->actingAs($admin)
            ->post('/admin/stock/adjust', $this->payload($product, ['physical_stock' => 3, 'note' => 'Hasil hitung gudang']))
            ->assertRedirect(route('stock.history'));

        $this->assertSame(3, $product->fresh()->stock);

        $mutation = StockMutation::first();
        $this->assertSame('out', $mutation->type);
        $this->assertSame(7, $mutation->quantity);
        $this->assertSame('opname', $mutation->reason);
        $this->assertStringStartsWith('ADJ-', $mutation->transaction_code);
    }

    public function test_pegawai_cannot_do_stock_opname(): void
    {
        $product = $this->product(10);

        $this->actingAs($this->pegawai())
            ->post('/admin/stock/adjust', $this->payload($product, ['physical_stock' => 3, 'note' => 'x']))
            ->assertForbidden();

        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_stock_mutations_are_immutable(): void
    {
        $user = $this->pegawai();
        $product = $this->product();
        $mutation = app(StockService::class)->stockIn($product, 5, $user);

        try {
            $mutation->update(['note' => 'diubah']);
            $this->fail('Update mutasi seharusnya ditolak.');
        } catch (LogicException) {
            $this->assertTrue(true);
        }

        try {
            $mutation->delete();
            $this->fail('Delete mutasi seharusnya ditolak.');
        } catch (LogicException) {
            $this->assertTrue(true);
        }

        $this->assertDatabaseCount('stock_mutations', 1);
    }

    // ---------------------------------------------------------------- admin tunggal & pegawai

    public function test_only_one_admin_can_exist(): void
    {
        $this->admin();

        $this->expectException(LogicException::class);
        User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_creates_pegawai_and_cannot_create_another_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123', 'role' => 'admin',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'budi@example.com']);

        $this->actingAs($admin)
            ->post('/admin/users', ['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => 'pegawai', 'is_active' => true]);
    }

    public function test_admin_can_toggle_pegawai_but_not_touch_admin(): void
    {
        $admin = $this->admin();
        $pegawai = $this->pegawai();

        $this->actingAs($admin)->patch("/admin/users/{$pegawai->id}/toggle")->assertRedirect();
        $this->assertFalse($pegawai->fresh()->is_active);

        $this->actingAs($admin)->patch("/admin/users/{$admin->id}/toggle")->assertNotFound();
        $this->assertTrue($admin->fresh()->is_active);
    }

    // ---------------------------------------------------------------- produk

    public function test_sku_is_released_after_soft_delete(): void
    {
        $admin = $this->admin();
        $old = $this->product(0, ['sku' => 'ABC-1']);

        $this->actingAs($admin)->delete("/admin/products/{$old->id}")->assertRedirect(route('products.index'));
        $this->assertSoftDeleted('products', ['id' => $old->id]);

        $this->actingAs($admin)
            ->post('/admin/products', [
                'category_id' => $old->category_id, 'unit_id' => $old->unit_id, 'sku' => 'ABC-1', 'name' => 'Pulpen Baru',
                'purchase_price' => 1000, 'selling_price' => 1500, 'min_stock' => 5,
            ])
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('products', ['sku' => 'ABC-1', 'name' => 'Pulpen Baru', 'deleted_at' => null]);
    }

    public function test_product_with_stock_cannot_be_deleted(): void
    {
        $product = $this->product(3);

        $this->actingAs($this->admin())->delete("/admin/products/{$product->id}")->assertSessionHas('error');

        $this->assertNotSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_new_product_with_initial_stock_creates_a_mutation(): void
    {
        $admin = $this->admin();
        $seed = $this->product();

        $this->actingAs($admin)
            ->post('/admin/products', [
                'category_id' => $seed->category_id, 'unit_id' => $seed->unit_id, 'name' => 'Buku Tulis',
                'purchase_price' => 2000, 'selling_price' => 3000, 'min_stock' => 5, 'initial_stock' => 20,
            ])
            ->assertSessionDoesntHaveErrors();

        $product = Product::where('name', 'Buku Tulis')->firstOrFail();
        $this->assertNotEmpty($product->sku); // auto-generate
        $this->assertSame(20, $product->stock);
        $this->assertDatabaseHas('stock_mutations', ['product_id' => $product->id, 'type' => 'in', 'quantity' => 20, 'stock_after' => 20]);
    }

    public function test_product_search_endpoint_finds_by_sku_and_name(): void
    {
        $product = $this->product(7, ['sku' => 'BRC-001', 'name' => 'Spidol Hitam']);

        $this->actingAs($this->pegawai())
            ->getJson('/products/search?q=BRC-001')
            ->assertOk()
            ->assertJsonPath('0.id', $product->id)
            ->assertJsonPath('0.stock', 7);

        $this->actingAs($this->pegawai())
            ->getJson('/products/search?q=spidol')
            ->assertOk()
            ->assertJsonCount(1);
    }
}

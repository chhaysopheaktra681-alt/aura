<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminCategoryBrandCollectionTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::whereIn('role', ['admin', 'super_admin'])->first()
            ?? User::factory()->create(['role' => 'super_admin', 'email' => 'admin@aura-parfum.com']);
    }

    /**
     * Test Category create and edit with only 2 fields: name and description.
     */
    public function test_category_create_and_edit_with_only_name_and_description(): void
    {
        $createRes = $this->actingAs($this->admin)->get('/admin/categories/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('name="name"', false);
        $createRes->assertSee('name="description"', false);
        $createRes->assertDontSee('name="slug"', false);
        $createRes->assertDontSee('name="oil_concentration"', false);

        $name = 'Woody Oud Family ' . Str::random(4);
        $desc = 'Deep woody fragrance accord with earthy vetiver and dark nuances.';

        $storeRes = $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => $name,
            'description' => $desc,
        ]);
        $storeRes->assertRedirect('/admin/categories');

        $category = Category::where('name', $name)->first();
        $this->assertNotNull($category);
        $this->assertEquals(Str::slug($name), $category->slug);
        $this->assertEquals($desc, $category->description);

        $editRes = $this->actingAs($this->admin)->get('/admin/categories/' . $category->id . '/edit');
        $editRes->assertStatus(200);
        $editRes->assertSee('name="name"', false);
        $editRes->assertSee('name="description"', false);
        $editRes->assertDontSee('name="slug"', false);
        $editRes->assertDontSee('name="oil_concentration"', false);

        $updatedName = $name . ' Updated';
        $updatedDesc = 'Updated woody description.';

        $updateRes = $this->actingAs($this->admin)->put('/admin/categories/' . $category->id, [
            'name' => $updatedName,
            'description' => $updatedDesc,
        ]);
        $updateRes->assertRedirect('/admin/categories');

        $category->refresh();
        $this->assertEquals($updatedName, $category->name);
        $this->assertEquals(Str::slug($updatedName), $category->slug);
        $this->assertEquals($updatedDesc, $category->description);

        $indexRes = $this->actingAs($this->admin)->get('/admin/categories');
        $indexRes->assertStatus(200);
        $indexRes->assertSee($updatedName);
    }

    /**
     * Test Brand create and edit with only 2 fields: name and description.
     */
    public function test_brand_create_and_edit_with_only_name_and_description(): void
    {
        $createRes = $this->actingAs($this->admin)->get('/admin/brands/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('name="name"', false);
        $createRes->assertSee('name="description"', false);
        $createRes->assertDontSee('name="origin"', false);
        $createRes->assertDontSee('name="year_founded"', false);

        $name = 'Maison Guerlain ' . Str::random(4);
        $desc = 'Historic French perfume house founded on artisanal extraction mastery.';

        $storeRes = $this->actingAs($this->admin)->post('/admin/brands', [
            'name' => $name,
            'description' => $desc,
        ]);
        $storeRes->assertRedirect('/admin/brands');

        $brand = Brand::where('name', $name)->first();
        $this->assertNotNull($brand);
        $this->assertEquals(Str::slug($name), $brand->slug);
        $this->assertEquals($desc, $brand->description);

        $editRes = $this->actingAs($this->admin)->get('/admin/brands/' . $brand->id . '/edit');
        $editRes->assertStatus(200);
        $editRes->assertSee('name="name"', false);
        $editRes->assertSee('name="description"', false);
        $editRes->assertDontSee('name="origin"', false);
        $editRes->assertDontSee('name="year_founded"', false);

        $updatedName = $name . ' Parfums';
        $updatedDesc = 'Updated heritage philosophy.';

        $updateRes = $this->actingAs($this->admin)->put('/admin/brands/' . $brand->id, [
            'name' => $updatedName,
            'description' => $updatedDesc,
        ]);
        $updateRes->assertRedirect('/admin/brands');

        $brand->refresh();
        $this->assertEquals($updatedName, $brand->name);
        $this->assertEquals(Str::slug($updatedName), $brand->slug);
        $this->assertEquals($updatedDesc, $brand->description);

        $indexRes = $this->actingAs($this->admin)->get('/admin/brands');
        $indexRes->assertStatus(200);
        $indexRes->assertSee($updatedName);
    }

    /**
     * Test Collection create and edit with image uploaded from local PC and frontend presentation.
     */
    public function test_collection_create_with_image_and_frontend_display(): void
    {
        $createRes = $this->actingAs($this->admin)->get('/admin/collections/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('name="name"', false);
        $createRes->assertSee('name="image"', false);
        $createRes->assertSee('type="file"', false);
        $createRes->assertSee('name="description"', false);
        $createRes->assertDontSee('name="season"', false);
        $createRes->assertDontSee('name="featured"', false);

        $name = 'Nocturne Imperial Vault ' . Str::random(4);
        $desc = 'Exclusive evening extraits formulating nocturnal essences and dark amber.';
        $fakeImage = \Illuminate\Http\UploadedFile::fake()->create('nocturne_vault.jpg', 150, 'image/jpeg');

        $storeRes = $this->actingAs($this->admin)->post('/admin/collections', [
            'name' => $name,
            'description' => $desc,
            'image' => $fakeImage,
        ]);
        $storeRes->assertRedirect('/admin/collections');

        $collection = Collection::where('name', $name)->first();
        $this->assertNotNull($collection);
        $this->assertEquals(Str::slug($name), $collection->slug);
        $this->assertEquals($desc, $collection->description);
        $this->assertNotNull($collection->image);
        $this->assertStringContainsString('uploads/collections', $collection->image);
        $this->assertFileExists(public_path($collection->image));

        // Test Edit View
        $editRes = $this->actingAs($this->admin)->get('/admin/collections/' . $collection->id . '/edit');
        $editRes->assertStatus(200);
        $editRes->assertSee('name="name"', false);
        $editRes->assertSee('name="image"', false);
        $editRes->assertSee('type="file"', false);
        $editRes->assertSee('name="description"', false);

        // Test Update with replacement image
        $replacementImage = \Illuminate\Http\UploadedFile::fake()->create('new_vault.png', 200, 'image/png');
        $updatedName = $name . ' Grand Edition';
        $updatedDesc = 'Updated story description with noble accords.';

        $updateRes = $this->actingAs($this->admin)->put('/admin/collections/' . $collection->id, [
            'name' => $updatedName,
            'description' => $updatedDesc,
            'image' => $replacementImage,
        ]);
        $updateRes->assertRedirect('/admin/collections');

        $collection->refresh();
        $this->assertEquals($updatedName, $collection->name);
        $this->assertEquals(Str::slug($updatedName), $collection->slug);
        $this->assertEquals($updatedDesc, $collection->description);
        $this->assertFileExists(public_path($collection->image));

        // Test Admin Listing shows image thumbnail and collection
        $indexRes = $this->actingAs($this->admin)->get('/admin/collections');
        $indexRes->assertStatus(200);
        $indexRes->assertSee($updatedName);
        $indexRes->assertSee($collection->image_url);

        // Test Frontend Website (/collections) displays this added collection name but does not show description
        $frontColRes = $this->get('/collections');
        $frontColRes->assertStatus(200);
        $frontColRes->assertSee($updatedName);
        $frontColRes->assertDontSee($updatedDesc);
        $frontColRes->assertSee($collection->image_url);

        // Test Frontend Home Page (/) displays this added collection name but does not show description
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee($updatedName);
        $homeRes->assertDontSee($updatedDesc);
        $homeRes->assertSee($collection->image_url);

        // Clean up created fake image file
        if (file_exists(public_path($collection->image))) {
            unlink(public_path($collection->image));
        }
    }

    /**
     * Test Category deletion protection: cannot delete when it has products, can delete when it has 0 products.
     */
    public function test_category_deletion_protection(): void
    {
        // 1. Create a category with NO products -> Can be deleted
        $catEmpty = Category::create([
            'name' => 'Empty Category ' . Str::random(4),
            'description' => 'No products in this category.',
            'status' => 'active',
        ]);

        $deleteEmptyRes = $this->actingAs($this->admin)->delete('/admin/categories/' . $catEmpty->id);
        $deleteEmptyRes->assertRedirect(route('admin.categories.index'));
        $deleteEmptyRes->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $catEmpty->id]);

        // 2. Create a category WITH an active product -> Cannot be deleted
        $catWithProduct = Category::create([
            'name' => 'Protected Category ' . Str::random(4),
            'description' => 'Has active product attached.',
            'status' => 'active',
        ]);
        $brand = Brand::first() ?? Brand::create(['name' => 'Test Brand ' . Str::random(4)]);
        $product = \App\Models\Product::create([
            'brand_id' => $brand->id,
            'category_id' => $catWithProduct->id,
            'name' => 'Perfume In Category ' . Str::random(4),
            'sku' => 'SKU-' . Str::random(6),
            'price' => 190.00,
            'stock' => 10,
            'status' => 'active',
        ]);

        // Attempting to visit delete confirmation page redirects with error
        $confirmRes = $this->actingAs($this->admin)->get('/admin/categories/' . $catWithProduct->id . '/delete');
        $confirmRes->assertRedirect(route('admin.categories.index'));
        $confirmRes->assertSessionHas('error');

        // Attempting to delete via DELETE route redirects with error
        $destroyRes = $this->actingAs($this->admin)->delete('/admin/categories/' . $catWithProduct->id);
        $destroyRes->assertRedirect(route('admin.categories.index'));
        $destroyRes->assertSessionHas('error');

        // Model level exception test
        $exceptionThrown = false;
        try {
            $catWithProduct->delete();
        } catch (\Exception $e) {
            $exceptionThrown = true;
            $this->assertStringContainsString('cannot be deleted', $e->getMessage());
        }
        $this->assertTrue($exceptionThrown, 'Model-level delete must throw exception when products exist.');

        // Verify category is still in database
        $this->assertDatabaseHas('categories', ['id' => $catWithProduct->id]);
    }

    /**
     * Test adding products to collection and viewing details under collection.
     */
    public function test_collection_add_product_and_view_details(): void
    {
        $collection = Collection::create([
            'name' => 'Santal Reserve Collection ' . Str::random(4),
            'description' => 'Finest aged santal and cedar formulations.',
            'status' => 'published',
        ]);

        $brand = Brand::first() ?? Brand::create(['name' => 'Maison Aura ' . Str::random(4)]);
        $cat = Category::first() ?? Category::create(['name' => 'Extrait ' . Str::random(4)]);

        $product1 = \App\Models\Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'name' => 'Santal Royal ' . Str::random(4),
            'sku' => 'SKU-SAN-' . Str::random(4),
            'price' => 240.00,
            'stock' => 15,
            'status' => 'active',
        ]);

        $product2 = \App\Models\Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'name' => 'Santal Nocturne ' . Str::random(4),
            'sku' => 'SKU-NOC-' . Str::random(4),
            'price' => 260.00,
            'stock' => 20,
            'status' => 'active',
        ]);

        // 1. View detail page initially has 0 products
        $showRes = $this->actingAs($this->admin)->get('/admin/collections/' . $collection->id);
        $showRes->assertStatus(200);
        $showRes->assertSee($collection->name);
        $showRes->assertSee($product1->name); // Available to add

        // 2. Add product1 to the collection
        $addRes = $this->actingAs($this->admin)->post('/admin/collections/' . $collection->id . '/products', [
            'product_id' => $product1->id,
        ]);
        $addRes->assertRedirect();
        $addRes->assertSessionHas('success');

        $product1->refresh();
        $this->assertEquals($collection->id, $product1->collection_id);

        // 3. View detail page now shows product1 under the collection
        $showResAfter = $this->actingAs($this->admin)->get('/admin/collections/' . $collection->id);
        $showResAfter->assertStatus(200);
        $showResAfter->assertSee($product1->name);
        $showResAfter->assertSee($product1->sku);

        // 4. Remove product1 from collection
        $removeRes = $this->actingAs($this->admin)->delete('/admin/collections/' . $collection->id . '/products/' . $product1->id);
        $removeRes->assertRedirect();
        $removeRes->assertSessionHas('success');

        $product1->refresh();
        $this->assertNull($product1->collection_id);
    }

    /**
     * Test that frontend collection detail view displays only products under that collection,
     * while the general /products page displays all products.
     */
    public function test_frontend_collection_detail_shows_only_assigned_products(): void
    {
        $collectionA = Collection::create([
            'name' => 'Stronger With You ' . Str::random(4),
            'description' => 'A warm amber fougere collection crafted for the passionate spirit.',
            'status' => 'published',
        ]);

        $collectionB = Collection::create([
            'name' => 'Privé Oud Reserve ' . Str::random(4),
            'description' => 'Deep smoked agarwood and damascena rose essences.',
            'status' => 'published',
        ]);

        $brand = Brand::first() ?? Brand::create(['name' => 'Armani Haute ' . Str::random(4)]);
        $cat = Category::first() ?? Category::create(['name' => 'Parfum ' . Str::random(4)]);

        $productA = \App\Models\Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'collection_id' => $collectionA->id,
            'name' => 'Stronger Amber Elixir ' . Str::random(4),
            'sku' => 'SKU-A-' . Str::random(4),
            'price' => 195.00,
            'stock' => 10,
            'status' => 'active',
        ]);

        $productB = \App\Models\Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'collection_id' => $collectionB->id,
            'name' => 'Royal Oud Noir ' . Str::random(4),
            'sku' => 'SKU-B-' . Str::random(4),
            'price' => 320.00,
            'stock' => 8,
            'status' => 'active',
        ]);

        $productC = \App\Models\Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'collection_id' => null,
            'name' => 'Solitary Iris Blossom ' . Str::random(4),
            'sku' => 'SKU-C-' . Str::random(4),
            'price' => 150.00,
            'stock' => 12,
            'status' => 'active',
        ]);

        // 1. Visit Collection A page -> shows Product A, does NOT show Product B or C
        $responseA = $this->get('/collection/' . $collectionA->slug);
        $responseA->assertStatus(200);
        $responseA->assertSee($collectionA->name);
        $responseA->assertSee($productA->name);
        $responseA->assertDontSee($productB->name);
        $responseA->assertDontSee($productC->name);

        // 2. Visit Collection B page -> shows Product B, does NOT show Product A or C
        $responseB = $this->get('/collection/' . $collectionB->slug);
        $responseB->assertStatus(200);
        $responseB->assertSee($collectionB->name);
        $responseB->assertSee($productB->name);
        $responseB->assertDontSee($productA->name);
        $responseB->assertDontSee($productC->name);

        // 3. Visit /products (general catalogue) -> shows Product A, Product B, and Product C
        $responseAll = $this->get('/products');
        $responseAll->assertStatus(200);
        $responseAll->assertSee($productA->name);
        $responseAll->assertSee($productB->name);
        $responseAll->assertSee($productC->name);

        // 4. Navbar includes direct link to collection detail
        $responseAll->assertSee(route('collection.show', $collectionA->slug), false);
    }
}


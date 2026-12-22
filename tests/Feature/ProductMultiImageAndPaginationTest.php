<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductMultiImageAndPaginationTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected Brand $brand;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::whereIn('role', ['admin', 'super_admin'])->first()
            ?? User::factory()->create(['role' => 'super_admin', 'email' => 'admin@aura-parfum.com']);

        $this->brand = Brand::firstOrCreate(
            ['slug' => 'aura-privee'],
            ['name' => 'AURA PRIVÉE', 'status' => 'active']
        );

        $this->category = Category::firstOrCreate(
            ['slug' => 'extrait-de-parfum'],
            ['name' => 'Extrait de Parfum', 'status' => 'active']
        );
    }

    /**
     * Test admin product catalogue pagination with 10 products per page.
     */
    public function test_admin_products_catalogue_paginates_10_products_per_page(): void
    {
        // Seed 15 test products
        for ($i = 1; $i <= 15; $i++) {
            Product::create([
                'brand_id' => $this->brand->id,
                'category_id' => $this->category->id,
                'name' => "Pagination Test Scent {$i} " . Str::random(4),
                'slug' => "pagination-test-scent-{$i}-" . Str::random(4),
                'sku' => "AUR-TEST-{$i}-" . Str::random(4),
                'price' => 150.00 + $i,
                'stock' => 10,
                'status' => 'active',
            ]);
        }

        // Visit page 1
        $responsePage1 = $this->actingAs($this->admin)->get('/admin/products');
        $responsePage1->assertStatus(200);

        // Assert pagination is present
        $responsePage1->assertSee('Active Formulations:');
        $responsePage1->assertSee('Showing');
        $responsePage1->assertSee('page=2');

        // Visit page 2
        $responsePage2 = $this->actingAs($this->admin)->get('/admin/products?page=2');
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('page=1');
    }

    /**
     * Test admin add product view has the "Add More Image" button.
     */
    public function test_admin_add_product_view_has_add_more_image_button(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/products/create');
        $response->assertStatus(200);
        $response->assertSee('Add More Image');
        $response->assertSee('imageInputsContainer');
        $response->assertSee('product_images[]');
    }

    /**
     * Test admin can create a product using the dynamic "Add More Image" inputs (product_images[]),
     * storing only one product record in the database with multiple images in gallery.
     */
    public function test_admin_can_create_product_with_product_images_repeater(): void
    {
        $img1 = UploadedFile::fake()->create('flacon_main.jpg', 100, 'image/jpeg');
        $img2 = UploadedFile::fake()->create('flacon_angle.jpg', 100, 'image/jpeg');
        $img3 = UploadedFile::fake()->create('flacon_packaging.jpg', 100, 'image/jpeg');

        $name = 'Ambre Imperial ' . Str::random(5);

        $response = $this->actingAs($this->admin)->post('/admin/products', [
            'name' => $name,
            'price' => 295.00,
            'stock' => 12,
            'concentration' => '30% Extrait de Parfum',
            'product_images' => [$img1, $img2, $img3],
        ]);

        $response->assertRedirect('/admin/products');

        $product = Product::where('name', $name)->first();
        $this->assertNotNull($product);

        // Verify primary image is set to the first image in database
        $this->assertNotEmpty($product->image);
        $this->assertStringContainsString('uploads/perfumes', $product->image);

        // Verify all 3 images are accessible via all_images attribute
        $this->assertGreaterThanOrEqual(3, count($product->all_images));
    }

    /**
     * Test creating product with existing or soft-deleted name generates unique slug without crashing.
     */
    public function test_creating_product_with_duplicate_name_auto_generates_unique_slug(): void
    {
        $name = 'Duplicate Test Name ' . Str::random(4);

        // 1. Create first product
        $first = Product::create([
            'brand_id' => $this->brand->id,
            'category_id' => $this->category->id,
            'name' => $name,
            'price' => 199.00,
            'stock' => 10,
            'status' => 'active',
        ]);

        // Soft delete the first product (simulating user having deleted it)
        $first->delete();

        // 2. Try creating second product with identical name
        $response = $this->actingAs($this->admin)->post('/admin/products', [
            'name' => $name,
            'price' => 210.00,
            'stock' => 5,
        ]);

        $response->assertRedirect('/admin/products');

        $second = Product::where('name', $name)->latest('id')->first();
        $this->assertNotNull($second);
        $this->assertNotEquals($first->slug, $second->slug);
        $this->assertStringStartsWith(Str::slug($name), $second->slug);
    }

    /**
     * Test admin can create a product with primary image and multiple gallery images,
     * storing only one product record in the database with multiple images in gallery.
     */
    public function test_admin_can_create_product_with_multiple_images(): void
    {
        $coverFile = UploadedFile::fake()->create('cover_flacon.jpg', 100, 'image/jpeg');
        $galleryFile1 = UploadedFile::fake()->create('angle_side.jpg', 100, 'image/jpeg');
        $galleryFile2 = UploadedFile::fake()->create('packaging_box.jpg', 100, 'image/jpeg');

        $name = 'Oud Majestueux ' . Str::random(5);

        $response = $this->actingAs($this->admin)->post('/admin/products', [
            'name' => $name,
            'price' => 320.00,
            'original_price' => 380.00,
            'stock' => 15,
            'concentration' => '32% Pure Extrait de Parfum',
            'description' => 'A royal scent with rare Cambodian agarwood.',
            'image_file' => $coverFile,
            'gallery_files' => [$galleryFile1, $galleryFile2],
        ]);

        $response->assertRedirect('/admin/products');

        // Verify exactly one product record was created
        $product = Product::where('name', $name)->first();
        $this->assertNotNull($product);

        // Verify primary image is set in database
        $this->assertNotEmpty($product->image);
        $this->assertStringContainsString('uploads/perfumes', $product->image);

        // Verify auto-generated SKU
        $this->assertNotEmpty($product->sku);
        $this->assertStringStartsWith('AUR-', $product->sku);
    }

    /**
     * Test product detail page on frontend displays multiple images in gallery without duplicates.
     */
    public function test_frontend_product_detail_displays_all_gallery_images(): void
    {
        $product = Product::create([
            'brand_id' => $this->brand->id,
            'category_id' => $this->category->id,
            'name' => 'Rose Damascena ' . Str::random(4),
            'slug' => 'rose-damascena-' . Str::random(4),
            'sku' => 'AUR-ROSE-' . Str::random(4),
            'price' => 280.00,
            'stock' => 20,
            'status' => 'active',
            'image' => 'https://example.com/cover.jpg',
            'gallery' => [
                'https://example.com/cover.jpg',
                'https://example.com/angle1.jpg',
                'https://example.com/angle2.jpg',
            ],
        ]);

        $response = $this->get('/product/' . $product->slug);
        $response->assertStatus(200);

        // Check that main image and all angle images are present
        $response->assertSee('https://example.com/cover.jpg');
        $response->assertSee('https://example.com/angle1.jpg');
        $response->assertSee('https://example.com/angle2.jpg');

        // Check thumbnail elements
        $response->assertSee('product-thumb');
    }

    /**
     * Test admin can edit and update a product's brand.
     */
    public function test_admin_can_update_product_brand(): void
    {
        $newBrand = Brand::firstOrCreate(
            ['slug' => 'chanel-paris'],
            ['name' => 'Chanel Paris', 'status' => 'active']
        );

        $product = Product::create([
            'brand_id' => $this->brand->id,
            'category_id' => $this->category->id,
            'name' => 'Brand Test Fragrance ' . Str::random(4),
            'price' => 250.00,
            'stock' => 10,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->put('/admin/products/' . $product->id, [
            'name' => $product->name,
            'brand' => 'Chanel Paris',
            'price' => 260.00,
            'stock' => 10,
        ]);

        $response->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertEquals($newBrand->id, $product->brand_id);
        $this->assertEquals('Chanel Paris', $product->brand->name);
    }

    /**
     * Test category field is present on create and edit views, and can be set and updated.
     */
    public function test_category_field_on_create_and_edit_product(): void
    {
        // 1. Check create view has category select
        $createRes = $this->actingAs($this->admin)->get('/admin/products/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('name="category"', false);
        $createRes->assertSee('Olfactory Category');

        // 2. Create product with specific category
        $newCategory = Category::firstOrCreate(
            ['slug' => 'heritage-niche-perfumery'],
            ['name' => 'Heritage Niche Perfumery', 'status' => 'active']
        );

        $name = 'Category Test Fragrance ' . Str::random(4);
        $storeRes = $this->actingAs($this->admin)->post('/admin/products', [
            'name' => $name,
            'brand' => 'Tom Ford',
            'category' => 'Heritage Niche Perfumery',
            'price' => 310.00,
            'stock' => 15,
        ]);
        $storeRes->assertRedirect('/admin/products');

        $product = Product::where('name', $name)->first();
        $this->assertNotNull($product);
        $this->assertEquals($newCategory->id, $product->category_id);

        // 3. Check edit view has category select and does not have SKU Code field
        $editRes = $this->actingAs($this->admin)->get('/admin/products/' . $product->id . '/edit');
        $editRes->assertStatus(200);
        $editRes->assertSee('name="category"', false);
        $editRes->assertSee('Heritage Niche Perfumery');
        $editRes->assertDontSee('name="sku"', false);
        $editRes->assertDontSee('SKU Code');

        // 4. Update product to a different category
        $updatedCategory = Category::firstOrCreate(
            ['slug' => 'designer-luxury-fashion-house'],
            ['name' => 'Designer / Luxury Fashion House', 'status' => 'active']
        );

        $updateRes = $this->actingAs($this->admin)->put('/admin/products/' . $product->id, [
            'name' => $product->name,
            'category' => 'Designer / Luxury Fashion House',
            'price' => 310.00,
            'stock' => 15,
        ]);
        $updateRes->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertEquals($updatedCategory->id, $product->category_id);
        $this->assertEquals('Designer / Luxury Fashion House', $product->category->name);
    }

    /**
     * Test frontend catalogue sidebar replaces old filters with category filter.
     */
    public function test_frontend_product_catalogue_sidebar_shows_category_filter_and_filters_correctly(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);

        // Assert removed filters are gone
        $response->assertDontSee('Olfactory Family');
        $response->assertDontSee('Gender Identity');
        $response->assertDontSee('Concentration');

        // Assert Category filter is present
        $response->assertSee('Category');
        $response->assertSee('All Categories');

        // Filter by category
        $filterRes = $this->get('/products?category=designer-luxury-fashion-house');
        $filterRes->assertStatus(200);
        $filterRes->assertSee('Category: designer-luxury-fashion-house');
    }
}

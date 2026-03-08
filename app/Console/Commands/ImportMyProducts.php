<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Botble\ACL\Models\User;
use Botble\Ecommerce\Models\Product;
use Botble\Ecommerce\Models\ProductCategory;
use Botble\Ecommerce\Models\Brand;
use Botble\Slug\Models\Slug;
use Exception;

class ImportMyProducts extends Command
{
    protected $signature = 'product:import';
    protected $description = 'Import products from storage/app/products_to_import.csv';

    public function handle()
    {
        $adminId = 2; // The Admin ID we found
        $adminType = User::class;
        $csvPath = storage_path('app/products_to_import.csv');

        if (!file_exists($csvPath)) {
            $this->error("Error: File not found at storage/app/products_to_import.csv");
            return 1;
        }

        $fileHandle = fopen($csvPath, 'r');
        if (!$fileHandle) {
            $this->error("Error: Could not open file.");
            return 1;
        }

        $headers = array_map('trim', fgetcsv($fileHandle, 2000, ','));
        $this->info("Headers found: " . implode(', ', $headers));

        $rowCount = 0;
        $importedCount = 0;

        DB::beginTransaction();
        $this->info("Starting import transaction...");

        try {
            while (($row = fgetcsv($fileHandle, 2000, ',')) !== FALSE) {
                $rowCount++;
                if (count($headers) !== count($row)) {
                    $this->warn("Skipping row $rowCount: Column count mismatch.");
                    continue;
                }

                $data = array_combine($headers, $row);

                // --- 1. Get Category ---
                $categoryName = trim($data['Categories']);
                if (empty($categoryName)) {
                    $this->warn("Skipping row $rowCount: No category specified for " . $data['Name']);
                    continue;
                }
                $category = ProductCategory::firstOrCreate(['name' => $categoryName]);

                // --- 2. Get Brand (if exists) ---
                $brandId = null;
                if (!empty($data['Brand'])) {
                    $brand = Brand::firstOrCreate(['name' => trim($data['Brand'])]);
                    $brandId = $brand->id;
                }

                // --- 3. Handle Images ---
                    $productImage = !empty(trim($data['Image'])) ? trim($data['Image']) : null;
                    
                    $productGallery = [];
                    if (!empty($data['Images'])) {
                        $productGallery = array_map('trim', explode(',', trim($data['Images'])));
                        $productGallery = array_filter(array_unique($productGallery));
                    }

                    // NEW FIX: Check if the main image URL is too long for the 'image' column
                    if ($productImage && strlen($productImage) > 191) {
                        // URL is too long. Move it to the gallery.
                        array_unshift($productGallery, $productImage); // Adds to the *beginning* of the gallery
                        $productGallery = array_filter(array_unique($productGallery)); // Re-filter just in case
                        $productImage = null; // Set the main image to null
                    }

                // --- 4. Create Product ---
                $product = Product::create([
                    'name' => trim($data['Name']),
                    'description' => trim($data['Description']),
                    'content' => trim($data['Content']),
                    'status' => strtolower(trim($data['Status'])) ?: 'published',
                    'price' => (float) $data['Price'] ?: 0,
                    'sale_price' => (float) $data['Sale Price'] ?: null,
                    'quantity' => (int) $data['Quantity'] ?: 0,
                    'sku' => trim($data['SKU']),
                    'image' => $productImage,
                    'images' => json_encode($productGallery),
                    'brand_id' => $brandId,
                    'with_storehouse_management' => (strtoupper(trim($data['With Storehouse Management'])) === 'TRUE' ? 1 : 0),
                    'stock_status' => trim($data['Stock Status']) ?: 'in_stock',
                    'product_type' => trim($data['Product Type']) ?: 'physical',
                    'created_by_id' => $adminId,
                    'created_by_type' => $adminType,
                    'store_id' => 0, // Admin product
                    'minimum_order_quantity' => (int) $data['Minimum Order Quantity'] ?: 1,
                    'maximum_order_quantity' => (int) $data['Maximum Order Quantity'] ?: 99999,
                ]);

                // --- 5. Attach Category ---
                $product->categories()->sync([$category->id]);

                // --- 6. Create Slug ---
                Slug::create([
                    'key' => trim($data['Slug']),
                    'reference_id' => $product->id,
                    'reference_type' => Product::class,
                    'prefix' => 'products',
                ]);

                $importedCount++;
                $this->info("Imported ($importedCount/$rowCount): " . $product->name);
            }

            DB::commit();
            $this->info("----------------------------------------");
            $this->info("Success! Committed to database.");
            $this->info("Imported $importedCount out of $rowCount total rows.");

        } catch (Exception $e) {
            DB::rollBack();
            $this->error("----------------------------------------");
            $this->error("Error on row $rowCount: " . $e->getMessage());
            $this->error("Import failed. Transaction has been rolled back. No products were added.");
        }

        fclose($fileHandle);
        return 0;
    }
}

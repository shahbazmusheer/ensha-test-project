<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Jenssegers\ImageHash\ImageHash;
use Jenssegers\ImageHash\Implementations\DifferenceHash;

class HashExistingProductImages extends Command
{
    protected $signature = 'products:hash-images';
    protected $description = 'Generate and store perceptual hashes for all existing product images that dont have one.';

    public function handle()
    {
        $hasher = new ImageHash(new DifferenceHash());
        // Get products where image is not the default and hash is null
        $productsToUpdate = Product::where('image_hash', null)
                                    ->where('image', '!=', 'no-image.jpg')
                                    ->get();

        if ($productsToUpdate->count() === 0) {
            $this->info('All product images are already hashed. Nothing to do.');
            return 0;
        }

        $this->info("Found {$productsToUpdate->count()} products to process...");
        $bar = $this->output->createProgressBar($productsToUpdate->count());
        $bar->start();

        foreach ($productsToUpdate as $product) {
            $imagePath = public_path('uploads/images/' . $product->image);

            if (file_exists($imagePath)) {
                $hash = $hasher->hash($imagePath);
                $product->image_hash = $hash;
                $product->save();
            } else {
                $this->warn("\nWarning: Image file not found for product #{$product->id}: {$product->image}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->info("\nDone. All existing product images have been hashed.");
        return 0;
    }
}

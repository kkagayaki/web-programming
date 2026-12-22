<?php
namespace App\Jobs;

use App\Mail\NewProductMail;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

final class SendNewProductEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 5;
    public int $timeout = 30;

    public function __construct(public int $productId)
    {
        $this->onQueue('mail')->afterCommit();
    }

    public function handle(): void
    {
        $product = Product::find($this->productId);
        if (!$product) {
            return;
        }

        Mail::to(config('mail.new_product_to'))->send(new NewProductMail(
            $product->title, route('catalog.show', $product->slug),
        ));
    }
}

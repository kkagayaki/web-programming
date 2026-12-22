<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final class ProductCreated implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    public function __construct(private int $id, private string $title, private string $url) {}

    public function broadcastQueue(): string { return 'broadcasts'; }
    public function broadcastOn(): Channel { return new Channel('products'); }
    public function broadcastAs(): string { return 'product.created'; }
    public function broadcastWith(): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'url' => $this->url];
    }
}

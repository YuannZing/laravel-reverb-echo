<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // langsung kirim, tidak antri
use Illuminate\Queue\SerializesModels;

class ProposalUpdated implements ShouldBroadcastNow
{
    use SerializesModels;
    public $connection = 'sync';


    public function __construct(
        public int $proposalId,
        public ?string $title,
        public ?string $content,
        public ?string $closing,
        public string $editorId
    ) {}

    public function broadcastOn(): Channel
    {
        // Channel publik: proposal.{id}
        return new Channel('proposal.' . $this->proposalId);
    }

    public function broadcastAs(): string
    {
        // Nama event di frontend → .listen('.ProposalUpdated', ...)
        return 'ProposalUpdated';
    }

    // Pastikan payload ringkas & eksplisit
    public function broadcastWith(): array
    {
        return [
            'id'      => $this->proposalId,
            'title'   => $this->title,
            'content' => $this->content,
            'closing' => $this->closing,
            'editorId'=> $this->editorId,
        ];
    }
}

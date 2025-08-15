<?php

// app/Events/ProposalPatched.php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class ProposalPatched implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(
        public int $proposalId,
        public array $patch
    ) {}

    public function broadcastOn()
    {
        return new Channel("proposal.{$this->proposalId}");
    }

    public function broadcastAs()
    {
        return 'ProposalPatched';
    }
}

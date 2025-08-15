<?php

use App\Models\Proposal;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
// Broadcast::channel('proposal.{proposalId}', function ($user, $proposalId) {
//     $proposal = Proposal::find($proposalId);
//     return $proposal && $user->can('view', $proposal);
// });

// Broadcast::channel('proposal.{proposalId}', function ($user, $proposalId) {
//     return $user->can('view', Proposal::find($proposalId));
// });

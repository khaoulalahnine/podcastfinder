<?php

namespace App\Policies;

use App\Models\Podcast;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PodcastPolicy
{
   public function update(User $user, Podcast $podcast){
    return $user->role==='admin' || $user->id === $podcast->host_id;
}

}

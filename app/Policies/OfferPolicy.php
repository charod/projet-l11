<?php

namespace App\Policies;

use App\Models\Offer;
use App\Models\User;

class OfferPolicy
{
    public function manage(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id
            || (int) $user->id === (int) $offer->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id;
    }

    public function delete(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->user_id;
    }

    public function restore(User $user, Offer $offer): bool
    {
        return false;
    }

    public function forceDelete(User $user, Offer $offer): bool
    {
        return false;
    }

    public function accept(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id;
    }

    public function reject(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id;
    }

    public function confirmPayment(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id;
    }

    public function relance(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->article->user_id;
    }

    public function canceled(User $user, Offer $offer): bool
    {
        return (int) $user->id === (int) $offer->user_id;
    }
}
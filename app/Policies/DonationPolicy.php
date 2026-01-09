<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    /**
     * Create a new policy instance.
     */
    public function viewAny(User $user): bool
    {
        // Autoriser tous les utilisateurs authentifiés à voir la liste
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Donation $donation): bool
    {
        // Autoriser tous les utilisateurs à voir un article
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Autoriser tout utilisateur authentifié à créer
        return $user !== null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Donation $donation): bool
    {
        // Seul le propriétaire peut modifier
        return $user->id === $donation->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Donation $donation): bool
    {
        // Seul le propriétaire peut supprimer
        return $user->id === $donation->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Donation $donation): bool
    {
        // Seul l'admin peut restaurer (exemple)
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Donation $donation): bool
    {
        // Seul l'admin peut supprimer définitivement
        return $user->isAdmin();
    }
}

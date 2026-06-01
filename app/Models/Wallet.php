<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Assurez-vous d'importer User
use App\Models\WalletTransaction; // Assurez-vous d'importer WalletTransaction

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Dépose un montant (en centimes) dans le portefeuille et enregistre la transaction.
     *
     * @param int $amountInCents Le montant à déposer, en centimes.
     * @param string $description La description de la transaction.
     * @return void
     */
    public function deposit(int $amountInCents, string $description = 'Dépôt dans le portefeuille')
    {
        $this->balance += $amountInCents;
        $this->save();

        // Enregistrer la transaction associée
        $this->user->walletTransactions()->create([
            'amount' => $amountInCents,
            'type' => 'credit',
            'description' => $description,
            // 'wallet_id' => $this->id, // Optionnel: Si vous voulez lier la transaction directement au portefeuille
                                      // mais la relation user->walletTransactions() suffit souvent
        ]);
    }

    /**
     * Retire un montant (en centimes) du portefeuille et enregistre la transaction.
     *
     * @param int $amountInCents Le montant à retirer, en centimes.
     * @param string $description La description de la transaction.
     * @return void
     */
    public function withdraw(int $amountInCents, string $description = 'Retrait du portefeuille')
    {
        // Vous pouvez ajouter une vérification de solde ici si elle n'est pas déjà faite dans le contrôleur
        if ($this->balance < $amountInCents) {
            throw new \Exception('Solde insuffisant pour ce retrait.');
        }

        $this->balance -= $amountInCents;
        $this->save();

        // Enregistrer la transaction associée
        $this->user->walletTransactions()->create([
            'amount' => $amountInCents,
            'type' => 'debit',
            'description' => $description,
        ]);
    }

    public function transactions()
    {
        // Renvoie toutes les transactions associées à ce portefeuille via l'utilisateur
        // Ou si vous avez une colonne `wallet_id` dans `wallet_transactions`
        return $this->hasMany(WalletTransaction::class, 'wallet_id'); 
    }
    public function walletTransactions()
    {
        // Renvoie toutes les transactions associées à ce portefeuille via l'utilisateur
        return $this->hasMany(WalletTransaction::class, 'user_id'); 
    }
}
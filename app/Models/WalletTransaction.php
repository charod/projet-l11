<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Assurez-vous d'importer User

class WalletTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'type', // 'credit' or 'debit'
        'description',
        // 'wallet_id', // Si vous l'ajoutez pour lier directement à Wallet
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Si vous avez ajouté wallet_id dans la table wallet_transactions
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
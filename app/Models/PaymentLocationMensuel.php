<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property int $maisonlocation_id
 * @property string $description
 * @property string $total_payment_mensuel
 * @property double $montant
 * @property \Carbon\Carbon $date_paiement
 * @property \Carbon\Carbon $deleted_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class PaymentLocationMensuel extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'maisonlocation_id' => 'integer',
        'montant' => 'double',
        'date_paiement' => 'date',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function maisonlocation()
    {
        return $this->belongsTo(MaisonLocation::class);
    }

    public function order(){
        return $this->belongsTo(Order::class);
    }

    public function periode(){
        return $this->belongsTo( PeriodePaimentLocation::class,'periode_paiement_id');
    }

    /**
     * Paiements qui comptent réellement : ceux dont la facture n'est pas annulée.
     */
    public function scopeActifs($query)
    {
        return $query->whereDoesntHave('order', function ($q) {
            $q->where('is_cancelled', '<>', 0);
        });
    }

    /**
     * Paiements ayant une facture, y compris ceux supprimés lors d'une annulation.
     */
    public function scopeAvecFactures($query)
    {
        return $query->withTrashed()->whereHas('order')->with('order')->orderBy('id');
    }

}

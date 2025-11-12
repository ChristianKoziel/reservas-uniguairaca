<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'sala_id',
        'user_id',
        'data_inicio',
        'data_fim',
        'motivo',
        'status'
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_fim' => 'datetime',
    ];

    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDisponivel($query, $salaId, $dataInicio, $dataFim, $excludeId = null)
    {
        return $query->where('sala_id', $salaId)
            ->where('status', 'confirmada')
            ->where(function($q) use ($dataInicio, $dataFim) {
                $q->whereBetween('data_inicio', [$dataInicio, $dataFim])
                  ->orWhereBetween('data_fim', [$dataInicio, $dataFim])
                  ->orWhere(function($q) use ($dataInicio, $dataFim) {
                      $q->where('data_inicio', '<=', $dataInicio)
                        ->where('data_fim', '>=', $dataFim);
                  });
            })
            ->when($excludeId, function($q) use ($excludeId) {
                $q->where('id', '!=', $excludeId);
            });
    }
}
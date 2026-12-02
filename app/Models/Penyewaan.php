<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Penyewaan extends Model
{
    use HasFactory;

    protected $table = 'penyewaan';
    protected $primaryKey = 'idsewa';

    protected $guarded = [];

    protected static function booted(): void
    {
        static::updated(function (Penyewaan $penyewaan) {
            if (! $penyewaan->wasChanged('status')) {
                return;
            }

            $oldStatus = $penyewaan->getOriginal('status');
            $newStatus = $penyewaan->status;

            $details = DB::table('penyewaan_detail')
                ->where('idsewa', $penyewaan->idsewa)
                ->get();

            if ($oldStatus !== 'disewa' && $newStatus === 'disewa') {
                foreach ($details as $detail) {
                    DB::table('alat')
                        ->where('idalat', $detail->idalat)
                        ->decrement('stok', $detail->jumlah);
                }
            } elseif ($oldStatus === 'disewa' && $newStatus !== 'disewa') {
                foreach ($details as $detail) {
                    DB::table('alat')
                        ->where('idalat', $detail->idalat)
                        ->increment('stok', $detail->jumlah);
                }
            }
        });

        static::deleting(function (Penyewaan $penyewaan) {
            $details = DB::table('penyewaan_detail')
                ->where('idsewa', $penyewaan->idsewa)
                ->get();

            foreach ($details as $detail) {
                DB::table('alat')
                    ->where('idalat', $detail->idalat)
                    ->increment('stok', $detail->jumlah);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(PenyewaanDetail::class, 'idsewa', 'idsewa');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_sewa', 'idsewa');
    }
}

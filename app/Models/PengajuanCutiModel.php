<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('table_pengajuan_cuti')]
#[Fillable([
    'id_pelapor',
    'status',
    'start_date',
    'end_date',
    'reason',
    'file_path',
    'id_admin',
    'admin_reason',
])]
class PengajuanCutiModel extends Model
{

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pelapor', 'id');
    }

    public function verifikasiAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id');
    }
}

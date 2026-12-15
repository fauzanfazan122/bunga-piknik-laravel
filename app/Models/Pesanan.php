<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'tb_pesanan';

    protected $fillable = [
        'kode', 'user_id', 'jenis', 'status', 'status_pembayaran',
        'nama_penerima', 'no_hp', 'alamat', 'catatan', 'metode_pengiriman', 'status_pengantaran',
        'biaya_pengiriman', 'subtotal', 'total', 'lama_sewa', 'tanggal_sewa',
        'tanggal_pengembalian', 'ktp_path', 'bukti_pembayaran_path', 'bukti_dikirim_pada'
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sewa' => 'date',
            'tanggal_pengembalian' => 'date',
            'bukti_dikirim_pada' => 'datetime',
            'biaya_pengiriman' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2'
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class, 'pesanan_id');
    }

    public function getBisaDiulasAttribute(): bool
    {
        if ($this->status_pembayaran !== 'terverifikasi') {
            return false;
        }

        $statusTersimpan = $this->attributes['status'] ?? null;

        return $this->jenis === 'penyewaan'
            ? $statusTersimpan === 'sudah_dikembalikan'
            : $statusTersimpan === 'selesai';
    }

    public function getStatusAttribute(): ?string
    {
        $status = $this->attributes['status'] ?? null;

        if ($this->jenis !== 'penyewaan') {
            return $status;
        }

        if ($status === 'dibatalkan') {
            return $status;
        }

        if ($status === 'sudah_dikembalikan') {
            return 'sudah_dikembalikan';
        }

        if ($status === 'selesai') {
            return 'sudah_dikembalikan';
        }

        if (in_array($status, ['diproses', 'dikirim'], true)) {
            $status = 'sedang_disewa';
        }

        if ($status === 'sedang_disewa' && $this->tanggal_pengembalian && today()->gte($this->tanggal_pengembalian)) {
            return 'belum_dikembalikan';
        }

        return $status;
    }

    public function getStatusPenyewaanAttribute(): ?string
    {
        if ($this->jenis !== 'penyewaan') {
            return null;
        }

        return $this->status;
    }

    public function getStatusPenyewaanLabelAttribute(): ?string
    {
        return [
            'menunggu_pembayaran' => 'Menunggu pembayaran',
            'belum_dimulai' => 'Belum dimulai',
            'sedang_disewa' => 'Sedang disewa',
            'belum_dikembalikan' => 'Belum dikembalikan',
            'sudah_dikembalikan' => 'Sudah dikembalikan',
            'dibatalkan' => 'Dibatalkan',
        ][$this->status_penyewaan] ?? null;
    }

    public function getJumlahHariTerlambatAttribute(): int
    {
        if ($this->jenis !== 'penyewaan'
            || $this->status_pembayaran !== 'terverifikasi'
            || $this->status === 'dibatalkan'
            || !$this->tanggal_pengembalian) {
            return 0;
        }

        $statusTersimpan = $this->attributes['status'] ?? null;
        $tanggalAkhir = in_array($statusTersimpan, ['sudah_dikembalikan', 'selesai'], true)
            ? ($this->updated_at ?? today())
            : today();

        return $tanggalAkhir->gt($this->tanggal_pengembalian)
            ? (int) $this->tanggal_pengembalian->diffInDays($tanggalAkhir)
            : 0;
    }

    public function getDendaKeterlambatanAttribute(): int
    {
        if ($this->jumlah_hari_terlambat < 1 || (int) $this->lama_sewa < 1) {
            return 0;
        }

        $tarifPerHari = (float) $this->subtotal / (int) $this->lama_sewa;

        return (int) ceil($tarifPerHari * 1.1 * $this->jumlah_hari_terlambat);
    }

    public function getBisaDihapusRiwayatAttribute(): bool
    {
        if ($this->status === 'dibatalkan') {
            return true;
        }

        return $this->jenis === 'penyewaan'
            ? $this->status === 'sudah_dikembalikan'
            : $this->status === 'selesai';
    }

}

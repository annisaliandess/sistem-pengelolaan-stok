<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PacificJayaController extends Controller
{
    private const DEFAULT_TARGET_MARGIN = 15.0;
    private const ADMIN_BACKUP_LIMIT = 20000000.0;

    private function currentUser()
    {
        $idPengguna = session('id_pengguna');
        if (!$idPengguna) {
            return null;
        }

        return DB::table('pengguna')
            ->where('id_pengguna', $idPengguna)
            ->where('status_aktif', 1)
            ->first();
    }

    private function denyAccess(string $message): never
    {
        abort(403, $message);
    }

    private function hashPassword(string $plain): string
    {
        if (defined('PASSWORD_ARGON2ID')) {
            return Hash::driver('argon2id')->make($plain);
        }

        return Hash::make($plain);
    }

    private function verifyPassword(string $plain, string $hashed): bool
    {
        if (str_starts_with($hashed, '$argon2id$')) {
            return Hash::driver('argon2id')->check($plain, $hashed);
        }
        if (str_starts_with($hashed, '$argon2i$')) {
            return Hash::driver('argon2')->check($plain, $hashed);
        }
        if (str_starts_with($hashed, '$2y$') || str_starts_with($hashed, '$2a$') || str_starts_with($hashed, '$2b$')) {
            return Hash::driver('bcrypt')->check($plain, $hashed);
        }

        return false;
    }

    private function recordAuditLog($actor, string $action, string $target, string $details, string $status = 'SUCCESS'): void
    {
        try {
            $entry = [
                'timestamp' => now()->format('Y-m-d H:i:s'),
                'id_pengguna' => $actor->id_pengguna ?? null,
                'nama' => $actor->nama ?? null,
                'username' => $actor->username ?? 'guest',
                'peran' => $actor->peran ?? 'guest',
                'ip' => request()?->ip() ?? '127.0.0.1',
                'action' => $action,
                'target' => $target,
                'status' => $status,
                'details' => $details,
            ];

            $path = storage_path('logs/pacific_audit.log');
            $dir = dirname($path);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            file_put_contents($path, json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            // Jangan gagalkan transaksi utama hanya karena penulisan file log
        }
    }

    private function readAuditLogs(int $limit = 60): array
    {
        $path = storage_path('logs/pacific_audit.log');
        if (!file_exists($path)) {
            return [];
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            return [];
        }

        $recent = array_slice(array_reverse($lines), 0, $limit);
        $parsed = [];
        foreach ($recent as $line) {
            $decoded = json_decode($line, true);
            if (is_array($decoded)) {
                $parsed[] = (object) $decoded;
            }
        }

        return $parsed;
    }

    private function makeNotifId(object $log): string
    {
        return sha1(
            (string) ($log->timestamp ?? '') . '|'
            . (string) ($log->action ?? '') . '|'
            . (string) ($log->actor_id ?? '') . '|'
            . (string) ($log->details ?? '')
        );
    }

    private function readNotifReadState(): array
    {
        $path = storage_path('logs/notif_read_state.json');
        if (!file_exists($path)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function writeNotifReadState(array $state): void
    {
        try {
            $path = storage_path('logs/notif_read_state.json');
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0775, true);
            }
            if (count($state) > 500) {
                $state = array_slice($state, -500, 500, true);
            }
            file_put_contents($path, json_encode($state, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
        } catch (\Throwable $e) {
            // Jangan gagalkan UI jika penulisan status baca bermasalah
        }
    }

    public function markNotificationsRead(Request $request)
    {
        $user = $this->currentUser($request);
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang dapat menandai status baca notifikasi.');
        }

        $state = $this->readNotifReadState();
        $nowStr = now()->format('Y-m-d H:i:s');
        $mode = (string) $request->input('mode', 'single');

        if ($mode === 'all') {
            $logs = $this->readAuditLogs(100);
            foreach ($logs as $log) {
                $id = $this->makeNotifId($log);
                if (!isset($state[$id])) {
                    $state[$id] = $nowStr;
                }
            }
            $this->writeNotifReadState($state);
            return redirect()->route('dashboard', ['tab' => 'notifikasi'])
                ->with('flash_success', 'Semua notifikasi baru telah ditandai dibaca dan dipindahkan ke riwayat.');
        }

        $notifId = trim((string) $request->input('notif_id', ''));
        if ($notifId !== '') {
            $state[$notifId] = $nowStr;
            $this->writeNotifReadState($state);
            return redirect()->route('dashboard', ['tab' => 'notifikasi'])
                ->with('flash_success', 'Notifikasi ditandai sudah dibaca dan dipindahkan ke riwayat.');
        }

        return redirect()->route('dashboard', ['tab' => 'notifikasi']);
    }

    public function landing(Request $request)
    {
        $request->merge(['view_mode' => 'landing']);
        return $this->index($request);
    }

    public function showLogin(Request $request)
    {
        $request->merge(['view_mode' => 'login']);
        return $this->index($request);
    }

    public function logout(Request $request)
    {
        $user = $this->currentUser();
        $this->recordAuditLog($user, 'LOGOUT', $user->username ?? 'session', 'Pengguna keluar dari sesi kerja.');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari sesi kerja.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string|max:255',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $username = trim((string) $request->username);
        $user = DB::table('pengguna')->where('username', $username)->first();

        if (!$user) {
            $this->recordAuditLog(null, 'LOGIN_FAILED', $username, 'Username tidak ditemukan.', 'DENIED');
            return redirect()->route('login')->with('error', 'Username atau kata sandi tidak valid.');
        }

        if ((int) $user->status_aktif !== 1) {
            $this->recordAuditLog($user, 'LOGIN_BLOCKED', $username, 'Percobaan login pada akun nonaktif (status_aktif = 0).', 'BLOCKED');
            return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Owner untuk mengaktifkan akun.');
        }

        if (!$this->verifyPassword((string) $request->password, (string) $user->password)) {
            $this->recordAuditLog($user, 'LOGIN_FAILED', $username, 'Kata sandi tidak cocok (verifikasi hash gagal).', 'DENIED');
            return redirect()->route('login')->with('error', 'Username atau kata sandi tidak valid.');
        }

        $request->session()->regenerate();
        session([
            'id_pengguna' => $user->id_pengguna,
            'nama' => $user->nama,
            'peran' => $user->peran,
        ]);

        $this->recordAuditLog($user, 'LOGIN_SUCCESS', $user->username, "Login berhasil sebagai {$user->peran}.");

        return redirect()->route('dashboard')->with('success', "Selamat datang kembali, {$user->nama}.");
    }

    public function index(Request $request)
    {
        $user = $this->currentUser();
        $viewMode = $request->input('view_mode', $request->query('mode', $user ? 'dashboard' : 'landing'));

        if ($viewMode === 'dashboard' && !$user) {
            $viewMode = 'landing';
        }

        $isOwner = $user && $user->peran === 'owner';
        $isAdmin = $user && $user->peran === 'admin';
        $isGudang = $user && $user->peran === 'gudang';
        $isKasir = $user && $user->peran === 'kasir';
        $canSeeCost = $isOwner || $isAdmin;

        // Daftar pengguna tanpa kolom password hash (khusus Owner yang mengelola akun)
        $semuaPengguna = $isOwner
            ? DB::table('pengguna')
                ->select('id_pengguna', 'nama', 'username', 'peran', 'status_aktif')
                ->orderBy('id_pengguna')
                ->get()
            : collect();

        // Data Supplier + nomor telepon utama & daftar nomor dari tabel telepon_supplier
        $teleponMap = DB::table('telepon_supplier')
            ->select('id_telepon', 'id_supplier', 'no_telepon', 'keterangan')
            ->orderBy('id_telepon')
            ->get()
            ->groupBy('id_supplier');

        $suppliers = DB::table('supplier')->orderBy('nama_supplier')->get()->map(function ($s) use ($teleponMap) {
            $list = $teleponMap->get($s->id_supplier, collect());
            $utama = $list->firstWhere('keterangan', 'Utama') ?? $list->first();
            $s->no_telepon = $utama ? $utama->no_telepon : '-';
            $s->daftar_telepon = $list;
            return $s;
        });

        // Filter Katalog Landing Page (memanfaatkan idx_barang_nama)
        $q = trim((string) $request->query('q', ''));
        $satuanFilter = $request->query('satuan', '');
        $statusFilter = $request->query('status', '');

        $barangColumns = $canSeeCost
            ? ['kode_barang', 'nama_barang', 'kategori', 'satuan', 'harga_modal', 'harga_jual', 'stok', 'stok_minimum', 'tanggal_update_harga']
            : ['kode_barang', 'nama_barang', 'kategori', 'satuan', 'harga_jual', 'stok', 'stok_minimum', 'tanggal_update_harga'];

        $barangs = DB::table('barang')
            ->select($barangColumns)
            ->orderBy('nama_barang')
            ->get();
        $barangByKode = $barangs->keyBy('kode_barang');

        $katalogPublik = DB::table('barang')
            ->select($barangColumns)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_barang', 'like', "%{$q}%")
                        ->orWhere('kode_barang', 'like', "%{$q}%")
                        ->orWhere('kategori', 'like', "%{$q}%");
                });
            })
            ->when($satuanFilter !== '', fn($query) => $query->where('satuan', $satuanFilter))
            ->when($statusFilter === 'aman', fn($query) => $query->whereRaw('stok > stok_minimum'))
            ->when($statusFilter === 'kritis', fn($query) => $query->whereRaw('stok <= stok_minimum'))
            ->orderBy('nama_barang')
            ->get();

        // View 1: v_analisis_fast_slow_moving (+ dukungan filter 30 hari / bulanan untuk pantau dead stock)
        $periodeMoving = $request->query('periode_moving', 'kumulatif');
        if (!in_array($periodeMoving, ['kumulatif', '30_hari', 'bulanan'], true)) {
            $periodeMoving = 'kumulatif';
        }

        $analisisFastSlow = DB::table('v_analisis_fast_slow_moving')->get();

        if ($periodeMoving === 'kumulatif') {
            $rekapPergerakan = $analisisFastSlow->map(function ($row) use ($barangByKode, $canSeeCost) {
                $b = $barangByKode->get($row->kode_barang);
                $row->stok = $b ? (int) $b->stok : (int) $row->stok_tersedia;
                $row->stok_minimum = $b ? (int) $b->stok_minimum : 5;
                $row->harga_modal = ($canSeeCost && $b) ? (float) $b->harga_modal : 0.0;
                $row->harga_jual = $b ? (float) $b->harga_jual : 0.0;
                $row->tanggal_update_harga = $b ? $b->tanggal_update_harga : null;
                return $row;
            })->sortByDesc('total_terjual')->values();
        } else {
            $startDate = $periodeMoving === '30_hari'
                ? now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s')
                : now()->startOfMonth()->startOfDay()->format('Y-m-d H:i:s');

            $terjualPeriode = DB::table('detail_nota as dn')
                ->join('nota as n', 'dn.id_nota', '=', 'n.id_nota')
                ->where('n.tanggal_nota', '>=', $startDate)
                ->select('dn.kode_barang', DB::raw('SUM(dn.jumlah_jual) as total_terjual'))
                ->groupBy('dn.kode_barang')
                ->pluck('total_terjual', 'kode_barang');

            $rekapPergerakan = $barangs->map(function ($b) use ($terjualPeriode, $canSeeCost) {
                $qty = (int) ($terjualPeriode[$b->kode_barang] ?? 0);
                $status = $qty >= 10 ? 'Fast Moving' : ($qty >= 1 ? 'Medium Moving' : 'Slow Moving');
                return (object) [
                    'kode_barang' => $b->kode_barang,
                    'nama_barang' => $b->nama_barang,
                    'kategori' => $b->kategori,
                    'satuan' => $b->satuan,
                    'stok_tersedia' => (int) $b->stok,
                    'stok' => (int) $b->stok,
                    'stok_minimum' => (int) $b->stok_minimum,
                    'harga_modal' => $canSeeCost ? (float) $b->harga_modal : 0.0,
                    'harga_jual' => (float) $b->harga_jual,
                    'tanggal_update_harga' => $b->tanggal_update_harga,
                    'total_terjual' => $qty,
                    'status_pergerakan' => $status,
                ];
            })->sortByDesc('total_terjual')->values();
        }

        $produkTerlaris = $rekapPergerakan->take(6)->values();

        // Pemilihan barang untuk grafik intelijen (khusus Owner & Admin)
        $selectedKode = $request->query('kode_barang_grafik');
        $selectedBarang = $selectedKode
            ? $barangs->firstWhere('kode_barang', $selectedKode)
            : null;
        if (!$selectedBarang) {
            $topKode = $produkTerlaris->first()->kode_barang ?? null;
            $selectedBarang = ($topKode ? $barangs->firstWhere('kode_barang', $topKode) : null) ?? $barangs->first();
        }

        // Data Grafik 1 & 2 (HPP & Proyeksi Stok - hanya Owner & Admin yang memakai harga_modal)
        $chartHargaLabels = [];
        $chartHargaModal = [];
        $chartHargaJual = [];
        $chartHargaModalPrediksi = [];
        $prediksiHargaModalDepan = 0;
        $marginAktual = 0;
        $rekomendasiHargaJualSaatIni = 0;
        $rekomendasiHargaJualDepan = 0;
        $targetMarginAktif = self::DEFAULT_TARGET_MARGIN;

        $chartStokLabels = [];
        $chartStokProyeksi = [];
        $chartBatasMinimum = [];
        $rataRataLakuHarian = 1.5;
        $estimasiHariHabis = 0;
        $leadTimeSupplier = 3;

        if ($selectedBarang && $canSeeCost) {
            $historiBeli = DB::table('detail_po as dp')
                ->join('po', 'dp.id_po', '=', 'po.id_po')
                ->where('dp.kode_barang', $selectedBarang->kode_barang)
                ->orderBy('po.tanggal_po', 'asc')
                ->orderBy('dp.id_detail_po', 'asc')
                ->select('po.tanggal_po', 'dp.harga_beli_satuan')
                ->get();

            $hargaModalAktif = (float) $selectedBarang->harga_modal;
            $hargaJualAktif = (float) $selectedBarang->harga_jual;

            foreach ($historiBeli as $hb) {
                $chartHargaLabels[] = date('d M y', strtotime($hb->tanggal_po));
                $chartHargaModal[] = (float) $hb->harga_beli_satuan;
                $chartHargaJual[] = $hargaJualAktif;
            }

            $tglUpdate = $selectedBarang->tanggal_update_harga
                ? date('d M y', strtotime($selectedBarang->tanggal_update_harga))
                : date('d M y');
            if (empty($chartHargaLabels) || end($chartHargaModal) !== $hargaModalAktif) {
                $chartHargaLabels[] = $tglUpdate;
                $chartHargaModal[] = $hargaModalAktif;
                $chartHargaJual[] = $hargaJualAktif;
            }
            if (count($chartHargaLabels) === 1) {
                array_unshift($chartHargaLabels, 'Awal Periode');
                array_unshift($chartHargaModal, $hargaModalAktif);
                array_unshift($chartHargaJual, $hargaJualAktif);
            }

            $n = count($chartHargaModal);
            $last = (float) $chartHargaModal[$n - 1];
            $prev = $n >= 2 ? (float) $chartHargaModal[$n - 2] : $last;
            $delta = $last - $prev;
            $prediksiHargaModalDepan = round(max(0, $last + ($delta * 0.85)));

            $chartHargaModalPrediksi = array_fill(0, $n, null);
            $chartHargaModalPrediksi[$n - 1] = $last;
            $chartHargaLabels[] = 'Proyeksi';
            $chartHargaModal[] = null;
            $chartHargaJual[] = $hargaJualAktif;
            $chartHargaModalPrediksi[] = $prediksiHargaModalDepan;

            if ($hargaModalAktif > 0) {
                $marginAktual = round((($hargaJualAktif - $hargaModalAktif) / $hargaModalAktif) * 100, 1);
            }
            $rekomendasiHargaJualSaatIni = round($hargaModalAktif * (1 + ($targetMarginAktif / 100)));
            $rekomendasiHargaJualDepan = round($prediksiHargaModalDepan * (1 + ($targetMarginAktif / 100)));

            $latestPoSupplier = DB::table('detail_po as dp')
                ->join('po', 'dp.id_po', '=', 'po.id_po')
                ->join('supplier as s', 'po.id_supplier', '=', 's.id_supplier')
                ->where('dp.kode_barang', $selectedBarang->kode_barang)
                ->orderByDesc('po.tanggal_po')
                ->select('s.lead_time_hari')
                ->first();
            $leadTimeSupplier = $latestPoSupplier ? (int) $latestPoSupplier->lead_time_hari : 3;

            $totalTerjualRow = DB::table('v_analisis_fast_slow_moving')
                ->where('kode_barang', $selectedBarang->kode_barang)
                ->first();
            $totalTerjual = $totalTerjualRow ? (int) $totalTerjualRow->total_terjual : 0;

            $rataRataLakuHarian = max(1, round($totalTerjual / 7, 1));
            $stokSekarang = (float) $selectedBarang->stok;
            $estimasiHariHabis = $rataRataLakuHarian > 0 ? round($stokSekarang / $rataRataLakuHarian, 1) : 99;

            for ($hari = 0; $hari <= 7; $hari++) {
                $chartStokLabels[] = $hari === 0 ? 'Hari Ini' : "H+{$hari}";
                $proyeksi = max(0, round($stokSekarang - ($rataRataLakuHarian * $hari), 1));
                $chartStokProyeksi[] = $proyeksi;
                $chartBatasMinimum[] = (int) $selectedBarang->stok_minimum;
            }
        }

        // Daftar Purchase Order & detailnya (tidak dibuka ke peran Kasir; Gudang hanya butuh PO aktif tanpa biaya modal)
        $daftarPo = collect();
        $detailPoMap = collect();
        if ($isOwner || $isAdmin || $isGudang) {
            $daftarPo = DB::table('po')
                ->join('supplier', 'po.id_supplier', '=', 'supplier.id_supplier')
                ->join('pengguna', 'po.id_pengguna', '=', 'pengguna.id_pengguna')
                ->select(
                    'po.id_po',
                    'po.nomor_po',
                    'po.tanggal_po',
                    'po.id_supplier',
                    'po.id_pengguna',
                    'po.status_po',
                    DB::raw($canSeeCost ? 'po.total_po' : '0 as total_po'),
                    'supplier.nama_supplier',
                    'supplier.lead_time_hari',
                    'pengguna.nama as nama_pembuat'
                )
                ->orderByDesc('po.id_po')
                ->get();

            $detailPoMap = DB::table('detail_po')
                ->join('barang', 'detail_po.kode_barang', '=', 'barang.kode_barang')
                ->select(
                    'detail_po.id_detail_po',
                    'detail_po.id_po',
                    'detail_po.kode_barang',
                    'detail_po.jumlah_pesan',
                    DB::raw($canSeeCost ? 'detail_po.harga_beli_satuan' : '0 as harga_beli_satuan'),
                    DB::raw($canSeeCost ? 'detail_po.subtotal' : '0 as subtotal'),
                    'barang.nama_barang',
                    'barang.satuan'
                )
                ->get()
                ->groupBy('id_po');
        }

        // Daftar Penerimaan Barang (tabel penerimaan + detail_penerimaan)
        $daftarPenerimaan = ($isOwner || $isAdmin || $isGudang)
            ? DB::table('penerimaan as p')
                ->join('po', 'p.id_po', '=', 'po.id_po')
                ->join('supplier as s', 'po.id_supplier', '=', 's.id_supplier')
                ->join('pengguna as u', 'p.id_pengguna', '=', 'u.id_pengguna')
                ->join('detail_penerimaan as dp', 'p.id_penerimaan', '=', 'dp.id_penerimaan')
                ->join('barang as b', 'dp.kode_barang', '=', 'b.kode_barang')
                ->select(
                    'p.id_penerimaan',
                    'p.no_surat_jalan',
                    'p.tanggal_terima',
                    'p.catatan',
                    'po.nomor_po',
                    's.nama_supplier',
                    'u.nama as petugas',
                    'dp.kode_barang',
                    'dp.jumlah_diterima',
                    'dp.kondisi_barang',
                    'b.nama_barang',
                    'b.satuan'
                )
                ->orderByDesc('p.id_penerimaan')
                ->get()
            : collect();

        // Daftar Nota Penjualan (tabel nota + detail_nota - hanya untuk Owner, Admin, & Kasir)
        $daftarPenjualan = ($isOwner || $isAdmin || $isKasir)
            ? DB::table('nota as n')
                ->join('pengguna as u', 'n.id_pengguna', '=', 'u.id_pengguna')
                ->join('detail_nota as dn', 'n.id_nota', '=', 'dn.id_nota')
                ->join('barang as b', 'dn.kode_barang', '=', 'b.kode_barang')
                ->select(
                    'n.id_nota',
                    'n.nomor_nota',
                    'n.tanggal_nota',
                    'n.nama_pelanggan',
                    'n.metode_kirim',
                    'n.alamat_kirim',
                    'n.total_nota',
                    'u.nama as kasir',
                    'dn.kode_barang',
                    'dn.jumlah_jual',
                    'dn.harga_jual_satuan',
                    'dn.subtotal',
                    'b.nama_barang',
                    'b.satuan'
                )
                ->orderByDesc('n.id_nota')
                ->get()
            : collect();
        $detailNotaMap = $daftarPenjualan->groupBy('id_nota');

        // Daftar Koreksi Stok / Opname (tabel koreksi + detail_koreksi)
        $daftarKoreksi = ($isOwner || $isAdmin || $isGudang)
            ? DB::table('koreksi as k')
                ->join('pengguna as u', 'k.id_pengguna', '=', 'u.id_pengguna')
                ->join('detail_koreksi as dk', 'k.id_koreksi', '=', 'dk.id_koreksi')
                ->join('barang as b', 'dk.kode_barang', '=', 'b.kode_barang')
                ->select(
                    'k.id_koreksi',
                    'k.nomor_koreksi',
                    'k.tanggal_koreksi',
                    'k.keterangan',
                    'u.nama as petugas',
                    'dk.kode_barang',
                    'dk.stok_sistem',
                    'dk.stok_fisik',
                    'dk.selisih',
                    'dk.alasan_koreksi',
                    'b.nama_barang',
                    'b.satuan'
                )
                ->orderByDesc('k.id_koreksi')
                ->get()
            : collect();

        // Referensi Harga & Margin (khusus Owner & Admin)
        $daftarHargaBarang = collect();
        if ($canSeeCost) {
            $latestPoByBarang = DB::table('detail_po as dp')
                ->join('po', 'dp.id_po', '=', 'po.id_po')
                ->join('supplier as s', 'po.id_supplier', '=', 's.id_supplier')
                ->orderByDesc('po.tanggal_po')
                ->orderByDesc('dp.id_detail_po')
                ->select('dp.kode_barang', 'dp.harga_beli_satuan', 'po.tanggal_po', 's.nama_supplier')
                ->get()
                ->unique('kode_barang')
                ->keyBy('kode_barang');

            $daftarHargaBarang = $barangs->map(function ($b) use ($latestPoByBarang) {
                $poRef = $latestPoByBarang->get($b->kode_barang);
                $modal = (float) $b->harga_modal;
                $jual = (float) $b->harga_jual;
                $b->margin_persen = $modal > 0 ? round((($jual - $modal) / $modal) * 100, 1) : 0;
                $b->supplier_terakhir = $poRef ? $poRef->nama_supplier : 'Pembelian Umum';
                $b->harga_po_terakhir = $poRef ? (float) $poRef->harga_beli_satuan : $modal;
                return $b;
            })->sortByDesc('tanggal_update_harga')->values();
        }

        // View 2: v_laporan_mutasi_stok (Owner, Admin, Gudang; untuk Kasir hanya info masuk hari ini)
        $rawMutasi = DB::table('v_laporan_mutasi_stok')
            ->orderByDesc('tanggal')
            ->get();
        $semuaMutasi = ($isOwner || $isAdmin || $isGudang) ? $rawMutasi : collect();

        $mutasiTglAwal = trim((string) $request->query('mutasi_tgl_awal', ''));
        $mutasiTglAkhir = trim((string) $request->query('mutasi_tgl_akhir', ''));
        $mutasiJenis = trim((string) $request->query('mutasi_jenis', ''));
        $mutasiPetugas = trim((string) $request->query('mutasi_petugas', ''));

        $daftarMutasi = $semuaMutasi->filter(function ($m) use ($mutasiTglAwal, $mutasiTglAkhir, $mutasiJenis, $mutasiPetugas) {
            $tgl = substr((string) $m->tanggal, 0, 10);
            if ($mutasiTglAwal !== '' && $tgl < $mutasiTglAwal) {
                return false;
            }
            if ($mutasiTglAkhir !== '' && $tgl > $mutasiTglAkhir) {
                return false;
            }
            if ($mutasiJenis !== '' && $m->jenis_mutasi !== $mutasiJenis) {
                return false;
            }
            if ($mutasiPetugas !== '' && $m->petugas !== $mutasiPetugas) {
                return false;
            }
            return true;
        })->values();

        $mutasiPetugasList = $semuaMutasi->pluck('petugas')->filter()->unique()->sort()->values();

        // Peta stok masuk hari ini per kode_barang untuk alert kasir (dari v_laporan_mutasi_stok)
        $hariIni = date('Y-m-d');
        $masukHariIniMap = $rawMutasi
            ->filter(fn($m) => $m->jenis_mutasi === 'Barang Masuk' && str_starts_with((string) $m->tanggal, $hariIni))
            ->groupBy('kode_barang')
            ->map(fn($rows) => $rows->sum('perubahan_stok'));

        // View 3: v_peringatan_stok_minimum (khusus Owner, Admin, Gudang — tanpa harga_modal)
        $peringatanStokMinimum = ($isOwner || $isAdmin || $isGudang)
            ? DB::table('v_peringatan_stok_minimum')->get()
            : collect();
        $stokKritisCount = $peringatanStokMinimum->count();

        // View 4: v_po_butuh_persetujuan (khusus Owner untuk daftar antrean; Admin hanya melihat jumlah status)
        $poButuhPersetujuan = $isOwner
            ? DB::table('v_po_butuh_persetujuan')->get()
            : collect();
        $pendingAccCount = $isOwner
            ? $poButuhPersetujuan->count()
            : ($isAdmin ? DB::table('v_po_butuh_persetujuan')->count() : 0);

        // View 5: v_daftar_pengantaran_kurir (Owner, Gudang, Admin/Kasir; Gudang tanpa total_nota)
        $kurirCols = $isGudang
            ? ['nomor_nota', 'tanggal_nota', 'nama_pelanggan', 'alamat_kirim', 'kasir']
            : ['nomor_nota', 'tanggal_nota', 'nama_pelanggan', 'alamat_kirim', 'kasir', 'total_nota'];
        $daftarPengantaranKurir = $user
            ? DB::table('v_daftar_pengantaran_kurir')
                ->select($kurirCols)
                ->orderByDesc('tanggal_nota')
                ->get()
            : collect();

        // Dataset 3 Grafik Tambahan Chart.js (Stok Menipis, Mutasi Masuk/Keluar/Koreksi, Fast/Medium/Slow Moving)
        $chartKritisLabels = $peringatanStokMinimum->pluck('nama_barang')->values();
        $chartKritisStok = $peringatanStokMinimum->pluck('stok')->map(fn($v) => (int) $v)->values();
        $chartKritisMin = $peringatanStokMinimum->pluck('stok_minimum')->map(fn($v) => (int) $v)->values();

        $chartMutasiLabels = ['Barang Masuk', 'Penjualan', 'Koreksi Stok'];
        $chartMutasiCounts = [
            $semuaMutasi->where('jenis_mutasi', 'Barang Masuk')->count(),
            $semuaMutasi->where('jenis_mutasi', 'Penjualan')->count(),
            $semuaMutasi->where('jenis_mutasi', 'Koreksi Stok')->count(),
        ];
        $chartMutasiVolume = [
            (int) $semuaMutasi->where('jenis_mutasi', 'Barang Masuk')->sum(fn($m) => abs((int) $m->perubahan_stok)),
            (int) $semuaMutasi->where('jenis_mutasi', 'Penjualan')->sum(fn($m) => abs((int) $m->perubahan_stok)),
            (int) $semuaMutasi->where('jenis_mutasi', 'Koreksi Stok')->sum(fn($m) => abs((int) $m->perubahan_stok)),
        ];

        $chartMovingLabels = ['Fast Moving', 'Medium Moving', 'Slow Moving'];
        $chartMovingCounts = [
            $rekapPergerakan->where('status_pergerakan', 'Fast Moving')->count(),
            $rekapPergerakan->where('status_pergerakan', 'Medium Moving')->count(),
            $rekapPergerakan->where('status_pergerakan', 'Slow Moving')->count(),
        ];

        // Ringkasan & Grafik Khusus Kasir (hanya harga jual & penjualan, tanpa harga_modal/margin/PO)
        $ringkasanKasir = [
            'total_nota' => DB::table('nota')->count(),
            'total_omzet' => (float) DB::table('nota')->sum('total_nota'),
            'nota_hari_ini' => DB::table('nota')->whereDate('tanggal_nota', $hariIni)->count(),
            'omzet_hari_ini' => (float) DB::table('nota')->whereDate('tanggal_nota', $hariIni)->sum('total_nota'),
        ];

        $topJualKasir = DB::table('detail_nota as dn')
            ->join('barang as b', 'dn.kode_barang', '=', 'b.kode_barang')
            ->select('b.nama_barang', DB::raw('SUM(dn.jumlah_jual) as total_qty'), DB::raw('SUM(dn.subtotal) as total_omzet'))
            ->groupBy('dn.kode_barang', 'b.nama_barang')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();
        $chartKasirLabels = $topJualKasir->pluck('nama_barang')->values();
        $chartKasirQty = $topJualKasir->pluck('total_qty')->map(fn($v) => (int) $v)->values();
        $chartKasirOmzet = $topJualKasir->pluck('total_omzet')->map(fn($v) => (float) $v)->values();

        // Audit Log & Notifikasi Seluruh Aktivitas Karyawan + Login khusus Owner
        $auditLogs = $isOwner ? $this->readAuditLogs(60) : [];
        $readState = $isOwner ? $this->readNotifReadState() : [];
        $ownerNotifications = $isOwner ? array_slice($auditLogs, 0, 40) : [];
        foreach ($ownerNotifications as $notifLog) {
            $nid = $this->makeNotifId($notifLog);
            $notifLog->notif_id = $nid;
            $notifLog->read_at = $readState[$nid] ?? null;
            $notifLog->is_read = !empty($notifLog->read_at);
        }
        $unreadNotifications = $isOwner
            ? array_values(array_filter($ownerNotifications, fn($log) => !$log->is_read))
            : [];
        $readNotifications = $isOwner
            ? array_values(array_filter($ownerNotifications, fn($log) => $log->is_read))
            : [];
        $unreadNotifCount = count($unreadNotifications);
        $ownerNotifHariIni = $isOwner
            ? count(array_filter($unreadNotifications, fn($log) => str_starts_with((string) ($log->timestamp ?? ''), $hariIni)))
            : 0;
        $loginNotifications = $isOwner
            ? array_slice(array_values(array_filter(
                $this->readAuditLogs(150),
                fn($log) => in_array($log->action ?? '', ['LOGIN_SUCCESS', 'LOGIN_FAILED', 'LOGIN_BLOCKED'], true)
            )), 0, 15)
            : [];
        $loginNotifHariIni = $isOwner
            ? count(array_filter($loginNotifications, fn($log) => str_starts_with((string) ($log->timestamp ?? ''), $hariIni)))
            : 0;

        return view('pacific_jaya', compact(
            'user',
            'viewMode',
            'canSeeCost',
            'semuaPengguna',
            'suppliers',
            'barangs',
            'katalogPublik',
            'q',
            'satuanFilter',
            'statusFilter',
            'periodeMoving',
            'selectedBarang',
            'chartHargaLabels',
            'chartHargaModal',
            'chartHargaJual',
            'chartHargaModalPrediksi',
            'prediksiHargaModalDepan',
            'marginAktual',
            'targetMarginAktif',
            'rekomendasiHargaJualSaatIni',
            'rekomendasiHargaJualDepan',
            'chartStokLabels',
            'chartStokProyeksi',
            'chartBatasMinimum',
            'rataRataLakuHarian',
            'estimasiHariHabis',
            'leadTimeSupplier',
            'rekapPergerakan',
            'produkTerlaris',
            'daftarPo',
            'detailPoMap',
            'daftarPenerimaan',
            'daftarPenjualan',
            'detailNotaMap',
            'daftarKoreksi',
            'daftarHargaBarang',
            'daftarMutasi',
            'mutasiTglAwal',
            'mutasiTglAkhir',
            'mutasiJenis',
            'mutasiPetugas',
            'mutasiPetugasList',
            'masukHariIniMap',
            'peringatanStokMinimum',
            'stokKritisCount',
            'poButuhPersetujuan',
            'pendingAccCount',
            'daftarPengantaranKurir',
            'chartKritisLabels',
            'chartKritisStok',
            'chartKritisMin',
            'chartMutasiLabels',
            'chartMutasiCounts',
            'chartMutasiVolume',
            'chartMovingLabels',
            'chartMovingCounts',
            'ringkasanKasir',
            'chartKasirLabels',
            'chartKasirQty',
            'chartKasirOmzet',
            'auditLogs',
            'ownerNotifications',
            'unreadNotifications',
            'readNotifications',
            'unreadNotifCount',
            'ownerNotifHariIni',
            'loginNotifications',
            'loginNotifHariIni'
        ));
    }

    // =========================================================================
    // MANAJEMEN AKUN PENGGUNA (KHUSUS OWNER)
    // =========================================================================

    public function storePengguna(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang dapat membuat akun pengguna baru.');
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:pengguna,username',
            'password' => 'required|string|min:6|max:100',
            'peran' => 'required|in:owner,admin,kasir,gudang',
            'status_aktif' => 'nullable|boolean',
        ]);

        $idBaru = DB::table('pengguna')->insertGetId([
            'nama' => trim($request->nama),
            'username' => trim($request->username),
            'password' => $this->hashPassword((string) $request->password),
            'peran' => $request->peran,
            'status_aktif' => $request->boolean('status_aktif', true) ? 1 : 0,
        ]);

        $this->recordAuditLog($user, 'USER_CREATE', $request->username, "Membuat akun #{$idBaru} peran {$request->peran}.");

        return redirect()->route('dashboard', ['tab' => 'pengguna'])->with('success', "Akun {$request->username} berhasil dibuat dengan hash Argon2id.");
    }

    public function updatePengguna(Request $request, $id_pengguna)
    {
        $user = $this->currentUser();
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang berwenang mengubah data akun pengguna.');
        }

        $target = DB::table('pengguna')->where('id_pengguna', $id_pengguna)->first();
        if (!$target) {
            return back()->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:pengguna,username,' . $id_pengguna . ',id_pengguna',
            'peran' => 'required|in:owner,admin,kasir,gudang',
            'password' => 'nullable|string|min:6|max:100',
            'status_aktif' => 'required|in:0,1',
        ]);

        if ((int) $id_pengguna === (int) $user->id_pengguna && ((int) $request->status_aktif === 0 || $request->peran !== 'owner')) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan atau menurunkan peran akun Owner yang sedang aktif digunakan.');
        }

        $payload = [
            'nama' => trim($request->nama),
            'username' => trim($request->username),
            'peran' => $request->peran,
            'status_aktif' => (int) $request->status_aktif,
        ];

        if ($request->filled('password')) {
            $payload['password'] = $this->hashPassword((string) $request->password);
        }

        DB::table('pengguna')->where('id_pengguna', $id_pengguna)->update($payload);
        $this->recordAuditLog($user, 'USER_UPDATE', $payload['username'], "Memperbarui peran={$payload['peran']}, status_aktif={$payload['status_aktif']}.");

        return redirect()->route('dashboard', ['tab' => 'pengguna'])->with('success', "Data akun {$payload['username']} berhasil diperbarui.");
    }

    public function togglePengguna($id_pengguna)
    {
        $user = $this->currentUser();
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang dapat mengaktifkan/menonaktifkan akun.');
        }

        if ((int) $id_pengguna === (int) $user->id_pengguna) {
            return back()->with('error', 'Akun Owner yang sedang login tidak boleh dinonaktifkan.');
        }

        $target = DB::table('pengguna')->where('id_pengguna', $id_pengguna)->first();
        if (!$target) {
            return back()->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $newStatus = (int) $target->status_aktif === 1 ? 0 : 1;
        DB::table('pengguna')->where('id_pengguna', $id_pengguna)->update(['status_aktif' => $newStatus]);

        $label = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';
        $this->recordAuditLog($user, 'USER_TOGGLE_STATUS', $target->username, "Status akun {$target->username} {$label}.");

        return redirect()->route('dashboard', ['tab' => 'pengguna'])->with('success', "Akun {$target->username} berhasil {$label}.");
    }

    public function destroyPengguna($id_pengguna)
    {
        $user = $this->currentUser();
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang dapat menghapus akun.');
        }

        if ((int) $id_pengguna === (int) $user->id_pengguna) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $target = DB::table('pengguna')->where('id_pengguna', $id_pengguna)->first();
        if (!$target) {
            return back()->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $dipakai = DB::table('po')->where('id_pengguna', $id_pengguna)->exists()
            || DB::table('penerimaan')->where('id_pengguna', $id_pengguna)->exists()
            || DB::table('nota')->where('id_pengguna', $id_pengguna)->exists()
            || DB::table('koreksi')->where('id_pengguna', $id_pengguna)->exists();

        if ($dipakai) {
            return back()->with('error', "Akun {$target->username} sudah tercatat pada riwayat transaksi sehingga tidak dapat dihapus (NFR-06). Gunakan tombol Nonaktifkan Akun.");
        }

        DB::table('pengguna')->where('id_pengguna', $id_pengguna)->delete();
        $this->recordAuditLog($user, 'USER_DELETE', $target->username, "Menghapus akun #{$id_pengguna}.");

        return redirect()->route('dashboard', ['tab' => 'pengguna'])->with('success', "Akun {$target->username} berhasil dihapus.");
    }

    // =========================================================================
    // MASTER DATA BARANG, SUPPLIER & MULTI-TELEPON
    // =========================================================================

    public function storeBarang(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Divisi Pengadaan dan Manajemen yang dapat mendaftarkan SKU baru.');
        }

        $request->validate([
            'kode_barang' => 'required|string|max:20|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|in:sak,btg,dus,rol,klg,pcs,lbr,kg,meter',
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
        ]);

        $kode = trim((string) $request->kode_barang);
        $namaBarang = trim((string) $request->nama_barang);
        $kategori = trim((string) $request->kategori);
        if ($kode === '' || $namaBarang === '' || $kategori === '') {
            return back()->with('error', 'Kode barang, nama barang, dan kategori tidak boleh kosong atau berisi spasi saja.');
        }

        try {
            DB::transaction(function () use ($request, $kode, $namaBarang, $kategori) {
                DB::table('barang')->insert([
                    'kode_barang' => $kode,
                    'nama_barang' => $namaBarang,
                    'kategori' => $kategori,
                    'satuan' => $request->satuan,
                    'harga_modal' => $request->harga_modal,
                    'harga_jual' => $request->harga_jual,
                    'stok' => (int) $request->stok,
                    'stok_minimum' => $request->filled('stok_minimum') ? (int) $request->stok_minimum : 5,
                ]);
            });
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        }

        $this->recordAuditLog($user, 'BARANG_CREATE', $kode, "Tambah SKU {$request->nama_barang} ({$request->satuan}).");

        return redirect()->route('dashboard', ['tab' => 'barang'])->with('success', 'Material baru berhasil didaftarkan ke dalam master inventaris.');
    }

    public function updateBarang(Request $request, $kode_barang)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Anda tidak memiliki otorisasi untuk mengubah data master barang.');
        }

        $barang = DB::table('barang')->where('kode_barang', $kode_barang)->first();
        if (!$barang) {
            return back()->with('error', 'Material tidak ditemukan.');
        }

        $request->validate([
            'nama_barang' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|in:sak,btg,dus,rol,klg,pcs,lbr,kg,meter',
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $namaBarang = trim((string) $request->nama_barang);
        $kategori = trim((string) $request->kategori);
        if ($namaBarang === '' || $kategori === '') {
            return back()->with('error', 'Nama barang dan kategori tidak boleh kosong atau berisi spasi saja.');
        }

        try {
            DB::transaction(function () use ($request, $kode_barang, $namaBarang, $kategori) {
                DB::table('barang')->where('kode_barang', $kode_barang)->update([
                    'nama_barang' => $namaBarang,
                    'kategori' => $kategori,
                    'satuan' => $request->satuan,
                    'harga_modal' => (float) $request->harga_modal,
                    'harga_jual' => (float) $request->harga_jual,
                    'stok_minimum' => (int) $request->stok_minimum,
                ]);
            });
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        }

        $this->recordAuditLog(
            $user,
            'BARANG_UPDATE',
            $kode_barang,
            "Update master {$request->nama_barang}; modal {$barang->harga_modal}->{$request->harga_modal}, jual {$barang->harga_jual}->{$request->harga_jual}."
        );

        return redirect()->route('dashboard', ['tab' => 'barang'])->with('success', "Data master material {$kode_barang} berhasil diperbarui.");
    }

    public function destroyBarang($kode_barang)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Anda tidak berwenang menghapus material.');
        }

        $barang = DB::table('barang')->where('kode_barang', $kode_barang)->first();
        if (!$barang) {
            return back()->with('error', 'Material tidak ditemukan.');
        }

        $dipakai = DB::table('detail_po')->where('kode_barang', $kode_barang)->exists()
            || DB::table('detail_penerimaan')->where('kode_barang', $kode_barang)->exists()
            || DB::table('detail_nota')->where('kode_barang', $kode_barang)->exists()
            || DB::table('detail_koreksi')->where('kode_barang', $kode_barang)->exists();

        if ($dipakai) {
            return back()->with('error', "Material {$barang->nama_barang} sudah memiliki riwayat transaksi sehingga tidak dapat dihapus (NFR-06).");
        }

        DB::table('barang')->where('kode_barang', $kode_barang)->delete();
        $this->recordAuditLog($user, 'BARANG_DELETE', $kode_barang, "Menghapus material {$barang->nama_barang}.");

        return redirect()->route('dashboard', ['tab' => 'barang'])->with('success', "Material {$barang->nama_barang} berhasil dihapus.");
    }

    public function updateHarga(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Anda tidak memiliki otorisasi untuk mengubah struktur Harga Pokok Pembelian.');
        }

        $request->validate([
            'kode_barang' => 'required|exists:barang,kode_barang',
            'harga_beli_supplier' => 'required|numeric|min:1',
            'biaya_angkut' => 'nullable|numeric|min:0',
            'harga_jual' => 'required|numeric|min:1',
        ]);

        $lama = DB::table('barang')->where('kode_barang', $request->kode_barang)->first();
        $biayaAngkut = (float) ($request->biaya_angkut ?? 0);
        $hppEfektif = (float) $request->harga_beli_supplier + $biayaAngkut;
        $hargaJualBaru = (float) $request->harga_jual;

        // Trigger trg_barang_update_harga otomatis mengisi tanggal_update_harga = NOW()
        DB::table('barang')
            ->where('kode_barang', $request->kode_barang)
            ->update([
                'harga_modal' => $hppEfektif,
                'harga_jual' => $hargaJualBaru,
            ]);

        $this->recordAuditLog(
            $user,
            'HARGA_UPDATE',
            $request->kode_barang,
            "Ubah harga {$lama->nama_barang}: modal {$lama->harga_modal}->{$hppEfektif}, jual {$lama->harga_jual}->{$hargaJualBaru}."
        );

        return redirect()->route('dashboard', ['tab' => 'harga'])->with('success', 'Pembaruan Harga Pokok dan Harga Jual telah diterapkan. Waktu pembaruan tercatat otomatis oleh trigger database.');
    }

    public function storeSupplier(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Owner atau Admin yang dapat mengelola data supplier.');
        }

        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'lead_time_hari' => 'required|integer|min:1|max:365',
            'no_telepon' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string|max:50',
        ]);

        $idSupplier = DB::transaction(function () use ($request) {
            $id = DB::table('supplier')->insertGetId([
                'nama_supplier' => trim($request->nama_supplier),
                'alamat' => $request->filled('alamat') ? trim($request->alamat) : null,
                'lead_time_hari' => (int) $request->lead_time_hari,
            ]);

            if ($request->filled('no_telepon')) {
                DB::table('telepon_supplier')->insert([
                    'id_supplier' => $id,
                    'no_telepon' => trim($request->no_telepon),
                    'keterangan' => $request->filled('keterangan') ? trim($request->keterangan) : 'Utama',
                ]);
            }

            return $id;
        });

        $this->recordAuditLog($user, 'SUPPLIER_CREATE', (string) $idSupplier, "Tambah supplier {$request->nama_supplier}.");

        return redirect()->route('dashboard', ['tab' => 'supplier'])->with('success', "Supplier {$request->nama_supplier} berhasil ditambahkan.");
    }

    public function updateSupplier(Request $request, $id_supplier)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Owner atau Admin yang dapat mengubah data supplier.');
        }

        $supplier = DB::table('supplier')->where('id_supplier', $id_supplier)->first();
        if (!$supplier) {
            return back()->with('error', 'Supplier tidak ditemukan.');
        }

        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'lead_time_hari' => 'required|integer|min:1|max:365',
        ]);

        DB::table('supplier')->where('id_supplier', $id_supplier)->update([
            'nama_supplier' => trim($request->nama_supplier),
            'alamat' => $request->filled('alamat') ? trim($request->alamat) : null,
            'lead_time_hari' => (int) $request->lead_time_hari,
        ]);

        $this->recordAuditLog($user, 'SUPPLIER_UPDATE', (string) $id_supplier, "Ubah supplier menjadi {$request->nama_supplier} (lead time {$request->lead_time_hari} hari).");

        return redirect()->route('dashboard', ['tab' => 'supplier'])->with('success', "Data supplier {$request->nama_supplier} berhasil diperbarui.");
    }

    public function destroySupplier($id_supplier)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Anda tidak berwenang menghapus supplier.');
        }

        $supplier = DB::table('supplier')->where('id_supplier', $id_supplier)->first();
        if (!$supplier) {
            return back()->with('error', 'Supplier tidak ditemukan.');
        }

        if (DB::table('po')->where('id_supplier', $id_supplier)->exists()) {
            return back()->with('error', "Supplier {$supplier->nama_supplier} sudah digunakan pada transaksi Purchase Order sehingga tidak dapat dihapus.");
        }

        DB::transaction(function () use ($id_supplier) {
            DB::table('telepon_supplier')->where('id_supplier', $id_supplier)->delete();
            DB::table('supplier')->where('id_supplier', $id_supplier)->delete();
        });

        $this->recordAuditLog($user, 'SUPPLIER_DELETE', (string) $id_supplier, "Menghapus supplier {$supplier->nama_supplier}.");

        return redirect()->route('dashboard', ['tab' => 'supplier'])->with('success', "Supplier {$supplier->nama_supplier} berhasil dihapus.");
    }

    public function storeTeleponSupplier(Request $request, $id_supplier)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Owner atau Admin yang dapat menambah nomor telepon supplier.');
        }

        $supplier = DB::table('supplier')->where('id_supplier', $id_supplier)->first();
        if (!$supplier) {
            return back()->with('error', 'Supplier tidak ditemukan.');
        }

        $request->validate([
            'no_telepon' => 'required|string|max:20',
            'keterangan' => 'nullable|string|max:50',
        ]);

        $noTelp = trim((string) $request->no_telepon);
        if ($noTelp === '') {
            return back()->with('error', 'Nomor telepon supplier wajib diisi dan tidak boleh berupa spasi saja.');
        }
        $sudahAda = DB::table('telepon_supplier')
            ->where('id_supplier', $id_supplier)
            ->where('no_telepon', $noTelp)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', "Nomor telepon {$noTelp} sudah terdaftar untuk supplier {$supplier->nama_supplier} (cegah duplikat pasangan).");
        }

        try {
            DB::table('telepon_supplier')->insert([
                'id_supplier' => $id_supplier,
                'no_telepon' => $noTelp,
                'keterangan' => $request->filled('keterangan') ? trim($request->keterangan) : 'Utama',
            ]);
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        }

        $this->recordAuditLog($user, 'SUPPLIER_PHONE_ADD', (string) $id_supplier, "Tambah nomor {$noTelp} untuk {$supplier->nama_supplier}.");

        return redirect()->route('dashboard', ['tab' => 'supplier'])->with('success', "Nomor telepon {$noTelp} ditambahkan ke {$supplier->nama_supplier}.");
    }

    public function destroyTeleponSupplier($id_telepon)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Owner atau Admin yang dapat menghapus nomor telepon supplier.');
        }

        $telp = DB::table('telepon_supplier')->where('id_telepon', $id_telepon)->first();
        if (!$telp) {
            return back()->with('error', 'Data telepon supplier tidak ditemukan.');
        }

        DB::table('telepon_supplier')->where('id_telepon', $id_telepon)->delete();
        $this->recordAuditLog($user, 'SUPPLIER_PHONE_DELETE', (string) $telp->id_supplier, "Hapus nomor {$telp->no_telepon}.");

        return redirect()->route('dashboard', ['tab' => 'supplier'])->with('success', "Nomor telepon {$telp->no_telepon} berhasil dihapus.");
    }

    // =========================================================================
    // PENGADAAN / PURCHASE ORDER (MULTI-ITEM) & PERSETUJUAN OWNER
    // =========================================================================

    public function storePo(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Divisi Pengadaan dan Owner yang berwenang menerbitkan Purchase Order.');
        }

        $itemsInput = $request->input('items');
        if (!is_array($itemsInput) || empty($itemsInput)) {
            $itemsInput = [[
                'kode_barang' => $request->input('kode_barang'),
                'jumlah_pesan' => $request->input('jumlah_pesan'),
                'harga_beli_satuan' => $request->input('harga_beli_satuan'),
            ]];
            $request->merge(['items' => $itemsInput]);
        }

        $request->validate([
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|exists:barang,kode_barang',
            'items.*.jumlah_pesan' => 'required|integer|min:1',
            'items.*.harga_beli_satuan' => 'nullable|numeric|min:1',
        ]);

        // Gabungkan item bila kode_barang yang sama dipilih di lebih dari satu baris
        $normalizedItems = [];
        foreach ($request->input('items') as $row) {
            $kode = trim((string) $row['kode_barang']);
            $qty = (int) $row['jumlah_pesan'];
            $barang = DB::table('barang')->where('kode_barang', $kode)->first();
            $harga = isset($row['harga_beli_satuan']) && $row['harga_beli_satuan'] !== '' && $row['harga_beli_satuan'] !== null
                ? (float) $row['harga_beli_satuan']
                : (float) $barang->harga_modal;

            if (isset($normalizedItems[$kode])) {
                $normalizedItems[$kode]['jumlah_pesan'] += $qty;
                $normalizedItems[$kode]['harga_beli_satuan'] = $harga;
            } else {
                $normalizedItems[$kode] = [
                    'kode_barang' => $kode,
                    'jumlah_pesan' => $qty,
                    'harga_beli_satuan' => $harga,
                ];
            }
        }

        try {
            $poResult = DB::transaction(function () use ($request, $user, $normalizedItems) {
                $nextSeq = (int) (DB::table('po')->max('id_po') ?? 0) + 1;
                $nomorPo = 'PO-PJ-' . date('Ym') . '-' . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

                // total_po dihitung otomatis oleh trigger trg_detail_po_after_insert
                // status_po otomatis diubah menjadi 'Menunggu Persetujuan' jika total_po > 20.000.000
                $idPo = DB::table('po')->insertGetId([
                    'nomor_po' => $nomorPo,
                    'tanggal_po' => date('Y-m-d'),
                    'id_supplier' => $request->id_supplier,
                    'id_pengguna' => $user->id_pengguna,
                    'status_po' => 'Dipesan',
                ]);

                foreach ($normalizedItems as $item) {
                    DB::table('detail_po')->insert([
                        'id_po' => $idPo,
                        'kode_barang' => $item['kode_barang'],
                        'jumlah_pesan' => $item['jumlah_pesan'],
                        'harga_beli_satuan' => $item['harga_beli_satuan'],
                    ]);
                }

                return DB::table('po')->where('id_po', $idPo)->first();
            });
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        }

        $itemCount = count($normalizedItems);
        $this->recordAuditLog(
            $user,
            'PO_CREATE',
            $poResult->nomor_po,
            "Terbitkan PO {$itemCount} SKU, total=Rp " . number_format((float) $poResult->total_po, 0, ',', '.') . ", status={$poResult->status_po}."
        );

        if ($poResult->status_po === 'Menunggu Persetujuan') {
            return redirect()->route('dashboard', ['tab' => 'po'])->with(
                'success',
                "Dokumen {$poResult->nomor_po} ({$itemCount} item, Total Rp " . number_format($poResult->total_po, 0, ',', '.') . ') diterbitkan. Karena melebihi Rp 20.000.000, status otomatis menjadi Menunggu Persetujuan Owner.'
            );
        }

        return redirect()->route('dashboard', ['tab' => 'po'])->with(
            'success',
            "Dokumen {$poResult->nomor_po} ({$itemCount} item) berhasil diterbitkan dengan total Rp " . number_format($poResult->total_po, 0, ',', '.') . '.'
        );
    }

    public function approvePo($id_po)
    {
        $user = $this->currentUser();
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang memiliki otoritas menyetujui Purchase Order bernilai > Rp 20.000.000.');
        }

        $po = DB::table('po')->where('id_po', $id_po)->first();
        if (!$po) {
            return back()->with('error', 'Purchase Order tidak ditemukan.');
        }
        if ($po->status_po !== 'Menunggu Persetujuan') {
            return back()->with('error', "Status PO {$po->nomor_po} saat ini adalah '{$po->status_po}' dan tidak dalam antrean persetujuan.");
        }

        DB::transaction(function () use ($id_po, $user, $po) {
            DB::table('po')->where('id_po', $id_po)->update(['status_po' => 'Disetujui']);
            $this->recordAuditLog($user, 'PO_APPROVE', $po->nomor_po, 'Menyetujui PO bernilai Rp ' . number_format((float) $po->total_po, 0, ',', '.') . '.');
        });

        return redirect()->route('dashboard', ['tab' => 'po'])->with('success', "Purchase Order {$po->nomor_po} telah disetujui Owner dan siap diproses di gudang.");
    }

    public function rejectPo($id_po)
    {
        $user = $this->currentUser();
        if (!$user || $user->peran !== 'owner') {
            $this->denyAccess('Akses Ditolak: Hanya Owner yang memiliki otoritas menolak Purchase Order.');
        }

        $po = DB::table('po')->where('id_po', $id_po)->first();
        if (!$po) {
            return back()->with('error', 'Purchase Order tidak ditemukan.');
        }
        if ($po->status_po !== 'Menunggu Persetujuan') {
            return back()->with('error', "Status PO {$po->nomor_po} saat ini adalah '{$po->status_po}' dan tidak dapat ditolak dari antrean persetujuan.");
        }

        DB::transaction(function () use ($id_po, $user, $po) {
            DB::table('po')->where('id_po', $id_po)->update(['status_po' => 'Ditolak']);
            $this->recordAuditLog($user, 'PO_REJECT', $po->nomor_po, 'Menolak PO bernilai Rp ' . number_format((float) $po->total_po, 0, ',', '.') . '.');
        });

        return redirect()->route('dashboard', ['tab' => 'po'])->with('success', "Purchase Order {$po->nomor_po} telah ditolak oleh Owner.");
    }

    // =========================================================================
    // PENERIMAAN BARANG & GUARD CADANGAN ADMIN (BR-06 <= 20 JUTA)
    // =========================================================================

    public function storePenerimaan(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'gudang', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Divisi Logistik & Gudang yang memvalidasi penerimaan fisik barang.');
        }

        $request->validate([
            'id_po' => 'required|exists:po,id_po',
            'no_surat_jalan' => 'required|string|max:50',
            'kondisi_barang' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:500',
        ], [
            'no_surat_jalan.required' => 'Nomor Surat Jalan ekspedisi/distributor wajib dicantumkan (tidak boleh kosong).',
        ]);

        $noSuratJalan = trim((string) $request->no_surat_jalan);
        if ($noSuratJalan === '') {
            return back()->with('error', 'Nomor Surat Jalan wajib diisi dan tidak boleh berupa spasi saja.');
        }

        $po = DB::table('po')->where('id_po', $request->id_po)->first();
        if (!$po) {
            return back()->with('error', 'Dokumen Purchase Order tidak ditemukan.');
        }

        if ($po->status_po === 'Menunggu Persetujuan') {
            return back()->with('error', "Penerimaan ditolak: PO {$po->nomor_po} bernilai > Rp 20.000.000 dan masih Menunggu Persetujuan Owner.");
        }
        if ($po->status_po === 'Ditolak') {
            return back()->with('error', "Penerimaan ditolak: PO {$po->nomor_po} telah Ditolak oleh Owner.");
        }
        if ($po->status_po === 'Selesai') {
            return back()->with('error', "PO {$po->nomor_po} sudah berstatus Selesai dan telah diterima sebelumnya.");
        }
        if (!in_array($po->status_po, ['Dipesan', 'Disetujui'], true)) {
            return back()->with('error', "Penerimaan ditolak: Status PO {$po->nomor_po} ({$po->status_po}) tidak valid untuk penerimaan barang.");
        }

        $detailPoByKode = DB::table('detail_po')->where('id_po', $request->id_po)->get()->keyBy('kode_barang');
        if ($detailPoByKode->isEmpty()) {
            return back()->with('error', 'Detail material pada Purchase Order tidak ditemukan.');
        }

        // Dukung multi-item penerimaan per PO (items[kode_barang => ..., jumlah_diterima => ...]) atau input tunggal
        $itemsInput = $request->input('items');
        if (!is_array($itemsInput) || empty($itemsInput)) {
            $firstDetail = $detailPoByKode->first();
            $itemsInput = [[
                'kode_barang' => $request->input('kode_barang', $firstDetail->kode_barang),
                'jumlah_diterima' => $request->input('jumlah_diterima'),
                'kondisi_barang' => $request->input('kondisi_barang', 'Baik'),
            ]];
            $request->merge(['items' => $itemsInput]);
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|exists:barang,kode_barang',
            'items.*.jumlah_diterima' => 'required|integer|min:1',
            'items.*.kondisi_barang' => 'nullable|string|max:100',
        ]);

        // Hitung nilai penerimaan berdasarkan snapshot harga_beli_satuan di detail_po (BR-06)
        $nilaiPenerimaan = 0.0;
        $verifiedItems = [];
        foreach ($request->input('items') as $row) {
            $kode = trim((string) $row['kode_barang']);
            $dp = $detailPoByKode->get($kode);
            if (!$dp) {
                return back()->with('error', "Material {$kode} tidak terdaftar pada PO {$po->nomor_po}.");
            }
            $qty = (int) $row['jumlah_diterima'];
            $nilaiPenerimaan += $qty * (float) $dp->harga_beli_satuan;
            $verifiedItems[] = [
                'kode_barang' => $kode,
                'jumlah_diterima' => $qty,
                'kondisi_barang' => trim((string) ($row['kondisi_barang'] ?? $request->kondisi_barang ?? 'Baik')) ?: 'Baik',
            ];
        }

        if ($user->peran === 'admin' && $nilaiPenerimaan > self::ADMIN_BACKUP_LIMIT) {
            $this->recordAuditLog(
                $user,
                'ADMIN_LIMIT_EXCEEDED',
                $po->nomor_po,
                'Percobaan penerimaan cadangan Admin bernilai Rp ' . number_format($nilaiPenerimaan, 0, ',', '.') . ' (> Rp 20.000.000).',
                'BLOCKED'
            );
            return back()->with(
                'error',
                'Ditolak (BR-06): Nilai penerimaan cadangan Admin sebesar Rp ' . number_format($nilaiPenerimaan, 0, ',', '.') . ' melebihi batas Rp 20.000.000. Silakan eskalasikan ke Pengelola Gudang atau Owner.'
            );
        }

        try {
            DB::transaction(function () use ($request, $user, $verifiedItems, $noSuratJalan) {
                $idPenerimaan = DB::table('penerimaan')->insertGetId([
                    'no_surat_jalan' => $noSuratJalan,
                    'id_po' => $request->id_po,
                    'tanggal_terima' => now(),
                    'catatan' => trim((string) ($request->catatan ?: ('Kondisi: ' . ($request->kondisi_barang ?: 'Baik')))),
                    'id_pengguna' => $user->id_pengguna,
                ]);

                foreach ($verifiedItems as $item) {
                    // Trigger trg_detail_penerimaan_after_insert otomatis menambah barang.stok
                    DB::table('detail_penerimaan')->insert([
                        'id_penerimaan' => $idPenerimaan,
                        'kode_barang' => $item['kode_barang'],
                        'jumlah_diterima' => $item['jumlah_diterima'],
                        'kondisi_barang' => $item['kondisi_barang'],
                    ]);
                }

                DB::table('po')->where('id_po', $request->id_po)->update([
                    'status_po' => 'Selesai',
                ]);
            });
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        }

        $this->recordAuditLog(
            $user,
            'PENERIMAAN_CREATE',
            trim($request->no_surat_jalan),
            "Penerimaan PO {$po->nomor_po} (" . count($verifiedItems) . ' item, nilai Rp ' . number_format($nilaiPenerimaan, 0, ',', '.') . ').'
        );

        return redirect()->route('dashboard', ['tab' => 'gudang'])->with('success', 'Penerimaan fisik barang divalidasi. Saldo stok bertambah otomatis oleh trigger database.');
    }

    // =========================================================================
    // PENJUALAN & NOTA (MULTI-ITEM, NAMA OPSIONAL, GUARD ADMIN <= 20 JUTA)
    // =========================================================================

    public function storePenjualan(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'kasir', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Kasir atau Manajemen yang memproses pencatatan penjualan.');
        }

        $itemsInput = $request->input('items');
        if (!is_array($itemsInput) || empty($itemsInput)) {
            $itemsInput = [[
                'kode_barang' => $request->input('kode_barang'),
                'jumlah_jual' => $request->input('jumlah_jual'),
            ]];
            $request->merge(['items' => $itemsInput]);
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|exists:barang,kode_barang',
            'items.*.jumlah_jual' => 'required|integer|min:1',
            'nama_pelanggan' => 'nullable|string|max:100',
            'metode_kirim' => 'required|in:Ambil di Toko,Diantar Kurir',
            'alamat_kirim' => 'nullable|string',
        ]);

        if ($request->metode_kirim === 'Diantar Kurir' && trim((string) $request->alamat_kirim) === '') {
            return back()->with('error', 'Alamat pengiriman wajib diisi apabila memilih metode Diantar Kurir.');
        }

        // Gabungkan SKU duplikat & hitung estimasi total + cek stok
        $grouped = [];
        foreach ($request->input('items') as $row) {
            $kode = trim((string) $row['kode_barang']);
            $grouped[$kode] = ($grouped[$kode] ?? 0) + (int) $row['jumlah_jual'];
        }

        $estimasiTotal = 0.0;
        $preparedItems = [];
        foreach ($grouped as $kode => $qty) {
            $barang = DB::table('barang')->where('kode_barang', $kode)->first();
            if ((int) $barang->stok < $qty) {
                return back()->with('error', "Transaksi ditolak: Stok {$barang->nama_barang} hanya tersisa {$barang->stok} {$barang->satuan} (diminta {$qty}).");
            }
            $hargaJual = (float) $barang->harga_jual;
            $estimasiTotal += $qty * $hargaJual;
            $preparedItems[] = [
                'kode_barang' => $kode,
                'jumlah_jual' => $qty,
                'harga_jual_satuan' => $hargaJual,
            ];
        }

        // Guard cadangan Admin <= Rp 20.000.000 (BR-06), Kasir & Owner bebas
        if ($user->peran === 'admin' && $estimasiTotal > self::ADMIN_BACKUP_LIMIT) {
            $this->recordAuditLog(
                $user,
                'ADMIN_LIMIT_EXCEEDED',
                'NOTA',
                'Percobaan input nota cadangan Admin bernilai Rp ' . number_format($estimasiTotal, 0, ',', '.') . ' (> Rp 20.000.000).',
                'BLOCKED'
            );
            return back()->with(
                'error',
                'Ditolak (BR-06): Total nota cadangan Admin sebesar Rp ' . number_format($estimasiTotal, 0, ',', '.') . ' melebihi batas Rp 20.000.000. Silakan eskalasikan ke Kasir atau Owner.'
            );
        }

        $namaPelanggan = trim((string) $request->nama_pelanggan) !== ''
            ? trim((string) $request->nama_pelanggan)
            : 'Pelanggan Umum';

        try {
            $result = DB::transaction(function () use ($request, $user, $namaPelanggan, $preparedItems) {
                $nextSeq = (int) (DB::table('nota')->max('id_nota') ?? 0) + 1;
                $nomorNota = 'NOTA-' . date('Ym') . '-' . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

                $alamat = $request->metode_kirim === 'Ambil di Toko'
                    ? ($request->filled('alamat_kirim') ? trim($request->alamat_kirim) : 'Ambil di Toko')
                    : trim($request->alamat_kirim);

                $idNota = DB::table('nota')->insertGetId([
                    'nomor_nota' => $nomorNota,
                    'tanggal_nota' => now(),
                    'nama_pelanggan' => $namaPelanggan,
                    'metode_kirim' => $request->metode_kirim,
                    'alamat_kirim' => $alamat,
                    'id_pengguna' => $user->id_pengguna,
                ]);

                foreach ($preparedItems as $item) {
                    DB::table('detail_nota')->insert([
                        'id_nota' => $idNota,
                        'kode_barang' => $item['kode_barang'],
                        'jumlah_jual' => $item['jumlah_jual'],
                        'harga_jual_satuan' => $item['harga_jual_satuan'],
                    ]);
                }

                return DB::table('nota')->where('id_nota', $idNota)->first();
            });

            $this->recordAuditLog(
                $user,
                'NOTA_CREATE',
                $result->nomor_nota,
                'Nota ' . count($preparedItems) . ' item, total Rp ' . number_format((float) $result->total_nota, 0, ',', '.') . '.'
            );

            return redirect()->route('dashboard', ['tab' => 'kasir'])->with(
                'success',
                "Nota {$result->nomor_nota} berhasil diterbitkan (" . count($preparedItems) . " item, Total Rp " . number_format($result->total_nota, 0, ',', '.') . ") dan stok terpotong otomatis oleh trigger database."
            );
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function downloadCsvTemplate()
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'kasir', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Hanya Kasir, Admin, atau Owner yang dapat mengunduh template CSV.');
        }

        $csvContent = "kode_barang,jumlah_jual,nama_pelanggan,metode_kirim,alamat_kirim\n";
        $csvContent .= "00002002,2,Rekap Kasir Sore - Pelanggan A,Diantar Kurir,Simpang KKA Aceh Utara\n";
        $csvContent .= "00000124,1,,Ambil di Toko,Ambil di Toko\n";

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contoh_rekap_kasir_harian.csv"',
        ]);
    }

    public function importPenjualanCsv(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'kasir', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Anda tidak memiliki hak akses untuk sinkronisasi rekap kasir.');
        }

        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048',
        ], [
            'file_csv.required' => 'Pilih file rekap penjualan (.csv) dari komputer kasir terlebih dahulu.',
            'file_csv.mimes' => 'Format file harus berupa .csv.',
        ]);

        $path = $request->file('file_csv')->getRealPath();
        $rows = array_map('str_getcsv', file($path));

        if (count($rows) < 2) {
            return back()->with('error', 'File CSV kosong atau tidak memiliki baris data transaksi.');
        }

        $rawHeader = array_shift($rows);
        $header = array_map(fn($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $h))), $rawHeader);

        $idxKode = array_search('kode_barang', $header);
        $idxJumlah = array_search('jumlah_jual', $header);
        if ($idxJumlah === false) {
            $idxJumlah = array_search('jumlah', $header);
        }
        $idxPelanggan = array_search('nama_pelanggan', $header);
        $idxMetode = array_search('metode_kirim', $header);
        $idxAlamat = array_search('alamat_kirim', $header);
        if ($idxAlamat === false) {
            $idxAlamat = array_search('alamat_tujuan', $header);
        }

        if ($idxKode === false || $idxJumlah === false) {
            return back()->with('error', 'Format kolom CSV tidak dikenali. Pastikan header memiliki kolom: kode_barang dan jumlah_jual.');
        }

        $berhasil = 0;
        $gagalList = [];

        foreach ($rows as $index => $row) {
            if (empty(array_filter($row, fn($val) => trim((string) $val) !== ''))) {
                continue;
            }

            $kode = trim((string) ($row[$idxKode] ?? ''));
            $jumlah = (int) ($row[$idxJumlah] ?? 0);
            $pelanggan = $idxPelanggan !== false && !empty(trim((string) ($row[$idxPelanggan] ?? '')))
                ? trim((string) $row[$idxPelanggan])
                : 'Pelanggan Umum';
            $alamat = $idxAlamat !== false && !empty(trim((string) ($row[$idxAlamat] ?? '')))
                ? trim((string) $row[$idxAlamat])
                : 'Ambil di Toko';

            $metode = 'Ambil di Toko';
            if ($idxMetode !== false && !empty(trim((string) ($row[$idxMetode] ?? '')))) {
                $metodeRaw = trim((string) $row[$idxMetode]);
                $metode = stripos($metodeRaw, 'kurir') !== false ? 'Diantar Kurir' : 'Ambil di Toko';
            } elseif (stripos($alamat, 'ambil') === false && $alamat !== '-') {
                $metode = 'Diantar Kurir';
            }

            if ($kode === '' || $jumlah <= 0) {
                $gagalList[] = 'Baris ' . ($index + 2) . ': Kode barang atau jumlah tidak valid.';
                continue;
            }

            $barang = DB::table('barang')->where('kode_barang', $kode)->first();
            if (!$barang) {
                $gagalList[] = 'Baris ' . ($index + 2) . ": Kode barang {$kode} tidak terdaftar.";
                continue;
            }

            if ($metode === 'Diantar Kurir' && ($alamat === '' || $alamat === '-' || stripos($alamat, 'ambil') === 0)) {
                $gagalList[] = 'Baris ' . ($index + 2) . ': Alamat pengiriman wajib diisi untuk metode Diantar Kurir.';
                continue;
            }

            if ((int) $barang->stok < $jumlah) {
                $gagalList[] = 'Baris ' . ($index + 2) . ": Stok {$barang->nama_barang} tersisa {$barang->stok} (diminta {$jumlah}).";
                continue;
            }

            $nilaiBaris = $jumlah * (float) $barang->harga_jual;
            if ($user->peran === 'admin' && $nilaiBaris > self::ADMIN_BACKUP_LIMIT) {
                $this->recordAuditLog($user, 'ADMIN_LIMIT_EXCEEDED', $kode, "CSV baris " . ($index + 2) . " bernilai Rp {$nilaiBaris} melebihi batas Admin.", 'BLOCKED');
                $gagalList[] = 'Baris ' . ($index + 2) . ': Nilai melebihi batas Rp 20 juta untuk peran Admin (BR-06).';
                continue;
            }

            try {
                DB::transaction(function () use ($barang, $jumlah, $pelanggan, $metode, $alamat, $user) {
                    $nextSeq = (int) (DB::table('nota')->max('id_nota') ?? 0) + 1;
                    $nomorNota = 'NOTA-CSV-' . date('Ymd') . '-' . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

                    $idNota = DB::table('nota')->insertGetId([
                        'nomor_nota' => $nomorNota,
                        'tanggal_nota' => now(),
                        'nama_pelanggan' => $pelanggan,
                        'metode_kirim' => $metode,
                        'alamat_kirim' => $alamat,
                        'id_pengguna' => $user->id_pengguna,
                    ]);

                    DB::table('detail_nota')->insert([
                        'id_nota' => $idNota,
                        'kode_barang' => $barang->kode_barang,
                        'jumlah_jual' => $jumlah,
                        'harga_jual_satuan' => (float) $barang->harga_jual,
                    ]);
                });

                $berhasil++;
            } catch (QueryException $e) {
                $gagalList[] = 'Baris ' . ($index + 2) . " ({$barang->nama_barang}): " . $this->formatDatabaseError($e);
            }
        }

        $this->recordAuditLog($user, 'NOTA_CSV_IMPORT', 'CSV', "Berhasil={$berhasil}, Gagal=" . count($gagalList) . '.');

        $msg = "Sinkronisasi Rekap Kasir selesai: {$berhasil} transaksi diproses dan stok diperbarui oleh trigger database.";
        if (!empty($gagalList)) {
            $msg .= ' Terdapat ' . count($gagalList) . ' baris terkendala: ' . implode(' | ', array_slice($gagalList, 0, 3));
        }

        return redirect()->route('dashboard', ['tab' => 'kasir'])->with($berhasil > 0 ? 'success' : 'error', $msg);
    }

    // =========================================================================
    // KOREKSI STOK (LANGSUNG SINKRON VIA TRIGGER + GUARD ADMIN)
    // =========================================================================

    public function storeKoreksi(Request $request)
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->peran, ['owner', 'gudang', 'admin'])) {
            $this->denyAccess('Akses Ditolak: Anda tidak memiliki hak akses untuk mencatat Koreksi Stok.');
        }

        $itemsInput = $request->input('items');
        if (!is_array($itemsInput) || empty($itemsInput)) {
            $itemsInput = [[
                'kode_barang' => $request->input('kode_barang'),
                'stok_fisik' => $request->input('stok_fisik'),
                'alasan_koreksi' => $request->input('alasan_koreksi'),
            ]];
            $request->merge(['items' => $itemsInput]);
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|exists:barang,kode_barang',
            'items.*.stok_fisik' => 'required|integer|min:0',
            'items.*.alasan_koreksi' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
        ], [
            'items.*.alasan_koreksi.required' => 'Alasan koreksi stok fisik wajib dicantumkan (tidak boleh kosong).',
        ]);

        $preparedItems = [];
        $nilaiKoreksi = 0.0;
        $seen = [];

        foreach ($request->input('items') as $row) {
            $kode = trim((string) $row['kode_barang']);
            if (isset($seen[$kode])) {
                return back()->with('error', "Material {$kode} tercantum lebih dari satu kali dalam satu dokumen koreksi.");
            }
            $seen[$kode] = true;

            $barang = DB::table('barang')->where('kode_barang', $kode)->first();
            $stokSistem = (int) $barang->stok;
            $stokFisik = (int) $row['stok_fisik'];

            if ($stokFisik === $stokSistem) {
                return redirect()->route('dashboard', ['tab' => 'opname'])->with(
                    'error',
                    "Jumlah fisik {$barang->nama_barang} sama dengan saldo sistem ({$stokSistem}), tidak terdapat selisih."
                );
            }

            $alasan = trim((string) ($row['alasan_koreksi'] ?? ''));
            if ($alasan === '') {
                return back()->with('error', 'Alasan koreksi stok wajib diisi dan tidak boleh berupa spasi saja.');
            }

            $selisihAbs = abs($stokFisik - $stokSistem);
            $nilaiKoreksi += $selisihAbs * (float) $barang->harga_modal;

            $preparedItems[] = [
                'kode_barang' => $kode,
                'stok_sistem' => $stokSistem,
                'stok_fisik' => $stokFisik,
                'alasan_koreksi' => $alasan,
            ];
        }

        // Guard cadangan Admin <= Rp 20.000.000 (BR-06): SUM(|selisih| * harga_modal)
        if ($user->peran === 'admin' && $nilaiKoreksi > self::ADMIN_BACKUP_LIMIT) {
            $this->recordAuditLog(
                $user,
                'ADMIN_LIMIT_EXCEEDED',
                'KOREKSI',
                'Percobaan koreksi cadangan Admin bernilai selisih Rp ' . number_format($nilaiKoreksi, 0, ',', '.') . ' (> Rp 20.000.000).',
                'BLOCKED'
            );
            return back()->with(
                'error',
                'Ditolak (BR-06): Nilai selisih koreksi cadangan Admin sebesar Rp ' . number_format($nilaiKoreksi, 0, ',', '.') . ' melebihi batas Rp 20.000.000. Silakan eskalasikan ke Pengelola Gudang atau Owner.'
            );
        }

        try {
            $nomorKoreksi = DB::transaction(function () use ($request, $user, $preparedItems) {
                $nextSeq = (int) (DB::table('koreksi')->max('id_koreksi') ?? 0) + 1;
                $nomorKoreksi = 'KOR-' . date('Ym') . '-' . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

                $idKoreksi = DB::table('koreksi')->insertGetId([
                    'nomor_koreksi' => $nomorKoreksi,
                    'tanggal_koreksi' => now(),
                    'keterangan' => trim((string) ($request->keterangan ?: $preparedItems[0]['alasan_koreksi'])),
                    'id_pengguna' => $user->id_pengguna,
                ]);

                foreach ($preparedItems as $item) {
                    // selisih dihitung trg_detail_koreksi_before_insert, stok disinkronkan trg_detail_koreksi_after_insert
                    DB::table('detail_koreksi')->insert([
                        'id_koreksi' => $idKoreksi,
                        'kode_barang' => $item['kode_barang'],
                        'stok_sistem' => $item['stok_sistem'],
                        'stok_fisik' => $item['stok_fisik'],
                        'alasan_koreksi' => $item['alasan_koreksi'],
                    ]);
                }

                return $nomorKoreksi;
            });
        } catch (QueryException $e) {
            return back()->with('error', $this->formatDatabaseError($e));
        }

        $this->recordAuditLog(
            $user,
            'KOREKSI_CREATE',
            $nomorKoreksi,
            'Koreksi ' . count($preparedItems) . ' item, nilai selisih Rp ' . number_format($nilaiKoreksi, 0, ',', '.') . '.'
        );

        return redirect()->route('dashboard', ['tab' => 'opname'])->with('success', "Dokumen Koreksi Stok {$nomorKoreksi} berhasil disimpan. Selisih dan stok fisik disinkronkan otomatis oleh trigger database.");
    }

    private function formatDatabaseError(QueryException $e): string
    {
        $message = $e->getMessage();
        $sqlState = (string) ($e->errorInfo[0] ?? '');
        $driverMsg = (string) ($e->errorInfo[2] ?? $message);

        if (str_contains($message, 'Stok barang tidak mencukupi')) {
            return 'Transaksi ditolak oleh trigger database: Stok barang tidak mencukupi!';
        }
        if ($sqlState === '45000' || (int) ($e->errorInfo[1] ?? 0) === 1644) {
            return 'Transaksi ditolak oleh aturan database: ' . $driverMsg;
        }
        if (str_contains($message, 'uk_supplier_telp')) {
            return 'Nomor telepon tersebut sudah terdaftar pada supplier ini.';
        }

        return 'Terjadi kendala validasi database: ' . $driverMsg;
    }
}

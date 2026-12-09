<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Halaman publik (tanpa login): beranda, daftar lowongan, detail lowongan. Hanya BACA.
 * Yang tampil: lowongan berstatus 'published', milik perusahaan 'verified', dan belum lewat batas pendaftaran.
 * Semua query memakai query builder dengan binding (anti SQL injection); input pencarian divalidasi manual
 * supaya parameter aneh (mis. ?q[]=x) tidak menimbulkan galat.
 */
class PublicController extends Controller
{
    private ?bool $ready = null;

    public function home(): View
    {
        $ready = $this->ready();
        $latest = collect();
        $stats = ['lowongan' => 0, 'mitra' => 0];

        if ($ready) {
            $latest = $this->published()->orderByDesc('job_postings.created_at')->limit(5)->get();
            $stats = [
                'lowongan' => $this->published()->count(),
                'mitra' => DB::table('companies')->where('verification_status', 'verified')->count(),
            ];
        }

        return view('public.home', compact('latest', 'stats', 'ready'));
    }

    public function jobs(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? mb_substr(trim($q), 0, 100) : '';

        $type = $request->query('type');
        $type = in_array($type, ['magang', 'kerja'], true) ? $type : null;

        if ($this->ready()) {
            $jobs = $this->published()
                ->when($q !== '', function (Builder $query) use ($q) {
                    // Karakter khusus LIKE dinetralkan agar '%' dan '_' dari pengguna dibaca sebagai teks biasa (MySQL).
                    $like = '%'.addcslashes($q, '%_\\').'%';
                    $query->where(function (Builder $w) use ($like) {
                        $w->where('job_postings.title', 'like', $like)
                            ->orWhere('companies.name', 'like', $like)
                            ->orWhere('job_postings.location', 'like', $like);
                    });
                })
                ->when($type !== null, fn (Builder $query) => $query->where('job_postings.type', $type))
                ->orderByDesc('job_postings.created_at')
                ->paginate(10)
                ->withQueryString();
        } else {
            $jobs = new LengthAwarePaginator([], 0, 10, 1, ['path' => $request->url()]);
        }

        return view('public.jobs', compact('jobs', 'q', 'type'));
    }

    public function job(int $id): View
    {
        abort_unless($this->ready(), 404);

        $job = $this->published()
            ->addSelect('job_postings.description', 'job_postings.requirements', 'companies.website as company_website')
            ->where('job_postings.id', $id)
            ->first();

        abort_if($job === null, 404);

        return view('public.job', compact('job'));
    }

    /** Lowongan yang boleh dilihat publik. */
    private function published(): Builder
    {
        return DB::table('job_postings')
            ->join('companies', 'companies.id', '=', 'job_postings.company_id')
            ->where('job_postings.status', 'published')
            ->where('companies.verification_status', 'verified')
            ->where(function (Builder $q) {
                $q->whereNull('job_postings.deadline')
                    ->orWhere('job_postings.deadline', '>=', now()->toDateString());
            })
            ->select(
                'job_postings.id',
                'job_postings.title',
                'job_postings.type',
                'job_postings.location',
                'job_postings.deadline',
                'job_postings.created_at',
                'companies.name as company_name',
            );
    }

    /**
     * Tabel belum ada (migrasi belum dijalankan) atau database belum bisa dibuka -> halaman publik tetap tampil dengan
     * keadaan kosong, bukan galat 500. Penyebab sebenarnya dicatat ke log lewat report().
     */
    private function ready(): bool
    {
        if ($this->ready === null) {
            try {
                $this->ready = Schema::hasTable('job_postings') && Schema::hasTable('companies');
            } catch (\Throwable $e) {
                report($e);
                $this->ready = false;
            }
        }

        return $this->ready;
    }
}

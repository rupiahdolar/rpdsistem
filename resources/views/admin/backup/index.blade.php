@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    
    {{-- Header Judul --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Backup & Recovery Database</h1>
        <p class="text-sm text-slate-500">Kelola cadangan data sistem secara aman langsung dari server local.</p>
    </div>

    {{-- Alert Notifikasi Sukses / Gagal --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg shadow-sm text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 rounded-lg shadow-sm text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        {{-- KOTAK 1: BACKUP DATABASE (DOWNLOAD) --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center font-bold mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800 mb-2">Backup ke Local</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Unduh seluruh struktur tabel dan data transaksi saat ini ke dalam format file <code class="bg-slate-100 px-1.5 py-0.5 rounded text-xs font-mono text-primary">.sql</code> untuk disimpan secara mandiri.
                </p>
            </div>
            
            <div class="mt-6">
                <a href="{{ route('admin.backup.download') }}" class="w-full inline-flex justify-center items-center gap-2 bg-primary hover:bg-primary/90 text-white font-bold py-2.5 px-4 rounded-lg transition shadow-sm text-sm">
                    <span>Download File .SQL</span>
                </a>
            </div>
        </div>

        {{-- KOTAK 2: RECOVERY / RESTORE DATABASE --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 bg-amber-500/10 text-amber-600 rounded-lg flex items-center justify-center font-bold mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800 mb-2">Recovery Database</h2>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Unggah file cadangan <code class="bg-slate-100 px-1.5 py-0.5 rounded text-xs font-mono text-amber-600">.sql</code> Anda. Sistem otomatis menerapkan proteksi <em>Anti-Duplikat</em> (data dengan nomor nota yang sama tidak akan tertimpa ganda).
                </p>
            </div>

            <form action="{{ route('admin.backup.restore') }}" method="POST" enctype="multipart/form-data" onsubmit="return confirm('Apakah Anda yakin ingin melakukan pemulihan (restore) database? Pastikan file backup valid.');">
                @csrf
                <div class="space-y-3">
                    <input type="file" name="backup_file" accept=".sql,.txt" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                    
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 px-4 rounded-lg transition shadow-sm text-sm">
                        <span>Proses Recovery</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@end foreach
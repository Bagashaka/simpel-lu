<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class LampiranController extends Controller
{
    public function store(
        Request $request,
        Permintaan $permintaan
    ) {
        Gate::authorize('update', $permintaan);

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'extensions:pdf,jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'file.required' => 'Silakan pilih file lampiran.',
            'file.file' => 'Lampiran harus berupa file.',
            'file.mimes' => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file.extensions' => 'Ekstensi file harus PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $file = $request->file('file');

        $path = $file->store(
            'lampiran/' . $permintaan->id,
            'local'
        );

        if (!$path) {
            throw new RuntimeException(
                'File gagal disimpan.'
            );
        }

        try {
            $lampiran = DB::transaction(function () use (
                $permintaan,
                $file,
                $path
            ) {
                $permintaan = Permintaan::query()
                    ->lockForUpdate()
                    ->findOrFail($permintaan->id);

                Gate::authorize('update', $permintaan);

                return $permintaan->lampiran()->create([
                    'nama_file' => Str::limit(
                        basename(str_replace(
                            '\\',
                            '/',
                            $file->getClientOriginalName()
                        )),
                        250,
                        ''
                    ),
                    'path' => $path,
                    'ukuran' => $file->getSize(),
                    'tipe' => $file->getMimeType(),
                ]);
            });

        } catch (Throwable $e) {

            Storage::disk('local')->delete($path);

            throw $e;
        }


        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lampiran berhasil diunggah.',
                'data' => [
                    'id' => $lampiran->id,
                    'nama_file' => $lampiran->nama_file,
                    'ukuran' => $lampiran->ukuran,
                    'tipe' => $lampiran->tipe,
                    'download_url' => route(
                        'lampiran.download',
                        [$permintaan, $lampiran]
                    ),
                    'delete_url' => route(
                        'lampiran.destroy',
                        [$permintaan, $lampiran]
                    ),
                ],
            ], 201);
        }


        return back()->with(
            'success',
            'Lampiran berhasil diunggah.'
        );
    }

    public function download(
        Permintaan $permintaan,
        Lampiran $lampiran
    ) {
        Gate::authorize('view', $permintaan);

        abort_unless(
            $lampiran->permintaan_id === $permintaan->id,
            404
        );

        abort_unless(
            Storage::disk('local')->exists($lampiran->path),
            404,
            'File lampiran tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $lampiran->path,
            $lampiran->nama_file,
            [
                'X-Content-Type-Options' => 'nosniff',
                'Content-Type' => 'application/octet-stream',
            ]
        );
    }

    public function destroy(
        Request $request,
        Permintaan $permintaan,
        Lampiran $lampiran
    ) {
        Gate::authorize('update', $permintaan);

        abort_unless(
            $lampiran->permintaan_id === $permintaan->id,
            404
        );

        $path = DB::transaction(function () use (
            $permintaan,
            $lampiran
        ) {
            $permintaan = Permintaan::query()
                ->lockForUpdate()
                ->findOrFail($permintaan->id);

            Gate::authorize('update', $permintaan);

            $lampiran = $permintaan->lampiran()
                ->lockForUpdate()
                ->findOrFail($lampiran->id);

            $path = $lampiran->path;

            $lampiran->delete();

            return $path;
        });

        Storage::disk('local')->delete($path);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lampiran berhasil dihapus.',
                'data' => null,
            ]);
        }

        return back()->with(
            'success',
            'Lampiran berhasil dihapus.'
        );
    }
}

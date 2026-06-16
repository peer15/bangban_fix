<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatApiController extends Controller
{
    public function inbox(): JsonResponse
    {
        try {
            $user = auth()->user();

            if ($user->role === 'user') {
                $pesanans = Pesanan::where('user_id', $user->id)
                    ->whereNotNull('mitra_id')
                    ->with('mitra.user')
                    ->orderBy('created_at', 'desc')
                    ->get();
                $unreadRole = 'mitra';
            } else {
                $mitra = $user->mitra;

                if (!$mitra) {
                    return response()->json([]);
                }

                $pesanans = Pesanan::where('mitra_id', $mitra->id)
                    ->with('user')
                    ->orderBy('created_at', 'desc')
                    ->get();
                $unreadRole = 'user';
            }

            $result = $pesanans->map(function (Pesanan $pesanan) use ($unreadRole) {
                $lastChat = Chat::where('pesanan_id', $pesanan->id)->latest()->first();
                $unreadCount = Chat::where('pesanan_id', $pesanan->id)
                    ->where('sender_role', $unreadRole)
                    ->where('is_read', false)
                    ->count();

                $partnerFoto = $unreadRole === 'mitra'
                    ? $pesanan->mitra?->user?->foto_profil
                    : $pesanan->user?->foto_profil;

                return [
                    'pesanan_id' => $pesanan->id,
                    'layanan' => $pesanan->layanan,
                    'status' => $pesanan->status,
                    'partner_name' => $pesanan->mitra?->user?->name ?? $pesanan->user?->name,
                    'partner_foto' => $partnerFoto,
                    'last_message' => $lastChat?->message,
                    'last_time' => $lastChat?->created_at?->diffForHumans(),
                    'unread_count' => $unreadCount,
                ];
            });

            return response()->json($result);
        } catch (\Throwable $e) {
            Log::error('chat inbox error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat inbox.'], 500);
        }
    }

    public function messages(Pesanan $pesanan): JsonResponse
    {
        try {
            $user = auth()->user();

            // Validasi pesanan memiliki mitra sebelum bisa chat
            if (!$pesanan->mitra_id) {
                return response()->json(['message' => 'Pesanan belum memiliki mitra. Chat belum tersedia.'], 422);
            }

            if ($user->role === 'user') {
                abort_if($pesanan->user_id !== $user->id, 403, 'Akses ditolak.');
                $this->markAsRead($pesanan->id, 'mitra');
            } else {
                $mitra = $user->mitra;

                if (!$mitra) {
                    return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
                }

                abort_if($pesanan->mitra_id !== $mitra->id, 403, 'Akses ditolak.');
                $this->markAsRead($pesanan->id, 'user');
            }

            $chats = Chat::where('pesanan_id', $pesanan->id)
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(fn (Chat $chat) => [
                    'id' => $chat->id,
                    'message' => $chat->message,
                    'sender_role' => $chat->sender_role,
                    'sender_name' => $chat->sender->name,
                    'is_mine' => $chat->sender_id === $user->id,
                    'time' => $chat->created_at->format('H:i'),
                    'is_read' => $chat->is_read,
                ]);

            return response()->json($chats);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('chat messages error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat pesan.'], 500);
        }
    }

    public function send(Request $request, Pesanan $pesanan): JsonResponse
    {
        try {
            $request->validate(['message' => ['required', 'string', 'max:1000']]);

            $user = auth()->user();

            // Validasi pesanan memiliki mitra sebelum bisa chat
            if (!$pesanan->mitra_id) {
                return response()->json(['message' => 'Pesanan belum memiliki mitra. Chat belum tersedia.'], 422);
            }

            $senderRole = $user->role === 'user' ? 'user' : 'mitra';

            if ($senderRole === 'user') {
                abort_if($pesanan->user_id !== $user->id, 403, 'Akses ditolak.');
            } else {
                $mitra = $user->mitra;

                if (!$mitra) {
                    return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
                }

                abort_if($pesanan->mitra_id !== $mitra->id, 403, 'Akses ditolak.');
            }

            $chat = Chat::create([
                'pesanan_id' => $pesanan->id,
                'sender_id' => $user->id,
                'sender_role' => $senderRole,
                'message' => $request->message,
            ]);

            return response()->json([
                'id' => $chat->id,
                'message' => $chat->message,
                'sender_role' => $chat->sender_role,
                'sender_name' => $user->name,
                'is_mine' => true,
                'time' => $chat->created_at->format('H:i'),
                'is_read' => false,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('chat send error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal mengirim pesan.'], 500);
        }
    }

    public function globalUnread(): JsonResponse
    {
        try {
            $user = auth()->user();

            if ($user->role === 'user') {
                $activePesananIds = Pesanan::where('user_id', $user->id)
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->whereNotNull('mitra_id')
                    ->pluck('id');
                $senderRole = 'mitra';
            } else {
                $mitra = $user->mitra;

                if (!$mitra) {
                    return response()->json(['count' => 0]);
                }

                $activePesananIds = Pesanan::where('mitra_id', $mitra->id)
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->pluck('id');
                $senderRole = 'user';
            }

            $count = Chat::whereIn('pesanan_id', $activePesananIds)
                ->where('sender_role', $senderRole)
                ->where('is_read', false)
                ->count();

            return response()->json(['count' => $count]);
        } catch (\Throwable $e) {
            Log::error('globalUnread error: ' . $e->getMessage());
            return response()->json(['count' => 0]);
        }
    }

    private function markAsRead(int $pesananId, string $senderRole): void
    {
        Chat::where('pesanan_id', $pesananId)
            ->where('sender_role', $senderRole)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}

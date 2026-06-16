import { useEffect, useState, useRef, useCallback } from 'react';
import { View, Text, ScrollView, Alert, ActivityIndicator, Linking, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useLocalSearchParams } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import BackHeader from '@/components/BackHeader';
import { formatRupiah } from '@/lib/format';

const statusSteps = [
  { key: 'mencari_mitra', label: 'Mencari Mitra', icon: 'search' },
  { key: 'mitra_menuju', label: 'Mitra Menuju Lokasi', icon: 'navigate' },
  { key: 'dikerjakan', label: 'Sedang Dikerjakan', icon: 'construct' },
  { key: 'selesai', label: 'Selesai', icon: 'checkmark-circle' },
];

export default function TrackingScreen() {
  const { id: id_param } = useLocalSearchParams<{ id: string }>();
  const [pesanan, setPesanan] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [cekingBayar, setCekingBayar] = useState(false);

  useEffect(() => {
    const id = id_param;
    fetchPesanan();
    const interval = setInterval(() => {
      if (id) {
        api.get(`/pesanan/${id}`).then(res => {
          if (res.data && res.data.id) setPesanan(res.data); else setPesanan(null);
        }).catch(() => setPesanan(null)).finally(() => setLoading(false));
      }
    }, 5000);
    return () => clearInterval(interval);
  }, [id_param]);

  async function fetchPesanan() {
    try {
      const res = id_param ? await api.get(`/pesanan/${id_param}`) : await api.get('/pesanan/aktif');
      if (res.data && res.data.id) setPesanan(res.data); else setPesanan(null);
    } catch { setPesanan(null); } finally { setLoading(false); }
  }

  async function handleCancel() {
    if (!pesanan) return;
    Alert.alert('Batalkan Pesanan', 'Yakin ingin membatalkan?', [
      { text: 'Tidak', style: 'cancel' },
      { text: 'Ya, Batalkan', style: 'destructive', onPress: async () => {
        try { await api.post(`/pesanan/${pesanan.id}/cancel`); router.replace('/(user)/home'); }
        catch (e: any) { Alert.alert('Gagal', e.response?.data?.message || 'Tidak bisa membatalkan pesanan.'); }
      }},
    ]);
  }

  async function handleCekBayar() {
    if (!pesanan?.id) return;
    setCekingBayar(true);
    try {
      const res = await api.get(`/pesanan/${pesanan.id}/cek-bayar`);
      if (res.data.status === 'mencari_mitra') {
        Alert.alert('Pembayaran Berhasil!', 'Mencari mitra terdekat...');
        fetchPesanan();
      } else if (res.data.status === 'dibatalkan') {
        Alert.alert('Gagal', 'Pembayaran gagal atau expired.');
        router.replace('/(user)/home');
      } else {
        Alert.alert('Menunggu', 'Pembayaran masih diproses. Coba lagi nanti.');
      }
    } catch { Alert.alert('Error', 'Gagal cek status pembayaran.'); }
    finally { setCekingBayar(false); }
  }

  if (loading) return (
    <View className="flex-1 justify-center items-center bg-slate-50 dark:bg-slate-900">
      <ActivityIndicator size="large" color="#0D9488" />
    </View>
  );

  if (!pesanan) return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <BackHeader title="Tracking" />
      <View className="flex-1 justify-center items-center gap-3 p-6">
        <View className="w-[72px] h-[72px] rounded-full bg-slate-100 dark:bg-slate-800 justify-center items-center mb-2">
          <Ionicons name="receipt-outline" size={40} color="#94A3B8" />
        </View>
        <Text className="text-[15px] text-slate-500 dark:text-slate-400">Tidak ada pesanan aktif</Text>
        <TouchableOpacity onPress={() => router.replace('/(user)/home')} activeOpacity={0.8}>
          <Text className="text-teal-600 dark:text-teal-400 font-semibold mt-2">Kembali ke Beranda</Text>
        </TouchableOpacity>
      </View>
    </SafeAreaView>
  );

  // Handle menunggu_bayar state
  if (pesanan.status === 'menunggu_bayar') {
    return (
      <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
        <BackHeader title="Tracking" />
        <View className="flex-1 justify-center items-center p-6">
          <View className="w-20 h-20 rounded-full bg-amber-50 dark:bg-amber-900/30 justify-center items-center mb-5">
            <Ionicons name="card" size={36} color="#F59E0B" />
          </View>
          <Text className="text-lg font-bold text-slate-900 dark:text-white text-center">Menunggu Pembayaran</Text>
          <Text className="text-sm text-slate-500 dark:text-slate-400 text-center mt-2 mb-6">
            Selesaikan pembayaran e-wallet untuk melanjutkan pesanan
          </Text>
          <TouchableOpacity
            className={`flex-row items-center gap-2 bg-teal-600 rounded-2xl px-6 h-12 mb-3 ${cekingBayar ? 'opacity-60' : ''}`}
            activeOpacity={0.8}
            onPress={handleCekBayar}
            disabled={cekingBayar}
          >
            <Ionicons name="refresh" size={18} color="#FFF" />
            <Text className="text-white font-semibold">{cekingBayar ? 'Mengecek...' : 'Cek Status Pembayaran'}</Text>
          </TouchableOpacity>

          <TouchableOpacity
            className="flex-row items-center gap-2 border border-red-200 dark:border-red-800 rounded-2xl px-6 h-12 mb-6 bg-white dark:bg-slate-800"
            activeOpacity={0.8}
            onPress={handleCancel}
          >
            <Ionicons name="close-circle-outline" size={18} color="#EF4444" />
            <Text className="text-red-500 font-semibold">Batalkan Pesanan</Text>
          </TouchableOpacity>

          <TouchableOpacity onPress={() => router.replace('/(user)/home')} activeOpacity={0.7}>
            <Text className="text-slate-400 dark:text-slate-500 text-sm">Kembali ke Beranda</Text>
          </TouchableOpacity>
        </View>
      </SafeAreaView>
    );
  }

  const currentIndex = statusSteps.findIndex((s) => s.key === pesanan.status);
  const isMencari = pesanan.status === 'mencari_mitra';

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <BackHeader title="Tracking" />
      <ScrollView contentContainerStyle={{ padding: 20 }}>

        {/* Searching State */}
        {isMencari && (
          <View className="items-center p-7 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
            <View className="w-[88px] h-[88px] rounded-full bg-teal-50 dark:bg-teal-900/30 justify-center items-center mb-5">
              <View className="w-14 h-14 rounded-full bg-teal-600 justify-center items-center">
                <Ionicons name="search" size={28} color="#FFF" />
              </View>
            </View>
            <Text className="text-lg font-bold text-slate-900 dark:text-white">Mencari Mitra Terdekat</Text>
            <Text className="text-[13px] text-slate-500 dark:text-slate-400 mt-1">Menghubungkan kamu dengan teknisi terbaik...</Text>
            <View className="bg-teal-50 dark:bg-teal-900/30 border border-teal-600/20 rounded-2xl px-4 py-2 mt-4">
              <Text className="text-xs text-slate-900 dark:text-white font-medium">
                {pesanan.layanan} • {formatRupiah(pesanan.total_biaya)} • {pesanan.pembayaran === 'tunai' ? 'COD' : 'Online'}
              </Text>
            </View>
            <Text className="text-[11px] text-slate-400 dark:text-slate-500 mt-4">💡 Biasanya mitra merespon dalam 1-3 menit</Text>
          </View>
        )}

        {/* Found State */}
        {!isMencari && (
          <>
            {pesanan.mitra && (
              <View className="items-center py-5">
                <View className="w-[52px] h-[52px] rounded-full bg-green-500 justify-center items-center mb-3">
                  <Ionicons name="checkmark" size={24} color="#FFF" />
                </View>
                <Text className="text-lg font-bold text-slate-900 dark:text-white">Mitra Ditemukan! 🎉</Text>
              </View>
            )}

            {/* Progress Steps */}
            <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
              {statusSteps.map((step, index) => {
                const isActive = index <= currentIndex;
                const isCurrent = index === currentIndex;
                const isLast = index === statusSteps.length - 1;
                return (
                  <View key={step.key} className={`flex-row items-center relative ${!isLast ? 'pb-6' : ''}`}>
                    {!isLast && (
                      <View className="absolute left-[15px] top-[34px] w-0.5 h-6"
                        style={{ backgroundColor: index < currentIndex ? '#22C55E' : '#E2E8F0' }} />
                    )}
                    <View className="w-8 h-8 rounded-full border-2 justify-center items-center z-10"
                      style={{
                        backgroundColor: isActive ? (isCurrent ? '#0D9488' : '#22C55E') : '#F1F5F9',
                        borderColor: isActive ? (isCurrent ? '#0D9488' : '#22C55E') : '#E2E8F0',
                      }}>
                      {index < currentIndex ? (
                        <Ionicons name="checkmark" size={14} color="#FFF" />
                      ) : isCurrent ? (
                        <Ionicons name={step.icon as any} size={12} color="#FFF" />
                      ) : (
                        <Text className="text-xs text-slate-400 font-semibold">{index + 1}</Text>
                      )}
                    </View>
                    <View className="ml-4">
                      <Text className={`text-sm ${isActive ? 'text-slate-900 dark:text-white font-semibold' : 'text-slate-400 dark:text-slate-500'}`}>{step.label}</Text>
                      {isCurrent && <Text className="text-[11px] text-teal-600 dark:text-teal-400 mt-0.5 font-medium">Sedang berlangsung</Text>}
                    </View>
                  </View>
                );
              })}
            </View>

            {/* Mitra Card */}
            {pesanan.mitra && (
              <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
                <View className="flex-row items-center gap-3 mb-4">
                  <View className="w-12 h-12 rounded-2xl bg-teal-600 justify-center items-center">
                    <Ionicons name="person" size={22} color="#FFF" />
                  </View>
                  <View className="flex-1">
                    <Text className="text-base font-bold text-slate-900 dark:text-white">{pesanan.mitra.user?.name}</Text>
                    {pesanan.mitra.nama_usaha && <Text className="text-xs text-slate-500 dark:text-slate-400">{pesanan.mitra.nama_usaha}</Text>}
                    <View className="flex-row items-center gap-2 mt-1">
                      <Text className="text-xs bg-amber-50 px-1.5 py-0.5 rounded overflow-hidden">⭐ {pesanan.mitra.rating || '0'}</Text>
                      <Text className="text-[11px] text-slate-400 dark:text-slate-500">{pesanan.mitra.total_layanan || 0} layanan</Text>
                    </View>
                  </View>
                </View>
                <View className="flex-row gap-2">
                  <TouchableOpacity className="flex-1 flex-row items-center justify-center gap-1.5 py-3 rounded-xl bg-teal-600" activeOpacity={0.8} onPress={() => router.push(`/(user)/chat-room?pesananId=${pesanan.id}`)}>
                    <Ionicons name="chatbubble" size={16} color="#FFF" />
                    <Text className="text-xs text-white font-semibold">Chat</Text>
                  </TouchableOpacity>
                  {pesanan.mitra.user?.phone && (
                    <>
                      <TouchableOpacity className="flex-1 flex-row items-center justify-center gap-1.5 py-3 rounded-xl bg-green-500" activeOpacity={0.8} onPress={() => Linking.openURL(`tel:${pesanan.mitra.user.phone}`)}>
                        <Ionicons name="call" size={16} color="#FFF" />
                        <Text className="text-xs text-white font-semibold">Telepon</Text>
                      </TouchableOpacity>
                      <TouchableOpacity className="flex-1 flex-row items-center justify-center gap-1.5 py-3 rounded-xl" style={{ backgroundColor: '#25D366' }} activeOpacity={0.8} onPress={() => { const phone = pesanan.mitra.user.phone.replace(/^0/, '62').replace(/[^0-9]/g, ''); Linking.openURL(`https://wa.me/${phone}`); }}>
                        <Ionicons name="logo-whatsapp" size={16} color="#FFF" />
                        <Text className="text-xs text-white font-semibold">WA</Text>
                      </TouchableOpacity>
                    </>
                  )}
                </View>
              </View>
            )}
          </>
        )}

        {/* Cost Breakdown */}
        <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Text className="text-sm font-semibold text-slate-900 dark:text-white mb-3">Detail Biaya</Text>
          <View className="flex-row justify-between py-2">
            <Text className="text-[13px] text-slate-500 dark:text-slate-400">Layanan</Text>
            <Text className="text-[13px] font-medium text-slate-900 dark:text-white">{formatRupiah(pesanan.biaya_layanan)}</Text>
          </View>
          <View className="flex-row justify-between py-2">
            <Text className="text-[13px] text-slate-500 dark:text-slate-400">Biaya Panggil</Text>
            <Text className="text-[13px] font-medium text-slate-900 dark:text-white">{formatRupiah(pesanan.biaya_panggil)}</Text>
          </View>
          <View className="flex-row justify-between py-3 border-t border-slate-100 dark:border-slate-700 mt-1">
            <Text className="text-sm font-semibold text-slate-900 dark:text-white">Total</Text>
            <Text className="text-[15px] font-bold text-teal-600 dark:text-teal-400">{formatRupiah(pesanan.total_biaya)}</Text>
          </View>
          <View className="flex-row justify-between py-2">
            <Text className="text-[13px] text-slate-500 dark:text-slate-400">Pembayaran</Text>
            <Text className="text-[13px] font-medium text-slate-900 dark:text-white">{pesanan.pembayaran === 'tunai' ? '💵 COD' : '💳 Online'}</Text>
          </View>
        </View>

        {/* Rating button */}
        {pesanan.status === 'selesai' && !pesanan.rating && (
          <TouchableOpacity className="flex-row items-center justify-center gap-2 bg-teal-600 rounded-2xl h-[50px] mb-3" activeOpacity={0.8} onPress={() => router.push(`/(user)/rating?pesananId=${pesanan.id}`)}>
            <Ionicons name="star" size={18} color="#FFF" />
            <Text className="text-white text-[15px] font-semibold">Beri Rating</Text>
          </TouchableOpacity>
        )}

        {/* Cancel */}
        {!['selesai', 'dibatalkan', 'menunggu_bayar'].includes(pesanan.status) && (
          <TouchableOpacity className="rounded-2xl border border-red-200 dark:border-red-800 py-4 items-center bg-white dark:bg-slate-800" activeOpacity={0.8} onPress={handleCancel}>
            <Text className="text-red-500 text-[13px] font-semibold">Batalkan Pesanan</Text>
          </TouchableOpacity>
        )}

        <View className="h-8" />
      </ScrollView>
    </SafeAreaView>
  );
}

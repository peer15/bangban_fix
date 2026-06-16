import { useCallback, useState } from 'react';
import { View, Text, FlatList, Alert, RefreshControl, TouchableOpacity, Image } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { WebView } from 'react-native-webview';
import api, { API_URL } from '@/lib/api';
import { formatRupiah } from '@/lib/format';
import { layananLabelEmoji, statusLabel } from '@/lib/constants';
import { getRouteMapHtml } from '@/lib/map';

type PesananItem = {
  id: number; layanan: string; status: string; total_biaya: number;
  pembayaran: string; catatan_lokasi: string | null; created_at: string;
  mitra_id: number | null; latitude: number; longitude: number;
  user: { name: string; phone: string; foto_profil?: string | null };
};

export default function PesananMasukScreen() {
  const [tab, setTab] = useState<'masuk' | 'aktif'>('masuk');
  const [pesananMasuk, setPesananMasuk] = useState<PesananItem[]>([]);
  const [pesananAktif, setPesananAktif] = useState<PesananItem[]>([]);
  const [mitraLoc, setMitraLoc] = useState<{ lat: number; lng: number } | null>(null);
  const [refreshing, setRefreshing] = useState(false);

  useFocusEffect(useCallback(() => { fetchAll(); }, []));

  async function fetchAll() {
    try {
      const [masukRes, dashRes] = await Promise.all([api.get('/mitra/pesanan-masuk'), api.get('/mitra/dashboard')]);
      setPesananMasuk(masukRes.data);
      setPesananAktif(dashRes.data.pesanan_masuk || []);
      if (dashRes.data.mitra?.latitude && dashRes.data.mitra?.longitude) setMitraLoc({ lat: dashRes.data.mitra.latitude, lng: dashRes.data.mitra.longitude });
    } catch (e: any) { console.error('Gagal memuat pesanan:', e); }
  }

  async function onRefresh() { setRefreshing(true); await fetchAll(); setRefreshing(false); }

  async function handleTerima(id: number) {
    Alert.alert('Terima Pesanan', 'Yakin ingin menerima?', [
      { text: 'Batal', style: 'cancel' },
      { text: 'Terima', onPress: async () => { try { await api.post(`/mitra/pesanan/${id}/terima`); Alert.alert('Berhasil', 'Pesanan diterima!'); fetchAll(); } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal.'); } } },
    ]);
  }

  async function handleUpdateStatus(id: number, newStatus: string) {
    const label = newStatus === 'dikerjakan' ? 'Mulai Kerjakan' : 'Selesaikan';
    Alert.alert(label, `Ubah status ke "${newStatus}"?`, [
      { text: 'Batal', style: 'cancel' },
      { text: 'Ya', onPress: async () => { try { await api.patch(`/mitra/pesanan/${id}/status`, { status: newStatus }); Alert.alert('Berhasil', 'Status diperbarui!'); fetchAll(); } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal.'); } } },
    ]);
  }

  async function handleCancel(id: number) {
    Alert.alert('Batalkan', 'Yakin batalkan pesanan ini?', [
      { text: 'Tidak', style: 'cancel' },
      { text: 'Ya, Batalkan', style: 'destructive', onPress: async () => { try { await api.post(`/mitra/pesanan/${id}/cancel`); Alert.alert('Berhasil', 'Pesanan dibatalkan.'); fetchAll(); } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal.'); } } },
    ]);
  }

  const mitraStatusLabel: Record<string, { label: string; color: string; bg: string }> = {
    mitra_menuju: { label: 'Menuju Lokasi', color: '#0E7490', bg: '#CFFAFE' },
    dikerjakan: { label: 'Dikerjakan', color: '#6D28D9', bg: '#EDE9FE' },
  };
  function getNextStatus(current: string): string | null { if (current === 'mitra_menuju') return 'dikerjakan'; if (current === 'dikerjakan') return 'selesai'; return null; }

  const baseUrl = API_URL.replace('/api', '');

  function renderMasukItem({ item }: { item: PesananItem }) {
    const fotoUri = item.user.foto_profil ? `${baseUrl}/storage/${item.user.foto_profil}` : null;
    return (
      <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 mb-3 border border-slate-100 dark:border-slate-700 shadow-sm">
        <View className="flex-row justify-between items-center">
          <Text className="text-[15px] font-semibold text-slate-900 dark:text-white">{layananLabelEmoji[item.layanan] || item.layanan}</Text>
          <Text className="text-[15px] font-bold text-teal-600 dark:text-teal-400">{formatRupiah(item.total_biaya)}</Text>
        </View>
        <View className="flex-row items-center mt-3 gap-3">
          {fotoUri ? (
            <Image source={{ uri: fotoUri }} className="w-10 h-10 rounded-full" />
          ) : (
            <View className="w-10 h-10 rounded-full bg-slate-100 items-center justify-center">
              <Ionicons name="person" size={20} color="#94A3B8" />
            </View>
          )}
          <View className="flex-1">
            <Text className="text-sm font-medium text-slate-900 dark:text-white">{item.user.name}</Text>
            <Text className="text-xs text-slate-400 dark:text-slate-500">{item.user.phone}</Text>
          </View>
        </View>
        <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-2">💳 {item.pembayaran === 'tunai' ? 'Tunai' : 'E-Wallet'}</Text>
        {item.catatan_lokasi && <Text className="text-xs text-slate-400 dark:text-slate-500 mt-1">📍 {item.catatan_lokasi}</Text>}
        <TouchableOpacity
          className="flex-row items-center justify-center gap-2 bg-green-500 rounded-2xl py-3 mt-4"
          activeOpacity={0.8}
          onPress={() => handleTerima(item.id)}
        >
          <Ionicons name="checkmark-circle" size={18} color="#FFF" />
          <Text className="text-white font-semibold text-sm">Terima Pesanan</Text>
        </TouchableOpacity>
      </View>
    );
  }

  function renderAktifItem({ item }: { item: PesananItem }) {
    const status = mitraStatusLabel[item.status];
    const nextStatus = getNextStatus(item.status);
    const nextLabel = nextStatus === 'dikerjakan' ? '🔨 Mulai Kerjakan' : nextStatus === 'selesai' ? '✅ Selesai' : null;
    const fotoUri = item.user?.foto_profil ? `${baseUrl}/storage/${item.user.foto_profil}` : null;

    return (
      <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 mb-3 border border-slate-100 dark:border-slate-700 shadow-sm">
        <View className="flex-row justify-between items-center">
          <Text className="text-[15px] font-semibold text-slate-900 dark:text-white">{layananLabelEmoji[item.layanan] || item.layanan}</Text>
          {status && (
            <View className="rounded-full px-3 py-1" style={{ backgroundColor: status.bg }}>
              <Text className="text-[10px] font-semibold" style={{ color: status.color }}>{status.label}</Text>
            </View>
          )}
        </View>
        <View className="flex-row items-center mt-3 gap-3">
          {fotoUri ? (
            <Image source={{ uri: fotoUri }} className="w-10 h-10 rounded-full" />
          ) : (
            <View className="w-10 h-10 rounded-full bg-slate-100 items-center justify-center">
              <Ionicons name="person" size={20} color="#94A3B8" />
            </View>
          )}
          <View className="flex-1">
            <Text className="text-sm font-medium text-slate-900 dark:text-white">{item.user?.name}</Text>
            <Text className="text-xs text-slate-400 dark:text-slate-500">{item.user?.phone}</Text>
          </View>
          <Text className="text-[15px] font-bold text-teal-600 dark:text-teal-400">{formatRupiah(item.total_biaya)}</Text>
        </View>

        {mitraLoc && item.latitude && item.longitude && (
          <View className="mt-4 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-600">
            <WebView
              style={{ width: '100%', height: 200 }}
              originWhitelist={['*']}
              source={{ html: getRouteMapHtml(mitraLoc.lat, mitraLoc.lng, item.latitude, item.longitude) }}
              javaScriptEnabled domStorageEnabled scrollEnabled={false} nestedScrollEnabled
            />
          </View>
        )}

        <View className="flex-row gap-2 mt-4">
          <TouchableOpacity
            className="flex-row items-center justify-center gap-1.5 py-3 px-4 rounded-xl border-[1.5px] border-teal-600"
            activeOpacity={0.8}
            onPress={() => router.push(`/(mitra)/chat-room?pesananId=${item.id}`)}
          >
            <Ionicons name="chatbubble" size={16} color="#0D9488" />
            <Text className="text-[13px] text-teal-600 dark:text-teal-400 font-semibold">Chat</Text>
          </TouchableOpacity>
          {nextStatus && (
            <TouchableOpacity
              className="flex-1 items-center justify-center py-3 rounded-xl bg-teal-600"
              activeOpacity={0.8}
              onPress={() => handleUpdateStatus(item.id, nextStatus)}
            >
              <Text className="text-[13px] text-white font-semibold">{nextLabel}</Text>
            </TouchableOpacity>
          )}
        </View>

        <TouchableOpacity className="mt-3 items-center" activeOpacity={0.7} onPress={() => handleCancel(item.id)}>
          <Text className="text-xs text-red-500 font-medium">Batalkan</Text>
        </TouchableOpacity>
      </View>
    );
  }

  const data = tab === 'masuk' ? pesananMasuk : pesananAktif;

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      {/* Tab switcher */}
      <View className="flex-row px-5 pt-5 gap-2">
        <TouchableOpacity
          className={`flex-1 py-3 rounded-2xl items-center border-[1.5px] ${tab === 'masuk' ? 'border-teal-600 bg-teal-600' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800'}`}
          activeOpacity={0.8}
          onPress={() => setTab('masuk')}
        >
          <Text className={`text-[13px] font-semibold ${tab === 'masuk' ? 'text-white' : 'text-slate-500 dark:text-slate-400 dark:text-slate-500'}`}>Masuk ({pesananMasuk.length})</Text>
        </TouchableOpacity>
        <TouchableOpacity
          className={`flex-1 py-3 rounded-2xl items-center border-[1.5px] ${tab === 'aktif' ? 'border-teal-600 bg-teal-600' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800'}`}
          activeOpacity={0.8}
          onPress={() => setTab('aktif')}
        >
          <Text className={`text-[13px] font-semibold ${tab === 'aktif' ? 'text-white' : 'text-slate-500 dark:text-slate-400 dark:text-slate-500'}`}>Aktif ({pesananAktif.length})</Text>
        </TouchableOpacity>
      </View>

      <FlatList
        data={data}
        keyExtractor={(item) => item.id.toString()}
        renderItem={tab === 'masuk' ? renderMasukItem : renderAktifItem}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
        contentContainerStyle={data.length === 0 ? { flex: 1, justifyContent: 'center', alignItems: 'center' } : { padding: 20 }}
        ListEmptyComponent={
          <View className="items-center gap-3">
            <Ionicons name="hourglass-outline" size={48} color="#94A3B8" />
            <Text className="text-sm text-slate-400 dark:text-slate-500 font-medium">{tab === 'masuk' ? 'Belum ada pesanan masuk' : 'Tidak ada pesanan aktif'}</Text>
          </View>
        }
      />
    </SafeAreaView>
  );
}

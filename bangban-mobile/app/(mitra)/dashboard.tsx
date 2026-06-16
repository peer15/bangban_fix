import { useCallback, useState, useEffect } from 'react';
import { View, Text, ScrollView, RefreshControl, Alert, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '@/lib/auth-context';
import api from '@/lib/api';
import { formatRupiah } from '@/lib/format';

export default function MitraDashboard() {
  const { user } = useAuth();
  const [data, setData] = useState<any>(null);
  const [refreshing, setRefreshing] = useState(false);
  const [toggling, setToggling] = useState(false);

  useFocusEffect(useCallback(() => { fetchDashboard(); }, []));

  async function fetchDashboard() {
    try { const res = await api.get('/mitra/dashboard'); setData(res.data); } catch (e: any) { console.error('Gagal memuat dashboard:', e); }
  }

  async function onRefresh() { setRefreshing(true); await fetchDashboard(); setRefreshing(false); }

  async function handleToggleOpen() {
    setToggling(true);
    try { const res = await api.post('/mitra/toggle-open'); Alert.alert('Berhasil', res.data.message); await fetchDashboard(); } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal mengubah status.'); }
    setToggling(false);
  }

  useEffect(() => {
    if (data) {
      const s = data.mitra?.status;
      if (s === 'pending' || s === 'nonaktif') router.replace('/(mitra)/waiting');
    }
  }, [data]);

  if (!data) return null;
  const { mitra, pesanan_masuk, total_selesai, pendapatan_bulan } = data;
  if (mitra?.status !== 'aktif') return null;

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <ScrollView className="flex-1" refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}>

        <View className="flex-row items-center px-5 pt-5 pb-2">
          <View className="flex-1">
            <Text className="text-xl font-bold text-slate-900 dark:text-white">Halo, {user?.name?.split(' ')[0]}</Text>
            <Text className="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ringkasan aktivitas toko kamu</Text>
          </View>
          <TouchableOpacity
            className={`flex-row items-center gap-1.5 py-2 px-4 rounded-xl border-[1.5px] ${mitra.is_open ? 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/30' : 'border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/30'}`}
            activeOpacity={0.8} onPress={handleToggleOpen} disabled={toggling}
          >
            <Ionicons name={mitra.is_open ? 'close' : 'storefront'} size={14} color={mitra.is_open ? '#EF4444' : '#22C55E'} />
            <Text className={`text-xs font-semibold ${mitra.is_open ? 'text-red-500' : 'text-green-500'}`}>{mitra.is_open ? 'Tutup' : 'Buka'}</Text>
          </TouchableOpacity>
        </View>

        <View className="mx-5 mt-2 bg-teal-700 dark:bg-teal-800 rounded-3xl p-6">
          <Text className="text-[10px] text-white/60 tracking-widest font-semibold">SALDO TERSEDIA</Text>
          <Text className="text-3xl font-bold text-white mt-1">{formatRupiah(mitra.saldo || 0)}</Text>
          <TouchableOpacity className="flex-row items-center gap-1.5 mt-4 bg-white/15 border border-white/25 rounded-xl py-2 px-4 self-start" activeOpacity={0.8} onPress={() => router.push('/(mitra)/saldo')}>
            <Ionicons name="wallet-outline" size={14} color="#FFF" />
            <Text className="text-white text-xs font-medium">Detail</Text>
          </TouchableOpacity>
        </View>

        <View className="flex-row mx-5 mt-4 gap-2">
          <View className="flex-1 rounded-2xl p-4 items-center bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm">
            <View className="w-9 h-9 rounded-xl bg-green-50 dark:bg-green-900/30 justify-center items-center mb-2">
              <Ionicons name="checkmark-done" size={18} color="#166534" />
            </View>
            <Text className="text-[13px] font-bold text-slate-900 dark:text-white">{total_selesai}</Text>
            <Text className="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Total Layanan</Text>
          </View>
          <View className="flex-1 rounded-2xl p-4 items-center bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm">
            <View className="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 justify-center items-center mb-2">
              <Ionicons name="cash" size={18} color="#92400E" />
            </View>
            <Text className="text-[13px] font-bold text-slate-900 dark:text-white">{formatRupiah(pendapatan_bulan)}</Text>
            <Text className="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Bulan Ini</Text>
          </View>
          <View className="flex-1 rounded-2xl p-4 items-center bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm">
            <View className="w-9 h-9 rounded-xl bg-purple-50 dark:bg-purple-900/30 justify-center items-center mb-2">
              <Ionicons name="cube" size={18} color="#6D28D9" />
            </View>
            <Text className="text-[13px] font-bold text-slate-900 dark:text-white">{pesanan_masuk?.length || 0}</Text>
            <Text className="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Aktif</Text>
          </View>
        </View>

        <View className="flex-row items-center gap-4 mx-5 mt-4 rounded-2xl p-4 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm">
          <Text className="text-3xl font-bold text-slate-900 dark:text-white">{Number(mitra.rating || 0).toFixed(1)}</Text>
          <View>
            <Text className="text-sm">{'⭐'.repeat(Math.min(5, Math.round(Number(mitra.rating) || 0)))}</Text>
            <Text className="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">dari {mitra.total_layanan || 0} layanan</Text>
          </View>
        </View>

        <View className="mx-5 mt-4 bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
          <View className="flex-row justify-between items-center mb-4">
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white">Pesanan Aktif</Text>
            <TouchableOpacity onPress={() => router.push('/(mitra)/pesanan')} activeOpacity={0.7}>
              <Text className="text-xs text-teal-600 dark:text-teal-400 font-semibold">Lihat semua</Text>
            </TouchableOpacity>
          </View>
          {pesanan_masuk?.length > 0 ? pesanan_masuk.slice(0, 3).map((p: any) => (
            <View key={p.id} className="p-4 border border-slate-100 dark:border-slate-700 rounded-2xl mb-2">
              <View className="flex-row justify-between items-center">
                <Text className="text-[13px] font-semibold text-slate-900 dark:text-white">{p.layanan}</Text>
                <View className="rounded-full px-2.5 py-1" style={{ backgroundColor: p.status === 'mitra_menuju' ? '#DBEAFE' : p.status === 'dikerjakan' ? '#EDE9FE' : '#FEF3C7' }}>
                  <Text className="text-[10px] font-semibold" style={{ color: p.status === 'mitra_menuju' ? '#1D4ED8' : p.status === 'dikerjakan' ? '#6D28D9' : '#92400E' }}>
                    {p.status === 'mitra_menuju' ? 'Menuju' : p.status === 'dikerjakan' ? 'Dikerjakan' : 'Mencari'}
                  </Text>
                </View>
              </View>
              <Text className="text-xs text-slate-500 dark:text-slate-400 mt-1.5">👤 {p.user?.name}</Text>
              <Text className="text-sm font-bold text-teal-600 dark:text-teal-400 mt-1">{formatRupiah(p.total_biaya)}</Text>
            </View>
          )) : (
            <View className="items-center py-6 gap-2">
              <Ionicons name="cube-outline" size={32} color="#94A3B8" />
              <Text className="text-[13px] text-slate-400 dark:text-slate-500">Belum ada pesanan aktif</Text>
            </View>
          )}
        </View>

        <View className="h-5" />
      </ScrollView>
    </SafeAreaView>
  );
}

import { useState, useCallback } from 'react';
import { View, Text, FlatList, RefreshControl, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import { formatRupiah } from '@/lib/format';
import { layananLabel, statusLabel } from '@/lib/constants';

type Pesanan = { id: number; layanan: string; status: string; total_biaya: number; pembayaran: string; created_at: string; rating?: any; mitra?: { user?: { name: string } } };

export default function RiwayatScreen() {
  const [pesanans, setPesanans] = useState<Pesanan[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  useFocusEffect(useCallback(() => { fetchRiwayat(); }, []));
  async function fetchRiwayat() { try { const res = await api.get('/riwayat'); setPesanans(res.data.data || []); } catch (e: any) { console.error('Gagal memuat riwayat:', e); } }
  async function onRefresh() { setRefreshing(true); await fetchRiwayat(); setRefreshing(false); }

  function renderItem({ item }: { item: Pesanan }) {
    const status = statusLabel[item.status] || { label: item.status, color: '#94A3B8', bg: '#F1F5F9' };
    return (
      <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 mb-3 border border-slate-100 dark:border-slate-700 shadow-sm">
        <View className="flex-row justify-between items-center">
          <View className="flex-row items-center gap-3">
            <View className="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 justify-center items-center">
              <Ionicons name="construct-outline" size={16} color="#0D9488" />
            </View>
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white">{layananLabel[item.layanan] || item.layanan}</Text>
          </View>
          <View className="rounded-full px-3 py-1" style={{ backgroundColor: status.bg }}>
            <Text className="text-[11px] font-semibold" style={{ color: status.color }}>{status.label}</Text>
          </View>
        </View>
        <View className="h-px bg-slate-100 dark:bg-slate-700 my-3" />
        <View className="flex-row items-center gap-1.5">
          <Ionicons name="person-outline" size={14} color="#94A3B8" />
          <Text className="text-[13px] text-slate-500 dark:text-slate-400">{item.mitra?.user?.name || 'Belum ada mitra'}</Text>
        </View>
        <View className="flex-row justify-between mt-3">
          <Text className="text-[15px] font-bold text-teal-600 dark:text-teal-400">{formatRupiah(item.total_biaya)}</Text>
          <Text className="text-xs text-slate-400 dark:text-slate-500">{new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}</Text>
        </View>
        {item.status === 'selesai' && !item.rating && (
          <TouchableOpacity className="flex-row items-center gap-1.5 self-start mt-3 border border-teal-600 dark:border-teal-400 rounded-2xl py-2 px-4 bg-teal-50 dark:bg-teal-900/30" activeOpacity={0.8} onPress={() => router.push(`/(user)/rating?pesananId=${item.id}`)}>
            <Ionicons name="star" size={14} color="#0D9488" />
            <Text className="text-xs text-teal-600 dark:text-teal-400 font-semibold">Beri Rating</Text>
          </TouchableOpacity>
        )}
        {item.status === 'selesai' && item.rating && (
          <View className="flex-row items-center gap-1.5 self-start mt-3 py-2 px-4">
            <Ionicons name="star" size={14} color="#F59E0B" />
            <Text className="text-xs text-amber-500 font-semibold">{item.rating.bintang}/5 — Sudah dirating</Text>
          </View>
        )}
      </View>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <View className="px-5 pt-5 pb-3">
        <Text className="text-2xl font-bold text-slate-900 dark:text-white">Riwayat</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 mt-1">Pesanan yang sudah selesai</Text>
      </View>
      <FlatList
        className="flex-1"
        data={pesanans}
        keyExtractor={(item) => item.id.toString()}
        renderItem={renderItem}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
        contentContainerStyle={pesanans.length === 0 ? { flex: 1, justifyContent: 'center', alignItems: 'center' } : { paddingHorizontal: 20, paddingBottom: 20 }}
        ListEmptyComponent={
          <View className="items-center p-6">
            <View className="w-20 h-20 rounded-full bg-slate-100 dark:bg-slate-800 justify-center items-center mb-4">
              <Ionicons name="receipt-outline" size={40} color="#94A3B8" />
            </View>
            <Text className="text-base font-semibold text-slate-900 dark:text-white mb-1">Belum Ada Riwayat</Text>
            <Text className="text-[13px] text-slate-400 dark:text-slate-500 text-center">Pesanan yang sudah selesai akan muncul di sini</Text>
          </View>
        }
      />
    </SafeAreaView>
  );
}

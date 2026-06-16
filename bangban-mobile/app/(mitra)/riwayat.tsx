import { useCallback, useState } from 'react';
import { View, Text, FlatList, RefreshControl } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import { formatRupiah } from '@/lib/format';

export default function MitraRiwayatScreen() {
  const [pesanans, setPesanans] = useState<any[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  useFocusEffect(useCallback(() => { fetchRiwayat(); }, []));
  async function fetchRiwayat() { try { const res = await api.get('/mitra/riwayat'); setPesanans(res.data.data || []); } catch {} }
  async function onRefresh() { setRefreshing(true); await fetchRiwayat(); setRefreshing(false); }

  function renderItem({ item }: { item: any }) {
    return (
      <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 mb-3 border border-slate-100 dark:border-slate-700 shadow-sm">
        <View className="flex-row justify-between items-center">
          <Text className="text-sm font-semibold text-slate-900 dark:text-white">{item.layanan}</Text>
          <Text className="text-[15px] font-bold text-teal-600 dark:text-teal-400">{formatRupiah(item.total_biaya)}</Text>
        </View>
        <View className="flex-row items-center gap-1.5 mt-2">
          <Ionicons name="person-outline" size={14} color="#94A3B8" />
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500">{item.user?.name}</Text>
        </View>
        <Text className="text-xs text-slate-400 dark:text-slate-500 mt-1.5">
          {new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}
        </Text>
      </View>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <View className="px-5 pt-5 pb-3">
        <Text className="text-2xl font-bold text-slate-900 dark:text-white">Riwayat</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-1">Pesanan yang sudah selesai</Text>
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
            <Text className="text-[13px] text-slate-400 dark:text-slate-500">Pesanan selesai akan muncul di sini</Text>
          </View>
        }
      />
    </SafeAreaView>
  );
}

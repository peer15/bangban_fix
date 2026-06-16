import { useCallback, useState } from 'react';
import { View, Text, FlatList, RefreshControl, Alert, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import BackHeader from '@/components/BackHeader';

export default function SaldoScreen() {
  const [saldo, setSaldo] = useState(0);
  const [riwayat, setRiwayat] = useState<any[]>([]);
  const [refreshing, setRefreshing] = useState(false);
  const [cashing, setCashing] = useState(false);

  useFocusEffect(useCallback(() => { fetchSaldo(); }, []));
  async function fetchSaldo() { try { const res = await api.get('/mitra/saldo'); setSaldo(res.data.saldo); setRiwayat(res.data.riwayat?.data || []); } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal memuat saldo.'); } }
  async function onRefresh() { setRefreshing(true); await fetchSaldo(); setRefreshing(false); }
  function formatRupiah(n: number) { return n.toLocaleString('id-ID'); }

  async function handleCairkan() {
    if (saldo < 50000) { Alert.alert('Gagal', 'Saldo minimum pencairan Rp 50.000'); return; }
    Alert.alert('Cairkan Saldo', `Cairkan Rp ${formatRupiah(saldo)}?`, [
      { text: 'Batal', style: 'cancel' },
      { text: 'Cairkan', onPress: async () => {
        setCashing(true);
        try { const res = await api.post('/mitra/saldo/cairkan'); Alert.alert('Berhasil', res.data.message); fetchSaldo(); }
        catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal mencairkan.'); }
        finally { setCashing(false); }
      }},
    ]);
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      {/* Saldo Card */}
      <View className="mx-5 mt-5 p-6 rounded-3xl bg-teal-700 items-center">
        <Text className="text-[13px] text-white/70">Saldo Tersedia</Text>
        <Text className="text-3xl font-bold text-white mt-1">Rp {formatRupiah(saldo)}</Text>
        <TouchableOpacity
          className={`flex-row items-center gap-2 mt-5 bg-white dark:bg-slate-800/20 border border-white/30 rounded-2xl py-3 px-6 ${cashing ? 'opacity-60' : ''}`}
          activeOpacity={0.8}
          onPress={handleCairkan}
          disabled={cashing}
        >
          <Ionicons name="wallet-outline" size={18} color="#FFF" />
          <Text className="text-white font-semibold text-sm">{cashing ? 'Memproses...' : 'Cairkan'}</Text>
        </TouchableOpacity>
      </View>

      <Text className="text-base font-semibold text-slate-900 dark:text-white mx-5 mt-5 mb-3">Riwayat Saldo</Text>
      <FlatList
        data={riwayat}
        keyExtractor={(item) => item.id.toString()}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
        contentContainerStyle={{ paddingHorizontal: 20 }}
        renderItem={({ item }) => (
          <View className="flex-row justify-between items-center p-4 mb-2 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
            <View className="flex-1">
              <Text className="text-[13px] text-slate-900 dark:text-white max-w-[200px]" numberOfLines={2}>{item.keterangan}</Text>
              <Text className="text-[11px] text-slate-400 dark:text-slate-500 mt-1">{new Date(item.created_at).toLocaleDateString('id-ID')}</Text>
            </View>
            <Text className={`text-sm font-bold ${item.jenis === 'masuk' ? 'text-green-500' : 'text-red-500'}`}>
              {item.jenis === 'masuk' ? '+' : '-'}Rp {formatRupiah(item.jumlah)}
            </Text>
          </View>
        )}
        ListEmptyComponent={
          <Text className="text-center text-slate-400 dark:text-slate-500 mt-10 text-sm">Belum ada riwayat</Text>
        }
      />
    </SafeAreaView>
  );
}

import { useCallback, useState } from 'react';
import { View, Text, FlatList, RefreshControl, TouchableOpacity, Alert } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { WebView } from 'react-native-webview';
import api, { API_URL } from '@/lib/api';
import BackHeader from '@/components/BackHeader';

export default function LanggananScreen() {
  const [data, setData] = useState<any>(null);
  const [refreshing, setRefreshing] = useState(false);
  const [paying, setPaying] = useState(false);
  const [checking, setChecking] = useState(false);
  const [paymentUrl, setPaymentUrl] = useState<string | null>(null);

  useFocusEffect(useCallback(() => { fetchData(); }, []));
  async function fetchData() { try { const res = await api.get('/mitra/langganan'); setData(res.data); } catch (e: any) { console.error('Gagal memuat langganan:', e); } }
  async function onRefresh() { setRefreshing(true); await fetchData(); setRefreshing(false); }

  async function handleBayarLangganan() {
    setPaying(true);
    try {
      const callbackUrl = API_URL.replace('/api', '') + '/pembayaran/callback';
      const res = await api.post('/mitra/langganan/bayar', { callback_url: callbackUrl });
      if (res.data.success && res.data.payment_url) {
        setPaymentUrl(res.data.payment_url);
      } else {
        Alert.alert('Gagal', res.data.message || 'Gagal membuat pembayaran.');
      }
    } catch (e: any) {
      Alert.alert('Error', e.response?.data?.message || 'Terjadi kesalahan.');
    } finally {
      setPaying(false);
    }
  }

  async function handleCekStatus() {
    setChecking(true);
    try {
      const res = await api.get('/mitra/pembayaran/status');
      if (res.data.status === 'lunas') {
        Alert.alert('Berhasil', 'Pembayaran berhasil! Langganan diperpanjang.');
        fetchData();
      } else if (res.data.status === 'pending') {
        Alert.alert('Menunggu', 'Pembayaran masih diproses. Coba lagi nanti.');
      } else if (res.data.status === 'gagal') {
        Alert.alert('Gagal', 'Pembayaran gagal. Silakan coba lagi.');
        fetchData();
      } else {
        Alert.alert('Info', 'Tidak ada pembayaran pending.');
      }
    } catch (e: any) {
      Alert.alert('Error', 'Gagal cek status.');
    } finally {
      setChecking(false);
    }
  }

  // Payment WebView
  if (paymentUrl) {
    return (
      <SafeAreaView className="flex-1 bg-white dark:bg-slate-900" edges={['top']}>
        <View className="flex-row items-center justify-between px-5 py-3 border-b border-slate-100 dark:border-slate-700">
          <TouchableOpacity onPress={() => setPaymentUrl(null)} activeOpacity={0.8}>
            <Ionicons name="arrow-back" size={24} color="#1E293B" />
          </TouchableOpacity>
          <Text className="text-base font-semibold text-slate-900 dark:text-white">Pembayaran Langganan</Text>
          <TouchableOpacity onPress={async () => { setPaymentUrl(null); await handleCekStatus(); }} activeOpacity={0.8}>
            <Text className="text-sm font-bold text-teal-600 dark:text-teal-400">Sudah Bayar</Text>
          </TouchableOpacity>
        </View>
        <WebView
          source={{ uri: paymentUrl }}
          onNavigationStateChange={(navState) => {
            const url = navState.url || '';
            if (url.includes('bangban.id/payment/done') || 
                (url.includes('192.168.') && url.includes('/pembayaran')) ||
                (url.includes('127.0.0.1') && url.includes('/pembayaran'))) {
              setPaymentUrl(null);
              setTimeout(() => handleCekStatus(), 1500);
            }
          }}
          javaScriptEnabled
          domStorageEnabled
          style={{ flex: 1 }}
        />
      </SafeAreaView>
    );
  }

  const statusColor: Record<string, { color: string; bg: string }> = {
    lunas: { color: '#166534', bg: '#DCFCE7' },
    pending: { color: '#92400E', bg: '#FEF3C7' },
    gagal: { color: '#991B1B', bg: '#FEE2E2' },
  };

  const isExpired = !data?.mitra?.subscription_sampai || new Date(data.mitra.subscription_sampai) < new Date();
  const isActive = data?.mitra?.subscription_sampai && new Date(data.mitra.subscription_sampai) >= new Date();
  const hasPending = data?.riwayat?.some((r: any) => r.status === 'pending');

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <FlatList
        data={data?.riwayat || []}
        keyExtractor={(item) => item.id.toString()}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
        contentContainerStyle={{ paddingHorizontal: 20, paddingBottom: 30 }}
        ListHeaderComponent={
          <>
            {/* Status Langganan */}
            <View className="flex-row items-center gap-4 mt-5 p-5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm">
              <View className="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-900/30 justify-center items-center">
                <Ionicons name="card" size={24} color="#0D9488" />
              </View>
              <View className="flex-1">
                <Text className="text-xs text-slate-400 dark:text-slate-500">Status Mitra</Text>
                <Text className="text-lg font-bold text-slate-900 dark:text-white capitalize mt-0.5">{data?.mitra?.status || '-'}</Text>
                {data?.mitra?.subscription_sampai && (
                  <Text className="text-xs text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-0.5">
                    Berlaku sampai: {new Date(data.mitra.subscription_sampai).toLocaleDateString('id-ID')}
                    {isExpired && <Text className="text-red-500 font-bold"> (Expired)</Text>}
                  </Text>
                )}
              </View>
            </View>

            {/* Bayar Button */}
            {isActive ? (
              <View className="mt-4 rounded-2xl h-14 items-center justify-center flex-row gap-2 bg-slate-200">
                <Ionicons name="checkmark-circle" size={20} color="#64748B" />
                <Text className="text-slate-500 dark:text-slate-400 dark:text-slate-500 text-sm font-semibold">
                  Aktif sampai {new Date(data.mitra.subscription_sampai).toLocaleDateString('id-ID')}
                </Text>
              </View>
            ) : (
              <TouchableOpacity
                className={`mt-4 rounded-2xl h-14 items-center justify-center flex-row gap-2 ${paying ? 'opacity-60 bg-teal-500' : 'bg-teal-600'}`}
                onPress={handleBayarLangganan}
                disabled={paying}
                activeOpacity={0.8}
              >
                <Ionicons name="card-outline" size={20} color="#FFF" />
                <Text className="text-white text-base font-bold">
                  {paying ? 'Memproses...' : 'Bayar Langganan (Rp 150.000)'}
                </Text>
              </TouchableOpacity>
            )}

            {/* Cek Status Button */}
            {hasPending && (
              <TouchableOpacity
                className={`mt-3 rounded-2xl h-12 items-center justify-center flex-row gap-2 border-2 border-teal-600 bg-teal-50 dark:bg-teal-900/30 ${checking ? 'opacity-60' : ''}`}
                onPress={handleCekStatus}
                disabled={checking}
                activeOpacity={0.8}
              >
                <Ionicons name="refresh" size={18} color="#0D9488" />
                <Text className="text-teal-600 dark:text-teal-400 text-sm font-bold">
                  {checking ? 'Mengecek...' : 'Cek Status Pembayaran'}
                </Text>
              </TouchableOpacity>
            )}

            <Text className="text-base font-semibold text-slate-900 dark:text-white mt-6 mb-3">Riwayat Pembayaran</Text>
          </>
        }
        renderItem={({ item }) => {
          const sc = statusColor[item.status] || { color: '#94A3B8', bg: '#F1F5F9' };
          return (
            <View className="flex-row justify-between items-center p-4 mb-2 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
              <View className="flex-1">
                <Text className="text-sm font-semibold text-slate-900 dark:text-white">{item.jenis === 'pendaftaran' ? 'Pendaftaran' : 'Langganan'}</Text>
                <Text className="text-[11px] text-slate-400 dark:text-slate-500 mt-1">{new Date(item.created_at).toLocaleDateString('id-ID')}</Text>
              </View>
              <View className="items-end">
                <Text className="text-sm font-bold text-teal-600 dark:text-teal-400">Rp {(item.jumlah || 0).toLocaleString('id-ID')}</Text>
                <View className="rounded-full px-2.5 py-0.5 mt-1" style={{ backgroundColor: sc.bg }}>
                  <Text className="text-[10px] font-semibold capitalize" style={{ color: sc.color }}>{item.status}</Text>
                </View>
              </View>
            </View>
          );
        }}
        ListEmptyComponent={<Text className="text-center text-slate-400 dark:text-slate-500 mt-10 text-sm">Belum ada riwayat pembayaran</Text>}
      />
    </SafeAreaView>
  );
}

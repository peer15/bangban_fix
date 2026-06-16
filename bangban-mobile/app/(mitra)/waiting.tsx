import { useState, useCallback } from 'react';
import { View, Text, ScrollView, RefreshControl, TouchableOpacity, Alert } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '@/lib/auth-context';
import api from '@/lib/api';

export default function WaitingScreen() {
  const { logout } = useAuth();
  const [refreshing, setRefreshing] = useState(false);
  const [status, setStatus] = useState<string>('pending');

  useFocusEffect(useCallback(() => { checkStatus(); }, []));

  async function checkStatus() {
    try {
      const res = await api.get('/mitra/dashboard');
      const mitraStatus = res.data?.mitra?.status;
      setStatus(mitraStatus);
      if (mitraStatus === 'aktif') {
        router.replace('/(mitra)/dashboard');
      }
    } catch (e: any) {
      console.error('Gagal mengecek status:', e);
    }
  }

  async function onRefresh() { setRefreshing(true); await checkStatus(); setRefreshing(false); }

  const isPending = status === 'pending';

  return (
    <SafeAreaView className="flex-1 bg-white dark:bg-slate-900">
      <ScrollView contentContainerStyle={{ flexGrow: 1, justifyContent: 'center', padding: 24 }} refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}>
        <View className="items-center">
          <View className={`w-20 h-20 rounded-full justify-center items-center mb-5 ${isPending ? 'bg-amber-50 dark:bg-amber-900/30' : 'bg-red-50 dark:bg-red-900/30'}`}>
            <Ionicons name={isPending ? 'time' : 'close-circle'} size={40} color={isPending ? '#F59E0B' : '#EF4444'} />
          </View>
          <Text className="text-xl font-bold text-slate-900 dark:text-white text-center">
            {isPending ? 'Menunggu Verifikasi' : 'Akun Nonaktif'}
          </Text>
          <Text className="text-sm text-slate-500 dark:text-slate-400 text-center mt-2 leading-5 px-4">
            {isPending
              ? 'Akun mitra kamu sedang dalam proses verifikasi oleh admin. Semua fitur akan terbuka setelah akun disetujui.'
              : 'Akun mitra kamu dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.'}
          </Text>

          {isPending && (
            <View className="bg-teal-50 dark:bg-teal-900/30 rounded-2xl p-5 mt-6 w-full">
              <Text className="text-sm font-semibold text-teal-800 dark:text-teal-300 mb-3">Proses verifikasi meliputi:</Text>
              <CheckItem text="Pengecekan data usaha" />
              <CheckItem text="Verifikasi lokasi" />
              <CheckItem text="Konfirmasi pembayaran" />
              <Text className="text-xs text-teal-600 dark:text-teal-400 mt-3">⏱️ Biasanya 1x24 jam kerja</Text>
            </View>
          )}

          {isPending && (
            <TouchableOpacity
              className="mt-5 w-full bg-teal-600 rounded-2xl py-4 items-center flex-row justify-center gap-2"
              activeOpacity={0.8}
              onPress={async () => {
                try {
                  const res = await api.post('/mitra/pendaftaran/bayar');
                  if (res.data.success && res.data.payment_url) {
                    const { Linking } = require('react-native');
                    await Linking.openURL(res.data.payment_url);
                  } else {
                    Alert.alert('Info', res.data.message || 'Pembayaran sudah diproses atau tidak diperlukan.');
                  }
                } catch (e: any) {
                  Alert.alert('Error', e.response?.data?.message || 'Gagal membuat pembayaran.');
                }
              }}
            >
              <Ionicons name="card-outline" size={18} color="#FFF" />
              <Text className="text-white font-semibold text-sm">Bayar Pendaftaran (Rp 250.000)</Text>
            </TouchableOpacity>
          )}

          <TouchableOpacity className="mt-6" activeOpacity={0.7} onPress={onRefresh}>
            <Text className="text-sm text-teal-600 dark:text-teal-400 font-semibold">↻ Refresh Status</Text>
          </TouchableOpacity>

          <TouchableOpacity
            className="flex-row items-center justify-center gap-2 mt-8 border border-red-200 dark:border-red-800 rounded-2xl py-3 px-6"
            activeOpacity={0.8}
            onPress={() => Alert.alert('Logout', 'Yakin ingin keluar?', [
              { text: 'Batal', style: 'cancel' },
              { text: 'Keluar', style: 'destructive', onPress: async () => { await logout(); router.replace('/(auth)/login'); } },
            ])}
          >
            <Ionicons name="log-out-outline" size={18} color="#EF4444" />
            <Text className="text-red-500 font-semibold text-sm">Keluar</Text>
          </TouchableOpacity>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

function CheckItem({ text }: { text: string }) {
  return (
    <View className="flex-row items-center gap-2 py-1.5">
      <Ionicons name="checkmark-circle" size={16} color="#0D9488" />
      <Text className="text-sm text-teal-700 dark:text-teal-300">{text}</Text>
    </View>
  );
}

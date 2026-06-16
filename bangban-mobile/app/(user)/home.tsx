import { useState, useCallback } from 'react';
import { View, Text, TouchableOpacity, RefreshControl, ScrollView, Linking } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '@/lib/auth-context';
import api from '@/lib/api';

export default function HomeScreen() {
  const { user } = useAuth();
  const [pesananAktif, setPesananAktif] = useState<any>(null);
  const [stats, setStats] = useState({ total_pesanan: 0, pesanan_selesai: 0, total_pengeluaran: 0 });
  const [riwayat, setRiwayat] = useState<any[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  useFocusEffect(useCallback(() => { fetchData(); }, []));

  async function fetchData() {
    try {
      const [pesananRes, statsRes, riwayatRes] = await Promise.all([
        api.get('/pesanan/aktif'),
        api.get('/user/stats'),
        api.get('/riwayat'),
      ]);
      setPesananAktif(pesananRes.data);
      setStats(statsRes.data);
      setRiwayat((riwayatRes.data.data || []).slice(0, 3));
    } catch {}
  }

  async function onRefresh() { setRefreshing(true); await fetchData(); setRefreshing(false); }
  function formatRupiah(n: number) { return 'Rp ' + (n || 0).toLocaleString('id-ID'); }
  const layananLabel: Record<string, string> = { 'tambal-ban': 'Tambal Ban', 'isi-angin': 'Isi Angin', 'ganti-ban': 'Ganti Ban' };

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <ScrollView
        className="flex-1"
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
      >
        {/* Header */}
        <View className="flex-row items-center justify-between px-5 pt-5 pb-4">
          <View>
            <Text className="text-[11px] font-semibold text-teal-600 dark:text-teal-400 tracking-widest">BANGBAN</Text>
            <Text className="text-xl font-bold text-slate-900 dark:text-white mt-0.5">Tambal Ban Panggilan</Text>
          </View>
          <View className="w-10 h-10 rounded-full bg-teal-600 justify-center items-center">
            <Ionicons name="construct" size={18} color="#FFF" />
          </View>
        </View>

        {/* Active Order Banner */}
        {pesananAktif && pesananAktif.id && (() => {
          const cfg: Record<string, { icon: any; label: string; sub: string }> = {
            mencari_mitra: { icon: 'search', label: 'Mencari Mitra...', sub: 'Menghubungkan dengan teknisi terdekat' },
            mitra_menuju: { icon: 'navigate', label: 'Mitra Menuju Lokasi', sub: 'Teknisi sedang dalam perjalanan' },
            dikerjakan: { icon: 'construct', label: 'Sedang Dikerjakan', sub: 'Teknisi sedang mengerjakan pesanan' },
          }[pesananAktif.status];
          if (!cfg) return null;
          return (
            <TouchableOpacity
              className="flex-row items-center mx-5 mb-3 p-4 rounded-2xl bg-green-600"
              activeOpacity={0.85}
              onPress={() => router.push(`/(user)/tracking?id=${pesananAktif.id}`)}
            >
              <View className="w-2 h-2 rounded-full bg-green-300 mr-2" />
              <Ionicons name={cfg.icon} size={20} color="#FFF" />
              <View className="flex-1 ml-3">
                <Text className="text-sm font-bold text-white">{cfg.label}</Text>
                <Text className="text-xs text-white/75 mt-0.5">{cfg.sub}</Text>
              </View>
              <Ionicons name="chevron-forward" size={18} color="rgba(255,255,255,0.7)" />
            </TouchableOpacity>
          );
        })()}

        {/* Layanan Grid */}
        <View className="mx-5 mb-3 bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
          <Text className="text-xs font-semibold text-slate-400 dark:text-slate-500 mb-4 tracking-widest">LAYANAN</Text>
          <View className="flex-row justify-around">
            {[
              { key: 'tambal-ban', icon: '🔧', label: 'Tambal Ban', harga: 'Rp 35K', bg: 'bg-rose-50 dark:bg-rose-900/20' },
              { key: 'isi-angin', icon: '💨', label: 'Isi Angin', harga: 'Rp 5K', bg: 'bg-cyan-50 dark:bg-cyan-900/20' },
              { key: 'ganti-ban', icon: '🛞', label: 'Ganti Ban', harga: 'Rp 80K', bg: 'bg-green-50 dark:bg-green-900/20' },
            ].map((item) => (
              <TouchableOpacity
                key={item.key}
                className="items-center"
                activeOpacity={0.7}
                onPress={() => router.push(`/(user)/pesan?layanan=${item.key}`)}
              >
                <View className={`w-16 h-16 rounded-2xl justify-center items-center ${item.bg}`}>
                  <Text className="text-3xl">{item.icon}</Text>
                </View>
                <Text className="text-xs font-semibold text-slate-900 dark:text-white mt-2">{item.label}</Text>
                <Text className="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">{item.harga}</Text>
              </TouchableOpacity>
            ))}
          </View>
        </View>

        {/* 24 Jam Banner */}
        <View className="mx-5 mb-3 bg-teal-600 rounded-2xl p-5">
          <Text className="text-[10px] text-white/60 font-bold tracking-widest">LAYANAN 24 JAM</Text>
          <Text className="text-base font-bold text-white mt-1.5">Mitra siap kapan pun kamu butuh</Text>
          <Text className="text-xs text-white/70 mt-0.5">Teknisi terdekat langsung ke lokasi kamu</Text>
        </View>

        {/* Stats */}
        <View className="flex-row mx-5 mb-3 gap-2">
          <View className="flex-1 rounded-2xl py-4 items-center bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
            <Text className="text-xl font-bold text-slate-900 dark:text-white">{stats.total_pesanan}</Text>
            <Text className="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Pesanan</Text>
          </View>
          <View className="flex-1 rounded-2xl py-4 items-center bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
            <Text className="text-xl font-bold text-green-500">{stats.pesanan_selesai}</Text>
            <Text className="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Selesai</Text>
          </View>
          <View className="flex-1 rounded-2xl py-4 items-center bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
            <Text className="text-xl font-bold text-slate-900 dark:text-white">{(stats.total_pengeluaran / 1000).toFixed(0)}K</Text>
            <Text className="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Pengeluaran</Text>
          </View>
        </View>

        {/* Recent Activity */}
        <View className="mx-5 mb-3 bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
          <View className="flex-row justify-between items-center mb-4">
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white">Aktivitas Terakhir</Text>
            <TouchableOpacity onPress={() => router.push('/(user)/riwayat')} activeOpacity={0.8}>
              <Text className="text-xs font-semibold text-teal-600 dark:text-teal-400">Lihat Semua</Text>
            </TouchableOpacity>
          </View>
          {riwayat.length > 0 ? riwayat.map((p: any) => (
            <View key={p.id} className="flex-row items-center py-3 border-b border-slate-50 dark:border-slate-700">
              <Ionicons
                name={p.status === 'selesai' ? 'checkmark-circle' : p.status === 'dibatalkan' ? 'close-circle' : 'construct'}
                size={20}
                color={p.status === 'selesai' ? '#22C55E' : p.status === 'dibatalkan' ? '#EF4444' : '#0D9488'}
              />
              <View className="flex-1 ml-3">
                <Text className="text-[13px] font-medium text-slate-900 dark:text-white">{layananLabel[p.layanan] || p.layanan}</Text>
                <Text className="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
                  {new Date(p.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })}
                </Text>
              </View>
              <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400">{formatRupiah(p.total_biaya)}</Text>
            </View>
          )) : (
            <Text className="text-center py-5 text-[13px] text-slate-400 dark:text-slate-500">Belum ada aktivitas</Text>
          )}
        </View>

        {/* SOS + Jadi Mitra */}
        <View className="flex-row mx-5 gap-3 mb-4">
          <TouchableOpacity
            className="flex-1 flex-row items-center p-4 rounded-2xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800"
            activeOpacity={0.8}
            onPress={() => Linking.openURL('tel:112')}
          >
            <Ionicons name="warning" size={20} color="#EF4444" />
            <View className="ml-3">
              <Text className="text-[13px] font-semibold text-red-500">SOS</Text>
              <Text className="text-[10px] text-red-400">Darurat 24 jam</Text>
            </View>
          </TouchableOpacity>
          <TouchableOpacity
            className="flex-1 flex-row items-center p-4 rounded-2xl bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800"
            activeOpacity={0.8}
            onPress={() => router.push('/(auth)/daftar-mitra')}
          >
            <Ionicons name="people" size={20} color="#22C55E" />
            <View className="ml-3">
              <Text className="text-[13px] font-semibold text-green-500">Jadi Mitra</Text>
              <Text className="text-[10px] text-green-400">Gabung sekarang</Text>
            </View>
          </TouchableOpacity>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

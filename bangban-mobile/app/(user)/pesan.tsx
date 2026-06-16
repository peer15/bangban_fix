import React, { useEffect, useState } from 'react';
import { View, Text, ScrollView, Alert, ActivityIndicator, TextInput, TouchableOpacity, Platform } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useLocalSearchParams, useFocusEffect } from 'expo-router';
import * as Location from 'expo-location';
import { Ionicons } from '@expo/vector-icons';
import { WebView } from 'react-native-webview';
import api from '@/lib/api';

type Mitra = { id: number; nama_usaha: string; alamat: string; rating: number; jarak_km: number; layanan: string[]; user: { name: string; phone: string } };

export default function PesanScreen() {
  const { layanan: paramLayanan } = useLocalSearchParams<{ layanan?: string }>();
  const [layanan, setLayanan] = useState(paramLayanan || 'tambal-ban');
  const [pembayaran, setPembayaran] = useState<'tunai' | 'ewallet'>('tunai');
  const [catatan, setCatatan] = useState('');
  const [location, setLocation] = useState<{ latitude: number; longitude: number } | null>(null);
  const [initialLoc, setInitialLoc] = useState<{ latitude: number; longitude: number } | null>(null);
  const webViewRef = React.useRef<any>(null);
  const [mitras, setMitras] = useState<Mitra[]>([]);
  const [loading, setLoading] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [pesananAktif, setPesananAktif] = useState<any>(null);
  const [checkingAktif, setCheckingAktif] = useState(true);
  const [paymentUrl, setPaymentUrl] = useState<string | null>(null);
  const [pesananId, setPesananId] = useState<number | null>(null);
  const [jumlahBan, setJumlahBan] = useState<number>(1);

  useFocusEffect(React.useCallback(() => { setPesananAktif(null); setCheckingAktif(true); checkPesananAktif(); }, []));

  async function checkPesananAktif() { try { const res = await api.get('/pesanan/aktif'); if (res.data && res.data.id) setPesananAktif(res.data); } catch {} finally { setCheckingAktif(false); } }

  useEffect(() => { if (!checkingAktif && !pesananAktif) getLocation(); }, [checkingAktif, pesananAktif]);
  useEffect(() => { if (location) fetchMitras(); }, [location, layanan]);

  async function getLocation() {
    const { status } = await Location.requestForegroundPermissionsAsync();
    if (status !== 'granted') { Alert.alert('Izin Lokasi', 'Izinkan akses lokasi untuk menemukan mitra terdekat.'); return; }
    setLoading(true);
    const loc = await Location.getCurrentPositionAsync({ accuracy: Location.Accuracy.High });
    const coords = { latitude: loc.coords.latitude, longitude: loc.coords.longitude };
    setLocation(coords);
    if (!initialLoc) setInitialLoc(coords);
    else webViewRef.current?.injectJavaScript(`moveMarker(${coords.latitude}, ${coords.longitude}); true;`);
    setLoading(false);
  }

  function handleWebViewMessage(event: any) { try { const data = JSON.parse(event.nativeEvent.data); if (data.type === 'locationSelected') setLocation({ latitude: data.lat, longitude: data.lng }); } catch {} }

  function getMapHtml(lat: number, lng: number) {
    return `<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" /><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><style>*{margin:0;padding:0}#map{width:100%;height:100vh}.btn-loc{position:absolute;bottom:12px;right:12px;z-index:1000;background:#0D9488;color:#fff;border:none;width:44px;height:44px;border-radius:22px;font-size:20px;box-shadow:0 2px 8px rgba(0,0,0,0.2);display:flex;align-items:center;justify-content:center}</style></head><body><div id="map"></div><button class="btn-loc" onclick="goToMyLocation()">📍</button><script>var map=L.map('map',{zoomControl:true,scrollWheelZoom:true}).setView([${lat},${lng}],16);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);var marker=L.marker([${lat},${lng}],{draggable:true}).addTo(map);function send(lat,lng){window.ReactNativeWebView.postMessage(JSON.stringify({type:'locationSelected',lat:lat,lng:lng}))}marker.on('dragend',function(e){var p=e.target.getLatLng();send(p.lat,p.lng)});map.on('click',function(e){marker.setLatLng(e.latlng);send(e.latlng.lat,e.latlng.lng)});function goToMyLocation(){if(navigator.geolocation){navigator.geolocation.getCurrentPosition(function(p){var lt=p.coords.latitude,ln=p.coords.longitude;map.setView([lt,ln],17);marker.setLatLng([lt,ln]);send(lt,ln)})}}function moveMarker(lt,ln){map.setView([lt,ln],17);marker.setLatLng([lt,ln]);send(lt,ln)}</script></body></html>`;
  }

  async function fetchMitras() {
    if (!location) return;
    try { const res = await api.get('/mitra-terdekat', { params: { latitude: location.latitude, longitude: location.longitude, layanan } }); setMitras(res.data); } catch {}
  }

  async function handlePesan() {
    if (!location) { Alert.alert('Error', 'Lokasi belum tersedia.'); return; }
    setSubmitting(true);
    try {
      const res = await api.post('/pesanan', {
        layanan,
        latitude: location.latitude,
        longitude: location.longitude,
        catatan_lokasi: catatan || null,
        pembayaran,
        jumlah_ban: layanan === 'isi-angin' ? jumlahBan : 1
      });
      
      // Kalau e-wallet, tampilkan WebView payment
      if (res.data.requires_payment && res.data.payment_url) {
        setPaymentUrl(res.data.payment_url);
        setPesananId(res.data.pesanan?.id);
      } else {
        Alert.alert('Berhasil', 'Pesanan dibuat! Mencari mitra terdekat...');
        router.replace('/(user)/home');
      }
    } catch (error: any) { Alert.alert('Error', error.response?.data?.message || 'Gagal membuat pesanan.'); }
    finally { setSubmitting(false); }
  }

  // Handle navigasi di WebView payment — detect callback URL
  function handlePaymentNavigation(navState: any) {
    const url = navState.url || '';
    // Intercept sebelum masuk ke callback Laravel
    if (url.includes('/pembayaran/callback')) {
      setPaymentUrl(null);
      // Kasih waktu DOKU proses, lalu cek status
      setTimeout(() => cekStatusPembayaran(), 2000);
      return false;
    }
  }

  async function cekStatusPembayaran() {
    if (!pesananId) { router.replace('/(user)/home'); return; }
    try {
      const res = await api.get(`/pesanan/${pesananId}/cek-bayar`);
      if (res.data.status === 'mencari_mitra') {
        Alert.alert('Pembayaran Berhasil!', 'Mencari mitra terdekat...', [{ text: 'OK', onPress: () => router.replace('/(user)/home') }]);
      } else if (res.data.status === 'dibatalkan') {
        Alert.alert('Gagal', 'Pembayaran gagal atau expired.', [{ text: 'OK', onPress: () => router.replace('/(user)/home') }]);
      } else {
        // Masih pending, tunggu sebentar lalu cek lagi
        Alert.alert('Menunggu', 'Pembayaran sedang diproses. Cek di halaman beranda.', [{ text: 'OK', onPress: () => router.replace('/(user)/home') }]);
      }
    } catch {
      router.replace('/(user)/home');
    }
  }

  const layananOptions = [{ key: 'tambal-ban', label: 'Tambal Ban', icon: '🔧' }, { key: 'isi-angin', label: 'Isi Angin', icon: '💨' }, { key: 'ganti-ban', label: 'Ganti Ban', icon: '🛞' }];

  const formatRupiah = (n: number) => 'Rp ' + n.toLocaleString('id-ID');
  const getBiayaLayanan = (lay: string) => {
    switch (lay) {
      case 'tambal-ban': return 35000;
      case 'isi-angin': return 5000;
      case 'ganti-ban': return 80000;
      default: return 35000;
    }
  };
  const getBiayaPanggil = (jarakKm: number | null | undefined) => {
    if (jarakKm === null || jarakKm === undefined) return 10000;
    return Math.max(5000, Math.ceil(jarakKm) * 5000);
  };

  const nearestMitra = mitras.length > 0 ? mitras[0] : null;
  const biayaLayanan = layanan === 'isi-angin' ? 5000 * jumlahBan : getBiayaLayanan(layanan);
  const biayaPanggil = getBiayaPanggil(nearestMitra?.jarak_km);
  const totalBiaya = biayaLayanan + biayaPanggil;

  // Payment WebView
  if (paymentUrl) {
    return (
      <SafeAreaView className="flex-1 bg-white dark:bg-slate-800">
        <View className="flex-row items-center justify-between px-5 py-3 border-b border-slate-100 dark:border-slate-700">
          <TouchableOpacity onPress={() => { setPaymentUrl(null); router.replace('/(user)/home'); }} activeOpacity={0.8}>
            <Ionicons name="close" size={24} color="#1E293B" />
          </TouchableOpacity>
          <Text className="text-base font-semibold text-slate-900 dark:text-white">Pembayaran</Text>
          <TouchableOpacity onPress={() => { setPaymentUrl(null); cekStatusPembayaran(); }} activeOpacity={0.8}>
            <Text className="text-sm font-bold text-teal-600 dark:text-teal-400">Sudah Bayar</Text>
          </TouchableOpacity>
        </View>
        <WebView
          source={{ uri: paymentUrl }}
          onNavigationStateChange={(navState) => {
            const url = navState.url || '';
            // Kalau sudah keluar dari halaman DOKU (redirect ke callback), tutup WebView
            if (url.includes('bangban.id/payment/done') || (url.includes('192.168.') && url.includes('/pembayaran'))) {
              setPaymentUrl(null);
              setTimeout(() => cekStatusPembayaran(), 1500);
            }
          }}
          javaScriptEnabled
          domStorageEnabled
          style={{ flex: 1 }}
        />
      </SafeAreaView>
    );
  }

  if (checkingAktif) return <View className="flex-1 justify-center items-center bg-slate-50 dark:bg-slate-900"><ActivityIndicator size="large" color="#0D9488" /></View>;

  if (pesananAktif) {
    const statusInfo: Record<string, { icon: string; label: string; sub: string }> = {
      mencari_mitra: { icon: 'search', label: 'Mencari Mitra...', sub: 'Menghubungkan dengan teknisi terdekat' },
      mitra_menuju: { icon: 'navigate', label: 'Mitra Menuju Lokasi', sub: 'Teknisi sedang dalam perjalanan' },
      dikerjakan: { icon: 'construct', label: 'Sedang Dikerjakan', sub: 'Teknisi sedang mengerjakan pesanan' },
    };
    const info = statusInfo[pesananAktif.status] || { icon: 'time', label: 'Pesanan Aktif', sub: '' };
    return (
      <View className="flex-1 justify-center items-center p-5 bg-slate-50 dark:bg-slate-900">
        <View className="w-[72px] h-[72px] rounded-full bg-green-500 justify-center items-center mb-4">
          <Ionicons name={info.icon as any} size={32} color="#FFF" />
        </View>
        <Text className="text-lg font-bold text-slate-900 dark:text-white mb-1">{info.label}</Text>
        <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 text-center mb-6">{info.sub}</Text>
        <TouchableOpacity className="flex-row items-center gap-2 bg-teal-600 rounded-2xl px-6 h-12" activeOpacity={0.8} onPress={() => router.push(`/(user)/tracking?id=${pesananAktif.id}`)}>
          <Ionicons name="navigate" size={18} color="#FFF" />
          <Text className="text-white font-semibold text-[15px]">Lihat Tracking</Text>
        </TouchableOpacity>
      </View>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <ScrollView contentContainerStyle={{ padding: 20 }}>
        {/* Pilih Layanan */}
        <Text className="text-[15px] font-semibold text-slate-900 dark:text-white mt-2 mb-3">Jenis Layanan</Text>
        <View className="flex-row gap-3">
          {layananOptions.map((opt) => (
            <TouchableOpacity
              key={opt.key}
              className={`flex-1 items-center p-4 rounded-2xl border-[1.5px] ${layanan === opt.key ? 'border-teal-600 bg-teal-50' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800'}`}
              activeOpacity={0.7}
              onPress={() => setLayanan(opt.key)}
            >
              <Text className="text-2xl mb-1.5">{opt.icon}</Text>
              <Text className={`text-xs font-medium ${layanan === opt.key ? 'text-teal-700 font-semibold' : 'text-slate-500 dark:text-slate-400 dark:text-slate-500'}`}>{opt.label}</Text>
              {layanan === opt.key && (
                <View className="absolute top-2 right-2 w-[18px] h-[18px] rounded-full bg-teal-600 justify-center items-center">
                  <Ionicons name="checkmark" size={12} color="#FFF" />
                </View>
              )}
            </TouchableOpacity>
          ))}
        </View>

        {layanan === 'isi-angin' && (
          <>
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white mt-4 mb-3">Jumlah Ban (Maks. 2)</Text>
            <View className="flex-row gap-3">
              {[1, 2].map((num) => (
                <TouchableOpacity
                  key={num}
                  className={`flex-1 items-center p-3.5 rounded-2xl border-[1.5px] ${jumlahBan === num ? 'border-teal-600 bg-teal-50 dark:bg-teal-950/20' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800'}`}
                  activeOpacity={0.7}
                  onPress={() => setJumlahBan(num)}
                >
                  <Text className={`text-sm font-semibold ${jumlahBan === num ? 'text-teal-700 dark:text-teal-400' : 'text-slate-600 dark:text-slate-300'}`}>{num} Ban</Text>
                  {jumlahBan === num && (
                    <View className="absolute top-2 right-2 w-[16px] h-[16px] rounded-full bg-teal-600 justify-center items-center">
                      <Ionicons name="checkmark" size={10} color="#FFF" />
                    </View>
                  )}
                </TouchableOpacity>
              ))}
            </View>
          </>
        )}

        {/* Lokasi */}
        <Text className="text-[15px] font-semibold text-slate-900 dark:text-white mt-5 mb-3">Pilih Lokasi Kamu</Text>
        <View className="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800">
          {loading && !initialLoc ? (
            <View className="h-[250px] justify-center items-center bg-white dark:bg-slate-800">
              <ActivityIndicator size="large" color="#0D9488" />
              <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-3">Mengambil lokasi...</Text>
            </View>
          ) : initialLoc ? (
            <>
              <WebView ref={webViewRef} style={{ width: '100%', height: 280 }} originWhitelist={['*']} source={{ html: getMapHtml(initialLoc.latitude, initialLoc.longitude) }} onMessage={handleWebViewMessage} javaScriptEnabled domStorageEnabled geolocationEnabled scrollEnabled={false} nestedScrollEnabled />
              <View className="flex-row items-center gap-1.5 p-3 bg-white dark:bg-slate-800">
                <Ionicons name="information-circle" size={16} color="#64748B" />
                <Text className="text-xs text-slate-500 dark:text-slate-400 dark:text-slate-500">Tap, geser pin, atau cubit untuk zoom</Text>
              </View>
            </>
          ) : (
            <TouchableOpacity className="h-[200px] justify-center items-center bg-white dark:bg-slate-800 gap-2" onPress={getLocation} activeOpacity={0.8}>
              <Ionicons name="location-outline" size={28} color="#0D9488" />
              <Text className="text-teal-600 dark:text-teal-400 font-semibold">Tap untuk ambil lokasi</Text>
            </TouchableOpacity>
          )}
        </View>

        {location && (
          <View className="flex-row items-center gap-2 mt-3 p-3 rounded-xl bg-green-50 border border-green-200">
            <Ionicons name="pin" size={16} color="#22C55E" />
            <Text className="flex-1 text-xs text-slate-500 dark:text-slate-400 dark:text-slate-500" style={{ fontFamily: Platform.OS === 'ios' ? 'Menlo' : 'monospace' }}>{location.latitude.toFixed(6)}, {location.longitude.toFixed(6)}</Text>
            <TouchableOpacity onPress={getLocation} activeOpacity={0.7}>
              <Ionicons name="refresh" size={18} color="#0D9488" />
            </TouchableOpacity>
          </View>
        )}

        {/* Catatan */}
        <Text className="text-[15px] font-semibold text-slate-900 dark:text-white mt-5 mb-3">Catatan Lokasi (opsional)</Text>
        <View className="flex-row items-start gap-3 border border-slate-200 dark:border-slate-600 rounded-2xl p-4 bg-white dark:bg-slate-800">
          <Ionicons name="document-text-outline" size={18} color="#94A3B8" style={{ marginTop: 2 }} />
          <TextInput
            className="flex-1 text-sm text-slate-900 dark:text-white min-h-[60px]"
            style={{ textAlignVertical: 'top' }}
            placeholder="Contoh: Depan minimarket, gang ke-2..."
            placeholderTextColor="#94A3B8"
            value={catatan}
            onChangeText={setCatatan}
            multiline
            numberOfLines={3}
          />
        </View>

        {/* Pembayaran */}
        <Text className="text-[15px] font-semibold text-slate-900 dark:text-white mt-5 mb-3">Metode Pembayaran</Text>
        <View className="flex-row gap-3">
          <TouchableOpacity
            className={`flex-1 items-center p-5 rounded-2xl border-[1.5px] gap-2 ${pembayaran === 'tunai' ? 'border-teal-600 bg-teal-50' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800'}`}
            activeOpacity={0.7}
            onPress={() => setPembayaran('tunai')}
          >
            <Ionicons name="cash" size={24} color={pembayaran === 'tunai' ? '#0D9488' : '#94A3B8'} />
            <Text className={`text-[13px] font-medium ${pembayaran === 'tunai' ? 'text-teal-700 font-semibold' : 'text-slate-500 dark:text-slate-400 dark:text-slate-500'}`}>Tunai</Text>
          </TouchableOpacity>
          <TouchableOpacity
            className={`flex-1 items-center p-5 rounded-2xl border-[1.5px] gap-2 ${pembayaran === 'ewallet' ? 'border-teal-600 bg-teal-50' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800'}`}
            activeOpacity={0.7}
            onPress={() => setPembayaran('ewallet')}
          >
            <Ionicons name="wallet" size={24} color={pembayaran === 'ewallet' ? '#0D9488' : '#94A3B8'} />
            <Text className={`text-[13px] font-medium ${pembayaran === 'ewallet' ? 'text-teal-700 font-semibold' : 'text-slate-500 dark:text-slate-400 dark:text-slate-500'}`}>E-Wallet</Text>
          </TouchableOpacity>
        </View>

        {/* Mitra Terdekat */}
        {mitras.length > 0 && (
          <>
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white mt-5 mb-3">Mitra Terdekat</Text>
            {mitras.map((m) => (
              <View key={m.id} className="flex-row items-center gap-3 p-4 rounded-2xl border border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 mb-2">
                <View className="w-10 h-10 rounded-xl bg-teal-50 justify-center items-center">
                  <Ionicons name="storefront" size={18} color="#0D9488" />
                </View>
                <View className="flex-1">
                  <Text className="text-sm font-semibold text-slate-900 dark:text-white">{m.nama_usaha || m.user.name}</Text>
                  <Text className="text-xs text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-0.5">⭐ {m.rating} · {m.jarak_km} km</Text>
                  <Text className="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{m.alamat}</Text>
                </View>
              </View>
            ))}
          </>
        )}

        {/* Ringkasan Pembayaran */}
        {location && (
          <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mt-5">
            <Text className="text-sm font-semibold text-slate-900 dark:text-white mb-3">Ringkasan Pembayaran</Text>
            <View className="flex-row justify-between py-2">
              <Text className="text-[13px] text-slate-500 dark:text-slate-400">Biaya Layanan ({layananOptions.find((o) => o.key === layanan)?.label})</Text>
              <Text className="text-[13px] font-medium text-slate-900 dark:text-white">{formatRupiah(biayaLayanan)}</Text>
            </View>
            <View className="flex-row justify-between py-2">
              <Text className="text-[13px] text-slate-500 dark:text-slate-400">
                Biaya Panggil {nearestMitra ? `(${nearestMitra.jarak_km} km)` : '(Mitra tidak terdeteksi)'}
              </Text>
              <Text className="text-[13px] font-medium text-slate-900 dark:text-white">{formatRupiah(biayaPanggil)}</Text>
            </View>
            <View className="flex-row justify-between py-3 border-t border-slate-100 dark:border-slate-700 mt-1">
              <Text className="text-sm font-semibold text-slate-900 dark:text-white font-bold">Total Pembayaran</Text>
              <Text className="text-[15px] font-bold text-teal-600 dark:text-teal-400">{formatRupiah(totalBiaya)}</Text>
            </View>
            <Text className="text-[11px] text-slate-400 dark:text-slate-500 mt-1">
              * Biaya panggil dihitung Rp 5.000/km (min. Rp 5.000). Silakan periksa rincian biaya sebelum memesan.
            </Text>
          </View>
        )}

        {/* Submit */}
        <TouchableOpacity
          className={`flex-row items-center justify-center gap-2 bg-teal-600 rounded-2xl h-14 mt-6 ${(submitting || !location) ? 'opacity-60' : ''}`}
          activeOpacity={0.8}
          onPress={handlePesan}
          disabled={submitting || !location}
        >
          <Ionicons name="flash" size={20} color="#FFF" />
          <Text className="text-white text-base font-bold">{submitting ? 'Memproses...' : 'Pesan Sekarang'}</Text>
        </TouchableOpacity>

        <View className="h-10" />
      </ScrollView>
    </SafeAreaView>
  );
}

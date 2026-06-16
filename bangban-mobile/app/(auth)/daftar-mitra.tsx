import React, { useState } from 'react';
import {
  View, Text, Alert, KeyboardAvoidingView, Platform, ScrollView,
  Switch, ActivityIndicator, Modal, FlatList, Image, TouchableOpacity, TextInput,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router } from 'expo-router';
import * as Location from 'expo-location';
import * as ImagePicker from 'expo-image-picker';
import { Ionicons } from '@expo/vector-icons';
import { WebView } from 'react-native-webview';
import { useAuth } from '@/lib/auth-context';
import api, { API_URL } from '@/lib/api';
import { setItem } from '@/lib/storage';

export default function DaftarMitraScreen() {
  const { refreshUser } = useAuth();
  const mapRef = React.useRef<WebView>(null);
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [passwordConfirm, setPasswordConfirm] = useState('');
  const [namaUsaha, setNamaUsaha] = useState('');
  const [alamat, setAlamat] = useState('');
  const [jamBuka, setJamBuka] = useState('06:00');
  const [jamTutup, setJamTutup] = useState('22:00');
  const [layanan, setLayanan] = useState<string[]>(['tambal-ban']);
  const [location, setLocation] = useState<{ latitude: number; longitude: number } | null>(null);
  const [initialLoc, setInitialLoc] = useState<{ latitude: number; longitude: number } | null>(null);
  const [fotoUsaha, setFotoUsaha] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);
  const [showPassword, setShowPassword] = useState(false);
  const [showPayment, setShowPayment] = useState(false);
  const [paymentUrl, setPaymentUrl] = useState<string | null>(null);

  React.useEffect(() => { getLocation(); }, []);

  async function getLocation() {
    const { status } = await Location.requestForegroundPermissionsAsync();
    if (status !== 'granted') return;
    const loc = await Location.getCurrentPositionAsync({ accuracy: Location.Accuracy.High });
    const coords = { latitude: loc.coords.latitude, longitude: loc.coords.longitude };
    setLocation(coords);
    if (!initialLoc) setInitialLoc(coords);
    else mapRef.current?.injectJavaScript(`moveMarker(${coords.latitude}, ${coords.longitude}); true;`);
  }

  function toggleLayanan(key: string) { setLayanan(prev => prev.includes(key) ? prev.filter(l => l !== key) : [...prev, key]); }

  async function pickFotoUsaha() {
    const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (status !== 'granted') { Alert.alert('Izin Diperlukan', 'Izinkan akses galeri untuk upload foto.'); return; }
    const result = await ImagePicker.launchImageLibraryAsync({ mediaTypes: ['images'], allowsEditing: true, aspect: [16, 9], quality: 0.8 });
    if (!result.canceled && result.assets && result.assets[0]) setFotoUsaha(result.assets[0].uri);
  }

  function handleMapMessage(event: any) { try { const data = JSON.parse(event.nativeEvent.data); if (data.type === 'locationSelected') setLocation({ latitude: data.lat, longitude: data.lng }); } catch {} }

  function getMapHtml(lat: number, lng: number) {
    return `<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0"><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" /><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><style>*{margin:0;padding:0}#map{width:100%;height:100vh}.btn-loc{position:absolute;bottom:12px;right:12px;z-index:1000;background:#0D9488;color:#fff;border:none;width:44px;height:44px;border-radius:22px;font-size:20px;box-shadow:0 2px 8px rgba(0,0,0,0.2);display:flex;align-items:center;justify-content:center}</style></head><body><div id="map"></div><button class="btn-loc" onclick="goToMyLocation()">📍</button><script>var map=L.map('map',{zoomControl:true,scrollWheelZoom:true}).setView([${lat},${lng}],16);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);var marker=L.marker([${lat},${lng}],{draggable:true}).addTo(map);function send(lat,lng){window.ReactNativeWebView.postMessage(JSON.stringify({type:'locationSelected',lat:lat,lng:lng}))}marker.on('dragend',function(e){var p=e.target.getLatLng();send(p.lat,p.lng)});map.on('click',function(e){marker.setLatLng(e.latlng);send(e.latlng.lat,e.latlng.lng)});function goToMyLocation(){if(navigator.geolocation){navigator.geolocation.getCurrentPosition(function(p){var lt=p.coords.latitude,ln=p.coords.longitude;map.setView([lt,ln],17);marker.setLatLng([lt,ln]);send(lt,ln)})}}function moveMarker(lt,ln){map.setView([lt,ln],17);marker.setLatLng([lt,ln]);send(lt,ln)}</script></body></html>`;
  }

  async function handleDaftar() {
    if (!name || !email || !phone || !password || !alamat) { Alert.alert('Error', 'Lengkapi semua field wajib.'); return; }
    if (password !== passwordConfirm) { Alert.alert('Error', 'Konfirmasi password tidak cocok.'); return; }
    if (layanan.length === 0) { Alert.alert('Error', 'Pilih minimal 1 layanan.'); return; }

    setLoading(true);
    try {
      const formData = new FormData();
      formData.append('name', name); formData.append('email', email); formData.append('phone', phone);
      formData.append('password', password); formData.append('password_confirmation', passwordConfirm);
      formData.append('nama_usaha', namaUsaha); formData.append('alamat', alamat);
      layanan.forEach(l => formData.append('layanan[]', l));
      formData.append('jam_buka', jamBuka); formData.append('jam_tutup', jamTutup);
      if (location) { formData.append('latitude', location.latitude.toString()); formData.append('longitude', location.longitude.toString()); }
      if (fotoUsaha) { const filename = fotoUsaha.split('/').pop() || 'foto.jpg'; const ext = filename.split('.').pop()?.toLowerCase() || 'jpg'; const mimeType = ext === 'jpg' ? 'image/jpeg' : `image/${ext}`; formData.append('foto_usaha', { uri: fotoUsaha, name: filename, type: mimeType } as any); }

      const res = await api.post('/daftar-mitra', formData, { headers: { 'Content-Type': 'multipart/form-data' } });
      await setItem('auth_token', res.data.token);
      await setItem('user_data', JSON.stringify(res.data.user));
      await refreshUser();
      // Tampilkan halaman pembayaran pendaftaran
      setShowPayment(true);
    } catch (error: any) {
      const errors = error.response?.data?.errors;
      const msg = errors ? Object.values(errors).flat().join('\n') : (error.response?.data?.message || 'Pendaftaran gagal.');
      Alert.alert('Error', msg);
    } finally { setLoading(false); }
  }

  const layananOptions = [{ key: 'tambal-ban', label: 'Tambal Ban' }, { key: 'isi-angin', label: 'Isi Angin / Nitrogen' }, { key: 'ganti-ban', label: 'Ganti Ban' }];

  // Payment WebView setelah bayar
  if (paymentUrl) {
    return (
      <SafeAreaView className="flex-1 bg-white">
        <View className="flex-row items-center justify-between px-5 py-3 border-b border-slate-100">
          <TouchableOpacity onPress={() => { setPaymentUrl(null); setShowPayment(true); }} activeOpacity={0.8}>
            <Ionicons name="arrow-back" size={24} color="#1E293B" />
          </TouchableOpacity>
          <Text className="text-base font-semibold text-slate-900">Pembayaran</Text>
          <TouchableOpacity onPress={async () => {
            setPaymentUrl(null);
            try {
              const res = await api.get('/mitra/pembayaran/status');
              if (res.data.status === 'lunas') {
                Alert.alert('Berhasil!', 'Pembayaran berhasil. Akun mitra kamu sedang diverifikasi.', [{ text: 'OK', onPress: () => router.replace('/') }]);
              } else {
                Alert.alert('Menunggu', 'Pembayaran masih diproses. Cek lagi nanti.', [{ text: 'OK', onPress: () => router.replace('/') }]);
              }
            } catch { router.replace('/'); }
          }} activeOpacity={0.8}>
            <Text className="text-sm font-bold text-teal-600">Sudah Bayar</Text>
          </TouchableOpacity>
        </View>
        <WebView source={{ uri: paymentUrl }} javaScriptEnabled domStorageEnabled style={{ flex: 1 }}
          onNavigationStateChange={(navState) => {
            if (navState.url.includes('bangban.id/payment/done') || 
                navState.url.includes('192.168.') && navState.url.includes('/pembayaran') ||
                navState.url.includes('127.0.0.1') && navState.url.includes('/pembayaran')) {
              setPaymentUrl(null);
              Alert.alert('Berhasil!', 'Pembayaran berhasil. Akun mitra kamu sedang diverifikasi admin.', [{ text: 'OK', onPress: () => router.replace('/') }]);
            }
          }}
        />
      </SafeAreaView>
    );
  }

  // Halaman info biaya & benefit setelah daftar
  if (showPayment) {
    return (
      <SafeAreaView className="flex-1 bg-white">
        <ScrollView contentContainerStyle={{ padding: 24 }}>
          <View className="items-center mb-6">
            <View className="w-16 h-16 rounded-full bg-green-50 justify-center items-center mb-3">
              <Ionicons name="checkmark-circle" size={36} color="#22C55E" />
            </View>
            <Text className="text-xl font-bold text-slate-900">Pendaftaran Berhasil!</Text>
            <Text className="text-sm text-slate-500 mt-1 text-center">Satu langkah lagi untuk mulai terima pesanan</Text>
          </View>

          {/* Benefit */}
          <View className="bg-teal-50 rounded-2xl p-5 mb-5">
            <Text className="text-sm font-bold text-teal-800 mb-3">Yang kamu dapatkan:</Text>
            <BenefitItem icon="construct" text="Peralatan tambal ban standar" />
            <BenefitItem icon="shield-checkmark" text="Akun mitra terverifikasi" />
            <BenefitItem icon="calendar" text="Akses platform 1 bulan pertama" />
            <BenefitItem icon="people" text="Terima pesanan dari pelanggan sekitar" />
            <BenefitItem icon="cash" text="Pencairan saldo langsung ke rekening" />
            <BenefitItem icon="notifications" text="Notifikasi pesanan real-time" />
          </View>

          {/* Rincian Biaya */}
          <View className="bg-white rounded-2xl border border-slate-200 p-5 mb-5">
            <Text className="text-sm font-bold text-slate-900 mb-4">Rincian Biaya Pendaftaran</Text>
            <View className="flex-row justify-between py-2 border-b border-slate-100">
              <Text className="text-sm text-slate-600">Peralatan tambal ban</Text>
              <Text className="text-sm text-slate-900 font-medium">Rp 100.000</Text>
            </View>
            <View className="flex-row justify-between py-2 border-b border-slate-100">
              <Text className="text-sm text-slate-600">Biaya pendaftaran</Text>
              <Text className="text-sm text-slate-900 font-medium">Rp 100.000</Text>
            </View>
            <View className="flex-row justify-between py-2 border-b border-slate-100">
              <Text className="text-sm text-slate-600">Akses platform 1 bulan</Text>
              <Text className="text-sm text-slate-900 font-medium">Rp 50.000</Text>
            </View>
            <View className="flex-row justify-between py-3 mt-1">
              <Text className="text-base font-bold text-slate-900">Total</Text>
              <Text className="text-base font-bold text-teal-600">Rp 250.000</Text>
            </View>
          </View>

          {/* Bayar Button */}
          <TouchableOpacity
            className={`bg-teal-600 rounded-2xl h-14 justify-center items-center flex-row gap-2 ${loading ? 'opacity-60' : ''}`}
            activeOpacity={0.8}
            disabled={loading}
            onPress={async () => {
              setLoading(true);
              try {
                const callbackUrl = API_URL.replace('/api', '') + '/pembayaran/callback';
                const res = await api.post('/mitra/pendaftaran/bayar', { callback_url: callbackUrl });
                if (res.data.success && res.data.payment_url) {
                  setShowPayment(false);
                  setPaymentUrl(res.data.payment_url);
                } else {
                  Alert.alert('Gagal', res.data.message || 'Gagal membuat pembayaran.');
                }
              } catch (e: any) {
                Alert.alert('Error', e.response?.data?.message || 'Terjadi kesalahan.');
              } finally { setLoading(false); }
            }}
          >
            <Ionicons name="card-outline" size={20} color="#FFF" />
            <Text className="text-white text-base font-bold">{loading ? 'Memproses...' : 'Bayar Rp 250.000'}</Text>
          </TouchableOpacity>

          {/* Skip */}
          <TouchableOpacity className="items-center mt-4" activeOpacity={0.7} onPress={() => {
            Alert.alert('Nanti Saja?', 'Kamu bisa bayar nanti di menu Langganan. Akun belum aktif sampai pembayaran selesai.', [
              { text: 'Bayar Sekarang', style: 'cancel' },
              { text: 'Nanti Saja', onPress: () => router.replace('/') },
            ]);
          }}>
            <Text className="text-sm text-slate-400">Bayar nanti →</Text>
          </TouchableOpacity>
        </ScrollView>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-white">
      <KeyboardAvoidingView className="flex-1" behavior={Platform.OS === 'ios' ? 'padding' : 'height'}>
        <ScrollView contentContainerStyle={{ padding: 24 }} keyboardShouldPersistTaps="handled">
          {/* Header */}
          <View className="items-center mb-6">
            <View className="w-16 h-16 rounded-full bg-teal-50 justify-center items-center mb-3">
              <Ionicons name="storefront" size={32} color="#0D9488" />
            </View>
            <Text className="text-2xl font-bold text-slate-900">Daftar Sebagai Mitra</Text>
            <Text className="text-sm text-slate-500 mt-1 text-center">Gabung dan terima pesanan dari pelanggan</Text>
          </View>

          {/* Akun */}
          <Text className="text-[15px] font-bold text-slate-900 mt-5 mb-4">Data Akun</Text>
          <Field label="Nama Lengkap" value={name} onChange={setName} placeholder="Nama kamu" icon="person-outline" />
          <Field label="Email" value={email} onChange={setEmail} placeholder="email@contoh.com" keyboardType="email-address" icon="mail-outline" />
          <Field label="No. HP" value={phone} onChange={setPhone} placeholder="08xxxxxxxxxx" keyboardType="phone-pad" icon="call-outline" />

          <View className="mb-4">
            <Text className="text-[13px] font-semibold text-slate-500 mb-2">Password</Text>
            <View className="flex-row items-center bg-slate-50 border border-slate-200 rounded-2xl px-4 h-14">
              <Ionicons name="lock-closed-outline" size={16} color="#94A3B8" />
              <TextInput className="flex-1 ml-3 text-[15px] text-slate-900" value={password} onChangeText={setPassword} secureTextEntry={!showPassword} placeholder="Min. 6 karakter" placeholderTextColor="#94A3B8" />
              <TouchableOpacity onPress={() => setShowPassword(!showPassword)} activeOpacity={0.8}>
                <Ionicons name={showPassword ? 'eye-off' : 'eye'} size={20} color="#94A3B8" />
              </TouchableOpacity>
            </View>
          </View>
          <Field label="Konfirmasi Password" value={passwordConfirm} onChange={setPasswordConfirm} placeholder="Ulangi password" secureTextEntry icon="lock-closed-outline" />

          {/* Usaha */}
          <Text className="text-[15px] font-bold text-slate-900 mt-5 mb-4">Data Usaha</Text>
          <Field label="Nama Usaha (opsional)" value={namaUsaha} onChange={setNamaUsaha} placeholder="Contoh: Tambal Ban Pak Slamet" icon="storefront-outline" />
          <Field label="Alamat" value={alamat} onChange={setAlamat} placeholder="Alamat lengkap usaha" multiline icon="location-outline" />

          {/* Foto Usaha */}
          <View className="mb-4">
            <Text className="text-[13px] font-semibold text-slate-500 mb-2">Foto Usaha</Text>
            {fotoUsaha ? (
              <View>
                <Image source={{ uri: fotoUsaha }} className="w-full h-40 rounded-2xl" resizeMode="cover" />
                <TouchableOpacity className="flex-row items-center justify-center gap-1.5 py-3" activeOpacity={0.7} onPress={pickFotoUsaha}>
                  <Ionicons name="camera" size={14} color="#0D9488" />
                  <Text className="text-[13px] text-teal-600 font-medium">Ganti Foto</Text>
                </TouchableOpacity>
              </View>
            ) : (
              <TouchableOpacity className="h-28 border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50 items-center justify-center" activeOpacity={0.7} onPress={pickFotoUsaha}>
                <Ionicons name="camera-outline" size={28} color="#94A3B8" />
                <Text className="text-[13px] text-slate-500 mt-2">Upload foto bengkel</Text>
                <Text className="text-[11px] text-slate-400 mt-0.5">JPG, PNG (maks. 2MB)</Text>
              </TouchableOpacity>
            )}
          </View>

          {/* Layanan */}
          <View className="mb-4">
            <Text className="text-[13px] font-semibold text-slate-500 mb-2">Layanan yang Ditawarkan</Text>
            {layananOptions.map(opt => (
              <View key={opt.key} className="flex-row justify-between items-center py-3 border-b border-slate-100">
                <Text className="text-sm text-slate-900">{opt.label}</Text>
                <Switch value={layanan.includes(opt.key)} onValueChange={() => toggleLayanan(opt.key)} trackColor={{ true: '#0D9488', false: '#E2E8F0' }} />
              </View>
            ))}
          </View>

          {/* Jam */}
          <View className="flex-row mb-4">
            <View className="flex-1">
              <Text className="text-[13px] font-semibold text-slate-500 mb-2">Jam Buka</Text>
              <TimeDropdown value={jamBuka} onChange={setJamBuka} />
            </View>
            <View className="w-3.5" />
            <View className="flex-1">
              <Text className="text-[13px] font-semibold text-slate-500 mb-2">Jam Tutup</Text>
              <TimeDropdown value={jamTutup} onChange={setJamTutup} />
            </View>
          </View>

          {/* Lokasi */}
          <View className="mb-4">
            <Text className="text-[13px] font-semibold text-slate-500 mb-2">Lokasi Usaha</Text>
            {initialLoc ? (
              <View className="h-64 rounded-2xl overflow-hidden border border-slate-200">
                <WebView ref={mapRef} style={{ flex: 1 }} originWhitelist={['*']} source={{ html: getMapHtml(initialLoc.latitude, initialLoc.longitude) }} onMessage={handleMapMessage} javaScriptEnabled domStorageEnabled geolocationEnabled scrollEnabled={false} nestedScrollEnabled />
              </View>
            ) : (
              <View className="h-64 justify-center items-center bg-slate-50 rounded-2xl gap-2 border border-slate-200">
                <ActivityIndicator color="#0D9488" />
                <Text className="text-xs text-slate-500">Mengambil lokasi...</Text>
              </View>
            )}
            {location && <Text className="text-xs text-slate-500 mt-2">📍 {location.latitude.toFixed(5)}, {location.longitude.toFixed(5)}</Text>}
            <TouchableOpacity className="flex-row items-center gap-1.5 mt-3 border border-teal-600 rounded-2xl bg-teal-50 py-2.5 px-4 self-start" activeOpacity={0.8} onPress={getLocation}>
              <Ionicons name="locate" size={16} color="#0D9488" />
              <Text className="text-[13px] text-teal-600 font-semibold">Reset ke Lokasi Saya</Text>
            </TouchableOpacity>
          </View>

          {/* Info */}
          <View className="flex-row gap-2 bg-teal-50 border border-teal-600/20 rounded-2xl p-4 my-3">
            <Ionicons name="information-circle" size={16} color="#0D9488" />
            <Text className="flex-1 text-xs text-teal-800 leading-[18px]">Setelah daftar, akun akan menunggu verifikasi admin sebelum bisa menerima pesanan.</Text>
          </View>

          {/* Submit */}
          <TouchableOpacity
            className={`bg-teal-600 rounded-2xl h-14 justify-center items-center mt-2 ${loading ? 'opacity-60' : ''}`}
            activeOpacity={0.8}
            onPress={handleDaftar}
            disabled={loading}
          >
            <Text className="text-white text-base font-bold">{loading ? 'Mendaftar...' : 'Daftar Sekarang'}</Text>
          </TouchableOpacity>

          <TouchableOpacity className="items-center mt-4" activeOpacity={0.7} onPress={() => router.back()}>
            <Text className="text-sm text-slate-500">← Kembali ke Login</Text>
          </TouchableOpacity>

          <View className="h-8" />
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

function TimeDropdown({ value, onChange }: { value: string; onChange: (v: string) => void }) {
  const [open, setOpen] = useState(false);
  const hours = Array.from({ length: 24 }, (_, i) => `${i.toString().padStart(2, '0')}:00`);

  return (
    <>
      <TouchableOpacity onPress={() => setOpen(true)} className="flex-row items-center justify-between border border-slate-200 rounded-2xl p-4 bg-slate-50" activeOpacity={0.7}>
        <Text className="text-[15px] text-slate-900 font-medium">{value}</Text>
        <Ionicons name="chevron-down" size={16} color="#64748B" />
      </TouchableOpacity>
      <Modal visible={open} transparent animationType="fade">
        <TouchableOpacity className="flex-1 bg-black/40 justify-center items-center" activeOpacity={1} onPress={() => setOpen(false)}>
          <View className="bg-white rounded-3xl p-5 w-[70%] max-h-[400px] shadow-lg">
            <Text className="text-base font-bold text-slate-900 mb-4 text-center">Pilih Jam</Text>
            <FlatList
              data={hours}
              keyExtractor={(item) => item}
              renderItem={({ item }) => (
                <TouchableOpacity
                  className={`py-3 px-4 rounded-xl ${item === value ? 'bg-teal-50' : ''}`}
                  activeOpacity={0.7}
                  onPress={() => { onChange(item); setOpen(false); }}
                >
                  <Text className={`text-center text-[15px] ${item === value ? 'text-teal-600 font-bold' : 'text-slate-900'}`}>{item}</Text>
                </TouchableOpacity>
              )}
              style={{ maxHeight: 300 }}
            />
          </View>
        </TouchableOpacity>
      </Modal>
    </>
  );
}

function Field({ label, value, onChange, placeholder, keyboardType, secureTextEntry, multiline, icon }: any) {
  return (
    <View className="mb-4">
      <Text className="text-[13px] font-semibold text-slate-500 mb-2">{label}</Text>
      <View className={`flex-row items-center bg-slate-50 border border-slate-200 rounded-2xl px-4 ${multiline ? 'items-start py-3' : 'h-14'}`}>
        {icon && <Ionicons name={icon} size={16} color="#94A3B8" style={{ marginTop: multiline ? 4 : 0 }} />}
        <TextInput
          className={`flex-1 ml-3 text-[15px] text-slate-900 ${multiline ? 'min-h-[60px]' : ''}`}
          style={multiline ? { textAlignVertical: 'top' } : undefined}
          value={value}
          onChangeText={onChange}
          placeholder={placeholder}
          placeholderTextColor="#94A3B8"
          keyboardType={keyboardType}
          secureTextEntry={secureTextEntry}
          autoCapitalize={keyboardType === 'email-address' ? 'none' : 'sentences'}
          multiline={multiline}
        />
      </View>
    </View>
  );
}

function BenefitItem({ icon, text }: { icon: string; text: string }) {
  return (
    <View className="flex-row items-center gap-3 py-2">
      <View className="w-8 h-8 rounded-lg bg-teal-100 justify-center items-center">
        <Ionicons name={icon as any} size={16} color="#0D9488" />
      </View>
      <Text className="flex-1 text-sm text-teal-900">{text}</Text>
    </View>
  );
}

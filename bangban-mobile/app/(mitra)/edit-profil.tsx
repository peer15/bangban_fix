import { useEffect, useState } from 'react';
import { View, Text, Alert, ScrollView, Switch, TextInput, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import BackHeader from '@/components/BackHeader';

export default function EditMitraProfilScreen() {
  const [mitra, setMitra] = useState<any>(null);
  const [namaUsaha, setNamaUsaha] = useState('');
  const [alamat, setAlamat] = useState('');
  const [jamBuka, setJamBuka] = useState('');
  const [jamTutup, setJamTutup] = useState('');
  const [jenisRekening, setJenisRekening] = useState('');
  const [nomorRekening, setNomorRekening] = useState('');
  const [namaRekening, setNamaRekening] = useState('');
  const [layanan, setLayanan] = useState<string[]>([]);
  const [loading, setLoading] = useState(false);

  useEffect(() => { fetchMitra(); }, []);

  async function fetchMitra() {
    try {
      const res = await api.get('/me');
      const m = res.data.mitra;
      if (m) {
        setMitra(m); setNamaUsaha(m.nama_usaha || ''); setAlamat(m.alamat || '');
        setJamBuka(m.jam_buka || ''); setJamTutup(m.jam_tutup || '');
        setJenisRekening(m.jenis_rekening || ''); setNomorRekening(m.nomor_rekening || '');
        setNamaRekening(m.nama_rekening || ''); setLayanan(m.layanan || []);
      }
    } catch {}
  }

  function toggleLayanan(key: string) { setLayanan(prev => prev.includes(key) ? prev.filter(l => l !== key) : [...prev, key]); }

  async function handleSave() {
    setLoading(true);
    try {
      await api.put('/mitra/profil', { nama_usaha: namaUsaha, alamat, jam_buka: jamBuka, jam_tutup: jamTutup, jenis_rekening: jenisRekening, nomor_rekening: nomorRekening, nama_rekening: namaRekening, layanan });
      Alert.alert('Berhasil', 'Profil mitra diperbarui!');
      router.back();
    } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal menyimpan.'); }
    finally { setLoading(false); }
  }

  const layananOptions = [{ key: 'tambal-ban', label: 'Tambal Ban' }, { key: 'isi-angin', label: 'Isi Angin' }, { key: 'ganti-ban', label: 'Ganti Ban' }];

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <ScrollView contentContainerStyle={{ padding: 20 }}>
        <Text className="text-2xl font-bold text-slate-900 dark:text-white mb-1">Edit Profil Usaha</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-6">Perbarui informasi usaha kamu</Text>

        {/* Business Info */}
        <View className="bg-white dark:bg-slate-800 rounded-3xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <FieldInput label="Nama Usaha" value={namaUsaha} onChangeText={setNamaUsaha} icon="storefront-outline" />
          <FieldInput label="Alamat" value={alamat} onChangeText={setAlamat} icon="location-outline" multiline />

          <View className="mb-4">
            <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">Layanan</Text>
            {layananOptions.map(opt => (
              <View key={opt.key} className="flex-row justify-between items-center py-3 border-b border-slate-50 dark:border-slate-700">
                <Text className="text-sm text-slate-900 dark:text-white">{opt.label}</Text>
                <Switch value={layanan.includes(opt.key)} onValueChange={() => toggleLayanan(opt.key)} trackColor={{ true: '#0D9488', false: '#E2E8F0' }} />
              </View>
            ))}
          </View>

          <View className="flex-row mb-4">
            <View className="flex-1">
              <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">Jam Buka</Text>
              <View className="flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 h-14">
                <Ionicons name="time-outline" size={16} color="#94A3B8" />
                <TextInput className="flex-1 ml-2 text-[15px] text-slate-900 dark:text-white" value={jamBuka} onChangeText={setJamBuka} placeholder="06:00" placeholderTextColor="#94A3B8" />
              </View>
            </View>
            <View className="w-3" />
            <View className="flex-1">
              <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">Jam Tutup</Text>
              <View className="flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 h-14">
                <Ionicons name="time-outline" size={16} color="#94A3B8" />
                <TextInput className="flex-1 ml-2 text-[15px] text-slate-900 dark:text-white" value={jamTutup} onChangeText={setJamTutup} placeholder="22:00" placeholderTextColor="#94A3B8" />
              </View>
            </View>
          </View>
        </View>

        {/* Rekening */}
        <View className="bg-white dark:bg-slate-800 rounded-3xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Text className="text-[15px] font-bold text-slate-900 dark:text-white mb-4">Rekening Pencairan</Text>
          <FieldInput label="Jenis (BCA, BRI, DANA, dll)" value={jenisRekening} onChangeText={setJenisRekening} icon="card-outline" />
          <FieldInput label="Nomor Rekening" value={nomorRekening} onChangeText={setNomorRekening} icon="keypad-outline" keyboardType="numeric" />
          <FieldInput label="Nama Pemilik Rekening" value={namaRekening} onChangeText={setNamaRekening} icon="person-outline" />
        </View>

        {/* Save */}
        <TouchableOpacity
          className={`flex-row items-center justify-center gap-2 bg-teal-600 rounded-2xl h-14 mt-2 ${loading ? 'opacity-60' : ''}`}
          activeOpacity={0.8}
          onPress={handleSave}
          disabled={loading}
        >
          <Ionicons name="checkmark-circle" size={20} color="#FFF" />
          <Text className="text-white text-base font-bold">{loading ? 'Menyimpan...' : 'Simpan'}</Text>
        </TouchableOpacity>
        <View className="h-10" />
      </ScrollView>
    </SafeAreaView>
  );
}

function FieldInput({ label, value, onChangeText, icon, multiline, keyboardType }: any) {
  return (
    <View className="mb-4">
      <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">{label}</Text>
      <View className={`flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 ${multiline ? 'items-start py-3' : 'h-14'}`}>
        <Ionicons name={icon} size={16} color="#94A3B8" style={{ marginTop: multiline ? 4 : 0 }} />
        <TextInput
          className={`flex-1 ml-3 text-[15px] text-slate-900 dark:text-white ${multiline ? 'min-h-[60px]' : ''}`}
          style={multiline ? { textAlignVertical: 'top' } : undefined}
          value={value}
          onChangeText={onChangeText}
          multiline={multiline}
          keyboardType={keyboardType}
          placeholderTextColor="#94A3B8"
        />
      </View>
    </View>
  );
}

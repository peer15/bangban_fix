import { useState } from 'react';
import { View, Text, Alert, ScrollView, TextInput, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '@/lib/auth-context';
import api from '@/lib/api';
import BackHeader from '@/components/BackHeader';

export default function EditProfilScreen() {
  const { user, refreshUser } = useAuth();
  const [name, setName] = useState(user?.name || '');
  const [phone, setPhone] = useState(user?.phone || '');
  const [password, setPassword] = useState('');
  const [passwordConfirm, setPasswordConfirm] = useState('');
  const [loading, setLoading] = useState(false);

  async function handleSave() {
    if (!name.trim()) { Alert.alert('Error', 'Nama tidak boleh kosong.'); return; }
    if (password && password !== passwordConfirm) { Alert.alert('Error', 'Konfirmasi password tidak cocok.'); return; }
    setLoading(true);
    try {
      const data: any = { name, phone };
      if (password) { data.password = password; data.password_confirmation = passwordConfirm; }
      await api.put('/profil', data);
      await refreshUser();
      Alert.alert('Berhasil', 'Profil diperbarui!');
      router.back();
    } catch (error: any) { Alert.alert('Error', error.response?.data?.message || 'Gagal memperbarui profil.'); }
    finally { setLoading(false); }
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <BackHeader title="Edit Profil" />
      <ScrollView contentContainerStyle={{ padding: 20 }}>
        <Text className="text-2xl font-bold text-slate-900 dark:text-white mb-1">Edit Profil</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-6">Perbarui informasi akun kamu</Text>

        <View className="bg-white dark:bg-slate-800 rounded-3xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
          {/* Name */}
          <View className="mb-5">
            <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">Nama</Text>
            <View className="flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 h-14">
              <Ionicons name="person-outline" size={18} color="#94A3B8" />
              <TextInput className="flex-1 ml-3 text-[15px] text-slate-900 dark:text-white" value={name} onChangeText={setName} placeholder="Nama lengkap" placeholderTextColor="#94A3B8" />
            </View>
          </View>

          {/* Phone */}
          <View className="mb-5">
            <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">No. HP</Text>
            <View className="flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 h-14">
              <Ionicons name="call-outline" size={18} color="#94A3B8" />
              <TextInput className="flex-1 ml-3 text-[15px] text-slate-900 dark:text-white" value={phone} onChangeText={setPhone} keyboardType="phone-pad" placeholder="08xxxxxxxxxx" placeholderTextColor="#94A3B8" />
            </View>
          </View>

          <View className="h-px bg-slate-100 my-2" />
          <Text className="text-xs text-slate-400 dark:text-slate-500 mb-4 italic">Kosongkan jika tidak ingin mengubah password</Text>

          {/* Password */}
          <View className="mb-5">
            <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">Password Baru</Text>
            <View className="flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 h-14">
              <Ionicons name="lock-closed-outline" size={18} color="#94A3B8" />
              <TextInput className="flex-1 ml-3 text-[15px] text-slate-900 dark:text-white" value={password} onChangeText={setPassword} secureTextEntry placeholder="Min. 6 karakter" placeholderTextColor="#94A3B8" />
            </View>
          </View>

          {/* Confirm Password */}
          <View className="mb-2">
            <Text className="text-[13px] font-semibold text-slate-500 dark:text-slate-400 dark:text-slate-500 mb-2">Konfirmasi Password</Text>
            <View className="flex-row items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 h-14">
              <Ionicons name="lock-closed-outline" size={18} color="#94A3B8" />
              <TextInput className="flex-1 ml-3 text-[15px] text-slate-900 dark:text-white" value={passwordConfirm} onChangeText={setPasswordConfirm} secureTextEntry placeholder="Ulangi password baru" placeholderTextColor="#94A3B8" />
            </View>
          </View>
        </View>

        {/* Save Button */}
        <TouchableOpacity
          className={`flex-row items-center justify-center gap-2 bg-teal-600 rounded-2xl h-14 mt-5 ${loading ? 'opacity-60' : ''}`}
          activeOpacity={0.8}
          onPress={handleSave}
          disabled={loading}
        >
          <Ionicons name="checkmark-circle" size={20} color="#FFF" />
          <Text className="text-white text-base font-bold">{loading ? 'Menyimpan...' : 'Simpan Perubahan'}</Text>
        </TouchableOpacity>
      </ScrollView>
    </SafeAreaView>
  );
}

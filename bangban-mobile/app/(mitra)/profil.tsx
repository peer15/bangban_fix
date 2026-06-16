import { useState } from 'react';
import { View, Text, Alert, TouchableOpacity, ScrollView, Image } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router } from 'expo-router';
import * as ImagePicker from 'expo-image-picker';
import { Ionicons } from '@expo/vector-icons';
import { useColorScheme } from 'nativewind';
import { useAuth } from '@/lib/auth-context';
import api, { API_URL } from '@/lib/api';

export default function MitraProfilScreen() {
  const { user, logout, refreshUser } = useAuth();
  const { colorScheme, setColorScheme } = useColorScheme();
  const [uploading, setUploading] = useState(false);
  const isDark = colorScheme === 'dark';

  const baseUrl = API_URL.replace('/api', '');
  const fotoUrl = user?.foto_profil ? `${baseUrl}/storage/${user.foto_profil}` : null;
  const fotoUri = fotoUrl ? `${fotoUrl}?t=${Date.now()}` : null;

  async function handlePickPhoto() {
    const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (status !== 'granted') { Alert.alert('Izin Diperlukan', 'Izinkan akses galeri untuk ganti foto.'); return; }
    const result = await ImagePicker.launchImageLibraryAsync({ mediaTypes: ['images'], allowsEditing: true, aspect: [1, 1], quality: 0.8 });
    if (!result.canceled && result.assets && result.assets[0]) uploadPhoto(result.assets[0].uri);
  }

  async function uploadPhoto(uri: string) {
    setUploading(true);
    try {
      const formData = new FormData();
      const filename = uri.split('/').pop() || 'foto.jpg';
      const ext = filename.split('.').pop()?.toLowerCase() || 'jpg';
      const mimeType = ext === 'jpg' ? 'image/jpeg' : `image/${ext}`;
      formData.append('foto_profil', { uri, name: filename, type: mimeType } as any);
      await api.post('/profil/foto', formData, { headers: { 'Content-Type': 'multipart/form-data' } });
      await refreshUser();
      Alert.alert('Berhasil', 'Foto profil diperbarui!');
    } catch (e: any) { Alert.alert('Gagal', e.response?.data?.message || 'Gagal upload foto.'); }
    finally { setUploading(false); }
  }

  async function handleLogout() {
    Alert.alert('Logout', 'Yakin ingin keluar?', [
      { text: 'Batal', style: 'cancel' },
      { text: 'Keluar', style: 'destructive', onPress: async () => { await logout(); router.replace('/(auth)/login'); } },
    ]);
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <ScrollView contentContainerStyle={{ padding: 20 }}>
        {/* Profile Header */}
        <View className="items-center py-8 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <TouchableOpacity onPress={handlePickPhoto} disabled={uploading} activeOpacity={0.8}>
            {fotoUri ? (
              <Image source={{ uri: fotoUri }} className="w-24 h-24 rounded-full border-[3px] border-teal-600/20" />
            ) : (
              <View className="w-24 h-24 rounded-full bg-teal-50 justify-center items-center border-[3px] border-teal-600/20">
                <Ionicons name="person" size={40} color="#0D9488" />
              </View>
            )}
            <View className="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-teal-600 justify-center items-center border-2 border-white">
              <Ionicons name="camera" size={14} color="#FFF" />
            </View>
          </TouchableOpacity>
          {uploading && <Text className="text-xs text-teal-600 mt-2">Mengupload...</Text>}
          <Text className="text-xl font-bold text-slate-900 dark:text-white mt-4">{user?.name}</Text>
          <Text className="text-sm text-slate-500 dark:text-slate-400 mt-1">{user?.email}</Text>
          <View className="bg-teal-50 px-4 py-1.5 rounded-full mt-3">
            <Text className="text-xs text-teal-600 font-semibold">Mitra BANGBAN</Text>
          </View>
        </View>

        {/* Menu */}
        <View className="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm mb-4 overflow-hidden">
          <MenuItem icon="wallet-outline" label="Saldo & Pencairan" onPress={() => router.push('/(mitra)/saldo')} />
          <MenuItem icon="card-outline" label="Langganan" onPress={() => router.push('/(mitra)/langganan')} />
          <MenuItem icon="chatbubbles-outline" label="Chat" onPress={() => router.push('/(mitra)/chat')} />
          <MenuItem icon="settings-outline" label="Edit Profil Usaha" onPress={() => router.push('/(mitra)/edit-profil')} />
          <TouchableOpacity className="flex-row items-center py-4 px-5" activeOpacity={0.7} onPress={() => setColorScheme(isDark ? 'light' : 'dark')}>
            <View className="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 justify-center items-center">
              <Ionicons name={isDark ? 'sunny-outline' : 'moon-outline'} size={20} color="#0D9488" />
            </View>
            <Text className="flex-1 text-[15px] text-slate-900 dark:text-white ml-4 font-medium">{isDark ? 'Mode Terang' : 'Mode Gelap'}</Text>
            <View className={`w-12 h-7 rounded-full justify-center ${isDark ? 'bg-teal-600 items-end' : 'bg-slate-200 items-start'}`}>
              <View className="w-5 h-5 rounded-full bg-white mx-1 shadow-sm" />
            </View>
          </TouchableOpacity>
        </View>

        {/* Logout */}
        <TouchableOpacity className="flex-row items-center justify-center gap-2 rounded-2xl border-[1.5px] border-red-500 py-4 bg-white dark:bg-slate-800" activeOpacity={0.8} onPress={handleLogout}>
          <Ionicons name="log-out-outline" size={20} color="#EF4444" />
          <Text className="text-red-500 font-semibold text-[15px]">Keluar</Text>
        </TouchableOpacity>
      </ScrollView>
    </SafeAreaView>
  );
}

function MenuItem({ icon, label, onPress, last }: { icon: string; label: string; onPress: () => void; last?: boolean }) {
  return (
    <TouchableOpacity className={`flex-row items-center py-4 px-5 ${!last ? 'border-b border-slate-100 dark:border-slate-700' : ''}`} activeOpacity={0.7} onPress={onPress}>
      <View className="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-900/30 justify-center items-center">
        <Ionicons name={icon as any} size={20} color="#0D9488" />
      </View>
      <Text className="flex-1 text-[15px] text-slate-900 dark:text-white ml-4 font-medium">{label}</Text>
      <Ionicons name="chevron-forward" size={18} color="#94A3B8" />
    </TouchableOpacity>
  );
}

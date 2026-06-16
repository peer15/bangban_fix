import { useState } from 'react';
import { View, Text, TextInput, TouchableOpacity, Alert, KeyboardAvoidingView, Platform, ScrollView, Image } from 'react-native';
import { router } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '@/lib/auth-context';

export default function LoginScreen() {
  const { login } = useAuth();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [loading, setLoading] = useState(false);

  async function handleLogin() {
    if (!email || !password) { Alert.alert('Error', 'Email dan password harus diisi.'); return; }
    setLoading(true);
    try { await login(email, password); router.replace('/'); }
    catch (error: any) { Alert.alert('Error', error.response?.data?.message || 'Login gagal.'); }
    finally { setLoading(false); }
  }

  return (
    <KeyboardAvoidingView className="flex-1 bg-white dark:bg-slate-900" behavior={Platform.OS === 'ios' ? 'padding' : 'height'}>
      <ScrollView contentContainerStyle={{ flexGrow: 1, justifyContent: 'center' }} keyboardShouldPersistTaps="handled" className="px-6">

        <View className="items-center mb-10">
          <Image source={require('@/assets/logo.jpg')} className="w-24 h-24 rounded-3xl" resizeMode="contain" />
          <Text className="text-sm text-slate-400 dark:text-slate-500 mt-3 tracking-wide">Tambal Ban Panggilan Online</Text>
        </View>

        <Text className="text-2xl font-bold text-slate-900 dark:text-white mb-1">Selamat Datang</Text>
        <Text className="text-sm text-slate-400 dark:text-slate-500 mb-8">Masuk ke akun kamu</Text>

        <View className="mb-4">
          <View className="flex-row items-center bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 h-14">
            <Ionicons name="mail-outline" size={18} color="#94A3B8" />
            <TextInput className="flex-1 ml-3 text-base text-slate-900 dark:text-white" placeholder="Email" placeholderTextColor="#94A3B8" value={email} onChangeText={setEmail} keyboardType="email-address" autoCapitalize="none" />
          </View>
        </View>

        <View className="mb-6">
          <View className="flex-row items-center bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 h-14">
            <Ionicons name="lock-closed-outline" size={18} color="#94A3B8" />
            <TextInput className="flex-1 ml-3 text-base text-slate-900 dark:text-white" placeholder="Password" placeholderTextColor="#94A3B8" value={password} onChangeText={setPassword} secureTextEntry={!showPassword} />
            <TouchableOpacity onPress={() => setShowPassword(!showPassword)}>
              <Ionicons name={showPassword ? 'eye-off-outline' : 'eye-outline'} size={20} color="#94A3B8" />
            </TouchableOpacity>
          </View>
        </View>

        <TouchableOpacity className={`bg-teal-600 rounded-2xl h-14 items-center justify-center ${loading ? 'opacity-60' : ''}`} onPress={handleLogin} disabled={loading} activeOpacity={0.8}>
          <Text className="text-white text-base font-bold">{loading ? 'Memproses...' : 'Masuk'}</Text>
        </TouchableOpacity>

        <TouchableOpacity onPress={() => router.push('/(auth)/register')} className="items-center mt-6">
          <Text className="text-sm text-slate-400 dark:text-slate-500">Belum punya akun? <Text className="text-teal-600 dark:text-teal-400 font-bold">Daftar</Text></Text>
        </TouchableOpacity>

        <View className="flex-row items-center my-8">
          <View className="flex-1 h-px bg-slate-200 dark:bg-slate-700" />
          <Text className="mx-4 text-xs text-slate-400 dark:text-slate-500">atau</Text>
          <View className="flex-1 h-px bg-slate-200 dark:bg-slate-700" />
        </View>

        <TouchableOpacity className="flex-row items-center justify-center border-2 border-teal-600 dark:border-teal-400 rounded-2xl h-14 bg-teal-50 dark:bg-teal-900/30" onPress={() => router.push('/(auth)/daftar-mitra')} activeOpacity={0.8}>
          <Ionicons name="storefront-outline" size={18} color="#0D9488" />
          <Text className="text-teal-600 dark:text-teal-400 text-base font-bold ml-2">Daftar Sebagai Mitra</Text>
        </TouchableOpacity>

        <View className="h-8" />
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

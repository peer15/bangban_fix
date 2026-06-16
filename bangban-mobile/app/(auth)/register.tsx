import { useState } from 'react';
import { View, Text, TextInput, TouchableOpacity, Alert, KeyboardAvoidingView, Platform, ScrollView } from 'react-native';
import { router } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '@/lib/auth-context';

export default function RegisterScreen() {
  const { register } = useAuth();
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [passwordConfirm, setPasswordConfirm] = useState('');
  const [loading, setLoading] = useState(false);

  async function handleRegister() {
    if (!name || !email || !phone || !password) { Alert.alert('Error', 'Semua field harus diisi.'); return; }
    if (password !== passwordConfirm) { Alert.alert('Error', 'Konfirmasi password tidak cocok.'); return; }
    setLoading(true);
    try { await register({ name, email, phone, password, password_confirmation: passwordConfirm }); router.replace('/'); }
    catch (error: any) {
      const errors = error.response?.data?.errors;
      let msg = error.response?.data?.message || error.message || 'Registrasi gagal.';
      if (errors) msg = Object.values(errors).flat().join('\n');
      Alert.alert('Gagal', msg);
    } finally { setLoading(false); }
  }

  return (
    <KeyboardAvoidingView className="flex-1 bg-white dark:bg-slate-900" behavior={Platform.OS === 'ios' ? 'padding' : 'height'}>
      <ScrollView contentContainerStyle={{ flexGrow: 1, justifyContent: 'center' }} keyboardShouldPersistTaps="handled" className="px-6">

        <View className="items-center mb-8">
          <Text className="text-3xl font-bold text-teal-600 dark:text-teal-400 tracking-wider">BANGBAN</Text>
          <Text className="text-sm text-slate-400 dark:text-slate-500 mt-2">Buat akun baru</Text>
        </View>

        <InputField icon="person-outline" placeholder="Nama Lengkap" value={name} onChangeText={setName} />
        <InputField icon="mail-outline" placeholder="Email" value={email} onChangeText={setEmail} keyboardType="email-address" autoCapitalize="none" />
        <InputField icon="call-outline" placeholder="No. HP" value={phone} onChangeText={setPhone} keyboardType="phone-pad" />
        <InputField icon="lock-closed-outline" placeholder="Password" value={password} onChangeText={setPassword} secureTextEntry />
        <InputField icon="shield-checkmark-outline" placeholder="Konfirmasi Password" value={passwordConfirm} onChangeText={setPasswordConfirm} secureTextEntry />

        <TouchableOpacity className={`bg-teal-600 rounded-2xl h-14 items-center justify-center mt-2 ${loading ? 'opacity-60' : ''}`} onPress={handleRegister} disabled={loading} activeOpacity={0.8}>
          <Text className="text-white text-base font-bold">{loading ? 'Memproses...' : 'Daftar'}</Text>
        </TouchableOpacity>

        <TouchableOpacity onPress={() => router.back()} className="items-center mt-6 mb-8">
          <Text className="text-sm text-slate-400 dark:text-slate-500">Sudah punya akun? <Text className="text-teal-600 dark:text-teal-400 font-bold">Masuk</Text></Text>
        </TouchableOpacity>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

function InputField({ icon, ...props }: any) {
  return (
    <View className="mb-4">
      <View className="flex-row items-center bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 h-14">
        <Ionicons name={icon} size={18} color="#94A3B8" />
        <TextInput className="flex-1 ml-3 text-base text-slate-900 dark:text-white" placeholderTextColor="#94A3B8" {...props} />
      </View>
    </View>
  );
}

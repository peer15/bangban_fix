import { useState } from 'react';
import { View, Text, Alert, TextInput, TouchableOpacity } from 'react-native';
import { router, useLocalSearchParams } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import BackHeader from '@/components/BackHeader';

export default function RatingScreen() {
  const { pesananId } = useLocalSearchParams<{ pesananId: string }>();
  const [bintang, setBintang] = useState(5);
  const [ulasan, setUlasan] = useState('');
  const [loading, setLoading] = useState(false);

  async function handleSubmit() {
    setLoading(true);
    try {
      await api.post(`/pesanan/${pesananId}/rating`, { bintang, ulasan: ulasan || null });
      Alert.alert('Terima Kasih!', 'Rating berhasil dikirim.');
      router.back();
    } catch (e: any) { Alert.alert('Error', e.response?.data?.message || 'Gagal mengirim rating.'); }
    finally { setLoading(false); }
  }

  const ratingLabels = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat Baik'];

  return (
    <View className="flex-1 bg-slate-50 dark:bg-slate-900 justify-center px-6">
      <View className="bg-white dark:bg-slate-800 rounded-3xl p-7 items-center border border-slate-100 dark:border-slate-700 shadow-sm">
        {/* Header Icon */}
        <View className="w-14 h-14 rounded-full bg-teal-50 dark:bg-teal-900/30 justify-center items-center mb-4">
          <Ionicons name="star" size={28} color="#0D9488" />
        </View>
        <Text className="text-2xl font-bold text-slate-900 dark:text-white text-center">Beri Rating</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 dark:text-slate-500 text-center mt-1 mb-6">Bagaimana pengalaman kamu dengan layanan ini?</Text>

        {/* Stars */}
        <View className="flex-row justify-center gap-1.5">
          {[1, 2, 3, 4, 5].map((n) => (
            <TouchableOpacity key={n} onPress={() => setBintang(n)} activeOpacity={0.7}>
              <Ionicons name={n <= bintang ? 'star' : 'star-outline'} size={44} color={n <= bintang ? '#FBBF24' : '#E2E8F0'} />
            </TouchableOpacity>
          ))}
        </View>
        <Text className="text-sm font-semibold text-teal-600 dark:text-teal-400 mt-3 mb-6">{ratingLabels[bintang]}</Text>

        {/* Textarea */}
        <TextInput
          className="w-full border border-slate-200 dark:border-slate-600 rounded-2xl p-4 text-sm bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white min-h-[100px]"
          style={{ textAlignVertical: 'top' }}
          placeholder="Tulis ulasan (opsional)..."
          placeholderTextColor="#94A3B8"
          value={ulasan}
          onChangeText={setUlasan}
          multiline
          numberOfLines={4}
        />

        {/* Submit */}
        <TouchableOpacity
          className={`flex-row items-center justify-center gap-2 w-full bg-teal-600 rounded-2xl h-14 mt-5 ${loading ? 'opacity-60' : ''}`}
          activeOpacity={0.8}
          onPress={handleSubmit}
          disabled={loading}
        >
          <Ionicons name="send" size={18} color="#FFF" />
          <Text className="text-white text-base font-bold">{loading ? 'Mengirim...' : 'Kirim Rating'}</Text>
        </TouchableOpacity>
      </View>
    </View>
  );
}

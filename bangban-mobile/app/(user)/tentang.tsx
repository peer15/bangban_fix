import { View, Text, ScrollView, Image, Linking, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { Ionicons } from '@expo/vector-icons';
import BackHeader from '@/components/BackHeader';

export default function TentangScreen() {
  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <ScrollView contentContainerStyle={{ padding: 20 }}>
        {/* Logo & App Info */}
        <View className="items-center py-8 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Image source={require('@/assets/logo.jpg')} className="w-20 h-20 rounded-2xl mb-3" resizeMode="contain" />
          <Text className="text-2xl font-extrabold text-slate-900 dark:text-white tracking-wide">BANGBAN</Text>
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-1">Tambal Ban Panggilan Online</Text>
          <View className="bg-teal-50 dark:bg-teal-900/30 px-4 py-1.5 rounded-full mt-3">
            <Text className="text-xs text-teal-600 dark:text-teal-400 font-semibold">Versi 1.0.0</Text>
          </View>
        </View>

        {/* Deskripsi */}
        <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Text className="text-[15px] font-bold text-slate-900 dark:text-white mb-3">Tentang Aplikasi</Text>
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 leading-5">
            BANGBAN adalah aplikasi layanan tambal ban panggilan online yang menghubungkan pengguna dengan mitra teknisi ban terdekat. Cukup pesan dari HP, mitra langsung datang ke lokasi kamu.
          </Text>
        </View>

        {/* Fitur */}
        <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Text className="text-[15px] font-bold text-slate-900 dark:text-white mb-3">Fitur Utama</Text>
          <FeatureItem icon="location" text="Deteksi lokasi otomatis & cari mitra terdekat" />
          <FeatureItem icon="construct" text="Layanan: Tambal Ban, Isi Angin, Ganti Ban" />
          <FeatureItem icon="navigate" text="Tracking pesanan real-time" />
          <FeatureItem icon="chatbubbles" text="Chat langsung dengan mitra" />
          <FeatureItem icon="star" text="Rating & ulasan setelah layanan selesai" />
          <FeatureItem icon="time" text="Layanan 24 jam" />
          <FeatureItem icon="shield-checkmark" text="Mitra terverifikasi & terpercaya" />
        </View>

        {/* Tim */}
        <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Text className="text-[15px] font-bold text-slate-900 dark:text-white mb-3">Dikembangkan Oleh</Text>
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 leading-5">Tim BANGBAN — Jepara, Jawa Tengah</Text>
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-1">© 2024 BANGBAN. All rights reserved.</Text>
        </View>

        {/* Kontak */}
        <View className="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm mb-4">
          <Text className="text-[15px] font-bold text-slate-900 dark:text-white mb-3">Hubungi Kami</Text>
          <TouchableOpacity className="flex-row items-center gap-3 py-3" activeOpacity={0.7} onPress={() => Linking.openURL('mailto:support@bangban.id')}>
            <View className="w-8 h-8 rounded-lg bg-blue-50 justify-center items-center">
              <Ionicons name="mail" size={16} color="#3B82F6" />
            </View>
            <Text className="text-sm text-slate-900 dark:text-white font-medium">support@bangban.id</Text>
          </TouchableOpacity>
          <TouchableOpacity className="flex-row items-center gap-3 py-3" activeOpacity={0.7} onPress={() => Linking.openURL('https://wa.me/6281882898652')}>
            <View className="w-8 h-8 rounded-lg bg-green-50 justify-center items-center">
              <Ionicons name="logo-whatsapp" size={16} color="#25D366" />
            </View>
            <Text className="text-sm text-slate-900 dark:text-white font-medium">+62 818-8289-8652</Text>
          </TouchableOpacity>
        </View>

        <View className="h-8" />
      </ScrollView>
    </SafeAreaView>
  );
}

function FeatureItem({ icon, text }: { icon: string; text: string }) {
  return (
    <View className="flex-row items-center gap-3 py-2">
      <View className="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 justify-center items-center">
        <Ionicons name={icon as any} size={16} color="#0D9488" />
      </View>
      <Text className="text-[13px] text-slate-900 dark:text-white flex-1">{text}</Text>
    </View>
  );
}

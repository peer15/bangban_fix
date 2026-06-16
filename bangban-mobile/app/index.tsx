import { Redirect, router } from 'expo-router';
import { View, Text, TouchableOpacity, ActivityIndicator } from 'react-native';
import { useAuth } from '@/lib/auth-context';

export default function Index() {
  const { user, isLoading, logout } = useAuth();

  if (isLoading) {
    return (
      <View className="flex-1 justify-center items-center bg-white dark:bg-slate-900">
        <ActivityIndicator size="large" color="#0D9488" />
      </View>
    );
  }

  if (!user) return <Redirect href="/(auth)/login" />;
  if (user.role === 'mitra') return <Redirect href="/(mitra)/dashboard" />;

  if (user.role === 'admin') {
    return (
      <View className="flex-1 justify-center items-center p-6 bg-white dark:bg-slate-900">
        <Text className="text-lg font-bold text-slate-900 dark:text-white mb-2">Admin Panel</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 text-center mb-6">Dashboard admin hanya tersedia di versi web.</Text>
        <TouchableOpacity className="bg-red-500 px-6 py-3 rounded-2xl" activeOpacity={0.8} onPress={async () => { await logout(); router.replace('/(auth)/login'); }}>
          <Text className="text-white font-semibold">Logout</Text>
        </TouchableOpacity>
      </View>
    );
  }

  return <Redirect href="/(user)/home" />;
}

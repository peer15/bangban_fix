import { View, Text, TouchableOpacity } from 'react-native';
import { router } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';

export default function BackHeader({ title }: { title?: string }) {
  return (
    <View className="flex-row items-center px-4 py-3 bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700">
      <TouchableOpacity onPress={() => router.back()} activeOpacity={0.7} className="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 justify-center items-center">
        <Ionicons name="chevron-back" size={22} color="#64748B" />
      </TouchableOpacity>
      {title && <Text className="flex-1 text-base font-semibold text-slate-900 dark:text-white ml-3">{title}</Text>}
    </View>
  );
}

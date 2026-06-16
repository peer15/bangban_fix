import React from 'react';
import { View, Text, TouchableOpacity } from 'react-native';
import { router, Stack } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { SafeAreaView } from 'react-native-safe-area-context';

export default function NotFoundScreen() {
  return (
    <>
      <Stack.Screen options={{ title: 'Oops!', headerShown: false }} />
      <SafeAreaView className="flex-1 justify-center items-center p-6 bg-slate-50 dark:bg-slate-900">
        <View className="w-[120px] h-[120px] rounded-full bg-teal-50 dark:bg-teal-950/30 justify-center items-center mb-6 shadow-sm">
          <Ionicons name="alert-circle-outline" size={64} color="#0D9488" />
        </View>
        
        <Text className="text-3xl font-extrabold text-slate-800 dark:text-white mb-2">
          404
        </Text>
        
        <Text className="text-lg font-bold text-slate-700 dark:text-slate-200 mb-1">
          Halaman Tidak Ditemukan
        </Text>
        
        <Text className="text-sm text-slate-500 dark:text-slate-400 text-center mb-8 max-w-[280px]">
          Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </Text>
        
        <TouchableOpacity 
          className="flex-row items-center justify-center gap-2 bg-teal-600 dark:bg-teal-500 px-8 h-14 rounded-2xl shadow-md w-full max-w-[240px]"
          activeOpacity={0.8}
          onPress={() => router.replace('/')}
        >
          <Ionicons name="arrow-back" size={20} color="#FFF" />
          <Text className="text-white text-base font-bold">
            Kembali ke Beranda
          </Text>
        </TouchableOpacity>
      </SafeAreaView>
    </>
  );
}

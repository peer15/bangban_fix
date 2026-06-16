import { useCallback, useState } from 'react';
import { View, Text, FlatList, RefreshControl, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';

type ChatItem = { pesanan_id: number; layanan: string; status: string; partner_name: string; last_message: string | null; last_time: string | null; unread_count: number };

export default function ChatListScreen() {
  const [chats, setChats] = useState<ChatItem[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  useFocusEffect(useCallback(() => { fetchInbox(); }, []));
  async function fetchInbox() { try { const res = await api.get('/chat/inbox'); setChats(res.data); } catch (e: any) { console.error('Gagal memuat chat:', e); } }
  async function onRefresh() { setRefreshing(true); await fetchInbox(); setRefreshing(false); }

  function renderItem({ item }: { item: ChatItem }) {
    return (
      <TouchableOpacity
        className="flex-row items-center py-4 px-5 bg-white dark:bg-slate-800 border-b border-slate-50 dark:border-slate-700"
        activeOpacity={0.7}
        onPress={() => router.push(`/(user)/chat-room?pesananId=${item.pesanan_id}`)}
      >
        <View className="w-12 h-12 rounded-full bg-teal-50 dark:bg-teal-900/30 justify-center items-center">
          <Ionicons name="person" size={22} color="#0D9488" />
        </View>
        <View className="flex-1 ml-4">
          <View className="flex-row justify-between items-center">
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white flex-1" numberOfLines={1}>{item.partner_name}</Text>
            {item.last_time && <Text className="text-[11px] text-slate-400 dark:text-slate-500 ml-2">{item.last_time}</Text>}
          </View>
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 mt-1" numberOfLines={1}>{item.last_message || 'Belum ada pesan'}</Text>
        </View>
        {item.unread_count > 0 && (
          <View className="bg-teal-600 rounded-full min-w-[22px] h-[22px] justify-center items-center px-1.5 ml-2">
            <Text className="text-white text-[11px] font-bold">{item.unread_count}</Text>
          </View>
        )}
      </TouchableOpacity>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900">
      <View className="px-5 pt-5 pb-3">
        <Text className="text-2xl font-bold text-slate-900 dark:text-white">Chat</Text>
        <Text className="text-sm text-slate-500 dark:text-slate-400 mt-1">Percakapan dengan mitra</Text>
      </View>
      <FlatList
        className="flex-1 bg-white dark:bg-slate-800"
        data={chats}
        keyExtractor={(item) => item.pesanan_id.toString()}
        renderItem={renderItem}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
        contentContainerStyle={chats.length === 0 ? { flex: 1, justifyContent: 'center', alignItems: 'center' } : undefined}
        ListEmptyComponent={
          <View className="items-center p-6">
            <View className="w-20 h-20 rounded-full bg-slate-100 dark:bg-slate-700 justify-center items-center mb-4">
              <Ionicons name="chatbubbles-outline" size={40} color="#94A3B8" />
            </View>
            <Text className="text-base font-semibold text-slate-900 dark:text-white mb-1">Belum Ada Percakapan</Text>
            <Text className="text-[13px] text-slate-400 dark:text-slate-500 text-center">Chat dengan mitra akan muncul di sini</Text>
          </View>
        }
      />
    </SafeAreaView>
  );
}

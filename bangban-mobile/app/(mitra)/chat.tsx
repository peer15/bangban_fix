import { useCallback, useState } from 'react';
import { View, Text, FlatList, RefreshControl, TouchableOpacity, Image } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { router, useFocusEffect } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api, { API_URL } from '@/lib/api';

type ChatItem = { pesanan_id: number; layanan: string; status: string; partner_name: string; partner_foto?: string | null; last_message: string | null; last_time: string | null; unread_count: number };

export default function MitraChatListScreen() {
  const [chats, setChats] = useState<ChatItem[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  useFocusEffect(useCallback(() => { fetchInbox(); }, []));
  async function fetchInbox() { try { const res = await api.get('/chat/inbox'); setChats(res.data); } catch {} }
  async function onRefresh() { setRefreshing(true); await fetchInbox(); setRefreshing(false); }

  const baseUrl = API_URL.replace('/api', '');

  function renderItem({ item }: { item: ChatItem }) {
    const fotoUri = item.partner_foto ? `${baseUrl}/storage/${item.partner_foto}` : null;
    return (
      <TouchableOpacity
        className="flex-row items-center px-5 py-4 border-b border-slate-50 dark:border-slate-700"
        activeOpacity={0.7}
        onPress={() => router.push(`/(mitra)/chat-room?pesananId=${item.pesanan_id}`)}
      >
        {fotoUri ? (
          <Image source={{ uri: fotoUri }} className="w-12 h-12 rounded-full" />
        ) : (
          <View className="w-12 h-12 rounded-full bg-slate-100 justify-center items-center">
            <Ionicons name="person" size={24} color="#94A3B8" />
          </View>
        )}
        <View className="flex-1 ml-3">
          <View className="flex-row justify-between">
            <Text className="text-[15px] font-semibold text-slate-900 dark:text-white flex-1" numberOfLines={1}>{item.partner_name}</Text>
            {item.last_time && <Text className="text-[11px] text-slate-400 dark:text-slate-500">{item.last_time}</Text>}
          </View>
          <Text className="text-[13px] text-slate-500 dark:text-slate-400 dark:text-slate-500 mt-0.5" numberOfLines={1}>{item.last_message || 'Belum ada pesan'}</Text>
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
    <SafeAreaView className="flex-1 bg-white dark:bg-slate-800">
      <View className="px-5 pt-5 pb-3">
        <Text className="text-xl font-bold text-slate-900 dark:text-white">Chat</Text>
      </View>
      <FlatList
        data={chats}
        keyExtractor={(item) => item.pesanan_id.toString()}
        renderItem={renderItem}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#0D9488" />}
        contentContainerStyle={chats.length === 0 ? { flex: 1, justifyContent: 'center', alignItems: 'center' } : undefined}
        ListEmptyComponent={
          <View className="items-center gap-3">
            <Ionicons name="chatbubbles-outline" size={48} color="#94A3B8" />
            <Text className="text-sm text-slate-400 dark:text-slate-500">Belum ada percakapan</Text>
          </View>
        }
      />
    </SafeAreaView>
  );
}

import { useEffect, useRef, useState } from 'react';
import { View, Text, FlatList, KeyboardAvoidingView, Platform, TextInput, TouchableOpacity } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { useLocalSearchParams } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import api from '@/lib/api';
import BackHeader from '@/components/BackHeader';

type Message = { id: number; message: string; sender_role: string; sender_name: string; is_mine: boolean; time: string; is_read: boolean };

export default function MitraChatRoomScreen() {
  const { pesananId } = useLocalSearchParams<{ pesananId: string }>();
  const [messages, setMessages] = useState<Message[]>([]);
  const [text, setText] = useState('');
  const [sending, setSending] = useState(false);
  const flatListRef = useRef<FlatList>(null);

  useEffect(() => {
    const pid = pesananId;
    fetchMessages();
    const interval = setInterval(() => {
      if (pid) {
        api.get(`/chat/${pid}/messages`).then(res => setMessages(res.data)).catch(() => {});
      }
    }, 5000);
    return () => clearInterval(interval);
  }, [pesananId]);

  async function fetchMessages() { try { const res = await api.get(`/chat/${pesananId}/messages`); setMessages(res.data); } catch {} }

  async function handleSend() {
    if (!text.trim()) return;
    setSending(true);
    try {
      const res = await api.post(`/chat/${pesananId}/send`, { message: text.trim() });
      setMessages((prev) => [...prev, res.data]);
      setText('');
      setTimeout(() => flatListRef.current?.scrollToEnd(), 100);
    } catch (e: any) { console.error('Gagal mengirim pesan:', e); }
    setSending(false);
  }

  function renderMessage({ item }: { item: Message }) {
    return (
      <View className={`max-w-[78%] px-4 py-3 rounded-2xl mb-2 ${item.is_mine ? 'self-end bg-teal-600 rounded-br-sm' : 'self-start bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-bl-sm'}`}>
        <Text className={`text-sm leading-5 ${item.is_mine ? 'text-white' : 'text-slate-900 dark:text-white'}`}>{item.message}</Text>
        <View className="flex-row items-center self-end mt-1">
          <Text className={`text-[10px] ${item.is_mine ? 'text-white/70' : 'text-slate-400 dark:text-slate-500'}`}>{item.time}</Text>
          {item.is_mine && (
            <Ionicons name={item.is_read ? 'checkmark-done' : 'checkmark'} size={14} color={item.is_read ? '#A5F3FC' : 'rgba(255,255,255,0.5)'} style={{ marginLeft: 4 }} />
          )}
        </View>
      </View>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-slate-50 dark:bg-slate-900" edges={['top']}>
      <BackHeader title="Chat" />
      <KeyboardAvoidingView className="flex-1" behavior={Platform.OS === 'ios' ? 'padding' : undefined} keyboardVerticalOffset={0}>
        <FlatList
          ref={flatListRef}
          data={messages}
          keyExtractor={(item) => item.id.toString()}
          renderItem={renderMessage}
          contentContainerStyle={{ padding: 16, paddingBottom: 8 }}
          onContentSizeChange={() => flatListRef.current?.scrollToEnd()}
        />
        <View className="flex-row p-3 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 items-end">
          <TextInput
            className="flex-1 rounded-full px-5 py-3 text-sm bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white max-h-[100px]"
            placeholder="Ketik pesan..."
            placeholderTextColor="#94A3B8"
            value={text}
            onChangeText={setText}
            multiline
          />
          <TouchableOpacity
            className={`w-11 h-11 rounded-full bg-teal-600 justify-center items-center ml-3 ${sending ? 'opacity-60' : ''}`}
            onPress={handleSend}
            disabled={sending}
            activeOpacity={0.8}
          >
            <Ionicons name="send" size={18} color="#FFF" />
          </TouchableOpacity>
        </View>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

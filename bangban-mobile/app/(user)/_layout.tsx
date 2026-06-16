import { Tabs } from 'expo-router';
import { useColorScheme } from 'react-native';
import { Ionicons } from '@expo/vector-icons';

export default function UserLayout() {
  const dark = useColorScheme() === 'dark';

  return (
    <Tabs
      screenOptions={{
        headerShown: false,
        tabBarActiveTintColor: dark ? '#2DD4BF' : '#0D9488',
        tabBarInactiveTintColor: dark ? '#64748B' : '#94A3B8',
        tabBarStyle: {
          backgroundColor: dark ? '#1E293B' : '#FFFFFF',
          borderTopWidth: 0,
          paddingBottom: 8,
          paddingTop: 10,
          height: 64,
          elevation: 20,
          shadowColor: '#000',
          shadowOffset: { width: 0, height: -6 },
          shadowOpacity: dark ? 0.3 : 0.08,
          shadowRadius: 16,
        },
        tabBarLabelStyle: { fontSize: 11, fontWeight: '600', marginTop: -2 },
      }}
    >
      <Tabs.Screen name="home" options={{ title: 'Beranda', tabBarIcon: ({ color }) => <Ionicons name="home-outline" size={22} color={color} /> }} />
      <Tabs.Screen name="pesan" options={{ title: 'Pesan', tabBarIcon: ({ color }) => <Ionicons name="add-circle-outline" size={22} color={color} /> }} />
      <Tabs.Screen name="riwayat" options={{ title: 'Riwayat', tabBarIcon: ({ color }) => <Ionicons name="receipt-outline" size={22} color={color} /> }} />
      <Tabs.Screen name="chat" options={{ title: 'Chat', tabBarIcon: ({ color }) => <Ionicons name="chatbubble-outline" size={22} color={color} /> }} />
      <Tabs.Screen name="profil" options={{ title: 'Profil', tabBarIcon: ({ color }) => <Ionicons name="person-outline" size={22} color={color} /> }} />
      <Tabs.Screen name="tracking" options={{ href: null }} />
      <Tabs.Screen name="chat-room" options={{ href: null }} />
      <Tabs.Screen name="edit-profil" options={{ href: null }} />
      <Tabs.Screen name="rating" options={{ href: null }} />
      <Tabs.Screen name="tentang" options={{ href: null }} />
    </Tabs>
  );
}
